<?php

namespace App\Livewire\Dashboard\Pages\Booking\Components;

use App\Models\Booking;
use Flux\Flux;
use Livewire\Attributes\On;
use Livewire\Component;

class TableBookingList extends Component
{
    public $bookings;
    public $bookingId;

    public function mount()
    {
        $this->loadBookings();
    }

    public function showDetail($bookingId)
    {
        $this->bookingId = $bookingId;
        $this->dispatch('showDetail', $this->bookingId);
        Flux::modal('modal-detail-booking')->show();
    }

    public function changeStatus($bookingId)
    {
        $this->bookingId = $bookingId;
        $this->dispatch('changeStatusPayment', $this->bookingId);
        Flux::modal('modal-change-status-payment')->show();
    }

    public function createBooking()
    {
        Flux::modal('modal-create-booking')->show();
    }


    public function confirmDelete($bookingId)
    {
        $this->dispatch('setIdSelected', $bookingId);
        Flux::modal('confirm-delete')->show();
    }

    #[On('delete-confirm-booking')]
    public function delete($idSelected)
    {
        if (!$idSelected) {
            Flux::toast(variant: 'error', text: 'Item Tidak Ditemukan');
            return;
        }
        $booking = Booking::find($idSelected);
        $booking->delete();

        Flux::modal('confirm-delete')->close();
        Flux::toast(variant: 'success', text: 'Item Berhasil Dihapus');
        $this->dispatch('trigger-updated-bookings');
    }

    #[On('trigger-updated-bookings')]
    public function loadBookings()
    {
        $this->bookings = Booking::with('car', 'user', 'payment')->orderBy('created_at', 'desc')->get();
        $this->dispatch('update-bookings', bookings: $this->bookings);
        // dd($this->bookings);
    }

    public function render()
    {
        return view('livewire.dashboard.pages.booking.components.table-booking-list');
    }
}
