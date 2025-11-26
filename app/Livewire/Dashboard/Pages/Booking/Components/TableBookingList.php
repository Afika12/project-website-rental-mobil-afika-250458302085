<?php

namespace App\Livewire\Dashboard\Pages\Booking\Components;

use App\Models\Booking;
use Flux\Flux;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

class TableBookingList extends Component
{
    use \Livewire\WithPagination;

    public $bookingId;

    public $sortBy = 'created_at';
    public $sortDirection = 'desc';
    public $search = '';
    public $isAdmin;

    public function mount()
    {
        $this->isAdmin = auth()->user()->role == 'admin';
    }

    public function sort($column)
    {
        if ($this->sortBy === $column) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $column;
            $this->sortDirection = 'asc';
        }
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
        $booking = Booking::when(
            !$this->isAdmin,
            fn($query) => $query->where('user_id', auth()->id())
        )
            ->find($idSelected);

        if (!$booking) {
            Flux::toast(variant: 'error', text: 'Item Tidak Ditemukan');
            return;
        }
        $booking->delete();

        Flux::modal('confirm-delete')->close();
        Flux::toast(variant: 'success', text: 'Item Berhasil Dihapus');
        $this->dispatch('trigger-updated-bookings');
    }

    #[On('trigger-updated-bookings')]
    public function loadBookings()
    {
        $this->bookings();
    }

    #[Computed()]
    public function bookings()
    {
        return Booking::query()
            ->with(['car', 'user', 'payment', 'review'])
            ->when(!$this->isAdmin, function ($query) {
                $query->where('user_id', auth()->user()->id);
            })
            // 🔍 Pencarian
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->whereHas('car', function ($q) {
                        $q->where('name', 'like', "%{$this->search}%");
                    })
                        ->orWhereHas('user', function ($q) {
                            $q->where('name', 'like', "%{$this->search}%");
                        })
                        ->orWhereHas('payment', function ($q) {
                            $q->where('status', 'like', "%{$this->search}%");
                        });
                });
            })

            // 🔽 Sorting Relation
            ->when($this->sortBy === 'user.name', function ($query) {
                $query->join('users', 'bookings.user_id', '=', 'users.id')
                    ->select('bookings.*')
                    ->orderBy('users.name', $this->sortDirection);
            })

            ->when($this->sortBy === 'car.name', function ($query) {
                $query->join('cars', 'bookings.car_id', '=', 'cars.id')
                    ->select('bookings.*')
                    ->orderBy('cars.name', $this->sortDirection);
            })

            ->when($this->sortBy === 'payment.status', function ($query) {
                $query->join('payments', 'bookings.id', '=', 'payments.booking_id')
                    ->select('bookings.*')
                    ->orderBy('payments.status', $this->sortDirection);
            })

            ->when($this->sortBy === 'start_date', function ($query) {
                $query->orderBy('start_date', $this->sortDirection);
            })

            ->when($this->sortBy === 'end_date', function ($query) {
                $query->orderBy('end_date', $this->sortDirection);
            })

            ->paginate(10);
    }

    public function createReview($bookingId)
    {
        $this->dispatch('createReview', $bookingId);
        Flux::modal('modal-create-review')->show();
    }


    public function render()
    {
        return view('livewire.dashboard.pages.booking.components.table-booking-list');
    }
}
