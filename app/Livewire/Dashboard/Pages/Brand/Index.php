<?php

namespace App\Livewire\Dashboard\Pages\Brand;

use Flux\Flux;
use Livewire\Component;

class Index extends Component
{
    public function createBrand()
    {
        // dd('createBrand');
        Flux::modal('modal-create-brand')->show();
    }
    public function render()
    {
        return view('livewire.dashboard.pages.brand.index');
    }
}
