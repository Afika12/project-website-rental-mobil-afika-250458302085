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

    protected $messages = [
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
            Flux::toast(variant: 'success', text: 'Brand Berhasil Ditambahkan');

            $this->reset();
            $this->dispatch('trigger-updated-brands');

        } catch (\Throwable $th) {
            throw $th;
            Flux::toast(variant: 'error', text: 'Terjadi Kesalahan');
        }
    }
    public function render()
    {
        return view('livewire.dashboard.pages.brand.components.modal-create-brand');
    }
}
