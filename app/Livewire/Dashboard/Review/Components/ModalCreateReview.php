<?php

namespace App\Livewire\Dashboard\Review\Components;

use App\Models\Booking;
use App\Models\Review;
use Flux\Flux;
use Livewire\Attributes\On;
use Livewire\Component;

class ModalCreateReview extends Component
{
    public $bookingId;
    public $bookingSelected;
    public $rating;
    public $comment;

    protected $rules = [
        'rating' => 'required|integer|min:1|max:5',
        'comment' => 'string',
    ];

    protected $messages = [
        'rating.required' => 'Rating harus diisi.',
        'rating.integer' => 'Rating harus berupa angka.',
        'rating.min' => 'Rating minimal adalah 1.',
        'rating.max' => 'Rating maksimal adalah 5.',
        'comment.string' => 'Komentar harus berupa teks.',
    ];

    #[On('createReview')]
    public function loadBooking($bookingId)
    {
        $this->bookingId = $bookingId;
        $this->bookingSelected = Booking::find($bookingId);
        if (!$this->bookingSelected) {
            Flux::toast(variant: 'error', text: 'Item Tidak Ditemukan');
            return;
        }
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function createReview()
    {
        $this->validate();

        $this->bookingSelected->review()->create([
            'user_id' => auth()->user()->id,
            'rating' => $this->rating,
            'comment' => $this->comment,
        ]);

        Flux::toast(variant: 'success', text: 'Review berhasil dibuat');
        Flux::modal('modal-create-review')->close();
    }

    public function render()
    {
        return view('livewire.dashboard.review.components.modal-create-review');
    }
}
