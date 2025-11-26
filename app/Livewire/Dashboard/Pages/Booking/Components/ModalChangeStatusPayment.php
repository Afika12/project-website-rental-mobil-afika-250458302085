<?php

namespace App\Livewire\Dashboard\Pages\Booking\Components;

use App\Models\Booking;
use App\Models\Payment;
use Flux\Flux;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;

class ModalChangeStatusPayment extends Component
{

    public $bookingId;
    public $bookingSelected;
    public $status;

    protected $rules = [
        'status' => "required|in:PENDING,WAITING_REVIEW,ACCEPTED,FINISHED,REJECTED",
    ];

    protected $message = [
        'status.required' => 'Status wajib diisi',
        'status.in' => 'Status tidak valid',
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    #[On('changeStatusPayment')]
    public function loadBooking($bookingId)
    {
        $this->bookingId = $bookingId;
        $this->bookingSelected = Booking::find($bookingId);
        if (!$this->bookingSelected) {
            Flux::toast(variant: 'error', text: 'Item Tidak Ditemukan');
            return;
        }
        $this->status = $this->bookingSelected->payment->status ?? null;
    }


    public function changeStatusPayment()
    {
        if (!Auth::user()->isAdmin()) {
            Flux::toast(variant: 'error', text: 'Anda Tidak Memiliki Akses');
            abort(403);
        }
        $this->validate();
        try {
            $payment = Payment::find($this->bookingSelected->payment->id ?? null);
            if (!$payment) {
                Flux::toast(variant: 'error', text: 'Payment Tidak Ditemukan');
                return;
            }
            $payment->status = $this->status;
            $payment->updated_at = now();
            $payment->save();

            Flux::modal('modal-change-status-payment')->close();
            Flux::toast(variant: 'success', text: 'Status Pembayaran Berhasil Diubah');
            $this->reset();
            $this->dispatch('trigger-updated-bookings');
        } catch (\Throwable $th) {
            throw $th;
            Flux::toast(variant: 'error', text: 'Terjadi Kesalahan');
        }
    }
    public function render()
    {
        return view('livewire.dashboard.pages.booking.components.modal-change-status-payment');
    }
}
