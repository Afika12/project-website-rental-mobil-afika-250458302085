<?php

namespace App\Livewire\Dashboard\Pages\Brand\Components;

use App\Models\Brand;
use Flux\Flux;
use Livewire\Attributes\On;
use Livewire\Component;

class ModalDetailBrand extends Component
{

    public $brandId;
    public $brandSelected;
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

    #[On('showDetail')]
    public function loadBrand($brandId)
    {
        $this->brandId = $brandId;
        $this->brandSelected = Brand::find($brandId);
        if(!$this->brandSelected) {
            Flux::toast(variant: 'error', text: 'Item Tidak Ditemukan');
            return;
        }
        $this->name = $this->brandSelected->name;

    }


     public function updateBrand()
    {
        $this->validate();
        try {
            Brand::updateOrCreate(
                ['id' => $this->brandId],
                ['name' => $this->name]
            );

            Flux::modal('modal-detail-brand')->close();
            Flux::toast(variant: 'success', text: 'Brand Berhasil Diubah');
            $this->reset();
            $this->dispatch('trigger-updated-brands');

        } catch (\Throwable $th) {
            throw $th;
            Flux::toast(variant: 'error', text: 'Terjadi Kesalahan');
        }
    }
    public function render()
    {
        return view('livewire.dashboard.pages.brand.components.modal-detail-brand');
    }
}
