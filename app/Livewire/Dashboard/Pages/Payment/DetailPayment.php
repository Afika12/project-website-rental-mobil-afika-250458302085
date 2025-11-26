<?php

namespace App\Livewire\Dashboard\Pages\Payment;

use App\Models\Booking;
use Flux\Flux;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

class DetailPayment extends Component
{
    use WithFileUploads;

    #[Layout('components.layouts.general')]

    public $idTransaction;
    public $transactionSelected;
    public $image;
    public $prev_image = null;

    public function mount($trasaction_id)
    {
        $this->idTransaction = $trasaction_id;
        $this->loadTransaction();
        if (!$this->transactionSelected) {
            abort(404);
        }
        $this->image = $this->transactionSelected->payment->image;
        $this->updatedImage();
    }

    protected $messages = [
        'image.required' => 'Gambar tidak boleh kosong',
        'image.image' => 'Format gambar tidak sesuai',
        'image.max' => 'Ukuran gambar maksimal 2MB',
        'image.mimes' => 'Format gambar tidak sesuai',
    ];

    public function updatedImage()

    {
        if ($this->image) {
            if ($this->image instanceof \Illuminate\Http\UploadedFile) {
                $this->validate([
                    'image' => 'required|image|max:2048|mimes:jpeg,png,jpg,gif,svg',
                ]);
                $this->prev_image = $this->image->temporaryUrl();
            } else {
                $this->prev_image = asset('storage/' . $this->image);
            }
        }
    }

    public function changeStatus($bookingId)
    {
        if(!$bookingId){
            abort(404);
        }
        $this->dispatch('changeStatusPayment', $bookingId);
        Flux::modal('modal-change-status-payment')->show();
    }

    public function loadTransaction()
    {
        $this->transactionSelected = Booking::whereHas('payment', function ($query) {
            $query->where('transaction_id', $this->idTransaction);
        })->with('payment', 'car', 'carAttachments')
            ->with('user')->first();
    }


    public function save()
    {
        $this->validate([
            'image' => 'required|image|max:2048|mimes:jpeg,png,jpg,gif,svg',
        ]);


        if ($this->transactionSelected) {
            $this->transactionSelected->payment()->update([
                'image' => $this->image->store('payment', 'public'),
                'status' => 'WAITING_REVIEW',
            ]);
        }

        $this->image = null;
        $this->prev_image = null;

        Flux::toast(variant: 'success', text: 'Berhasil mengunggah bukti pembayaran');
        return redirect('dashboard');
    }
    public function render()
    {
        return view('livewire.dashboard.pages.payment.detail-payment');
    }
}
