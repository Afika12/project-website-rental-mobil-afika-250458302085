<?php

namespace App\Livewire\General\Pages\CarDetail;

use App\Models\Car;
use Flux\Flux;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

class Index extends Component
{
    #[Layout('components.layouts.general')]

    public string $slug;

    public function mount($slug)
    {
        $this->slug = $slug;
        if (!$this->car()) {
            abort(404);
        }
    }

    public function checkAvailability()
    {
        $this->dispatch('checkAvailability', $this->car()->id);
        Flux::modal('modal-check-availability')->show();
    }

    #[Computed()]
    public function car()
    {
        $data =  Car::where('slug', $this->slug)->with('brand', 'attachments', 'bookings', 'reviews')->firstOrFail();
        //  dd($data->reviews);
        return $data;
    }
    public function render()
    {
        return view('livewire.general.pages.car-detail.index');
    }
}
