<?php

namespace App\Livewire\General\Pages\Home;

use App\Models\Car;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

class Index extends Component
{
    #[Layout('components.layouts.general')]



    #[Computed()]
    public function cars()
    {
        return Car::orderBy('created_at', 'desc')->with('brand', 'attachments')->take(3)->get();
    }
    public function render()
    {
        return view('livewire.general.pages.home.index');
    }
}
