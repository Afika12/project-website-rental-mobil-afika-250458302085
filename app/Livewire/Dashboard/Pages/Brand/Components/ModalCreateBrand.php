<?php

namespace App\Livewire\Dashboard\Pages\Brand\Components;

use App\Models\Brand;
use Flux\Flux;
use Livewire\Component;

class ModalCreateBrand extends Component
{
    public $name;

    protected $rules = [
        'name' => 'required',
    ];

    protected $message = [
        'name.required' => 'Name is required',
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }
    public function createBrand()
    {

        $this->validate();
        try {
            Brand::create([
                'name' => $this->name,
            ]);

            Flux::modal('modal-create-brand')->close();

            $brandsList = Brand::all();
            $this->reset();
            $this->dispatch('update-brands', brands: $brandsList);

        } catch (\Throwable $th) {
            throw $th;
        }
    }
    public function render()
    {
        return view('livewire.dashboard.pages.brand.components.modal-create-brand');
    }
}
