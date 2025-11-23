<?php

namespace App\Livewire\Dashboard\Pages\Brand\Components;

use App\Models\Brand;
use Flux\Flux;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

class TableBrandList extends Component
{

    public $brands;
    public $brandId;

    public function mount()
    {
        $this->loadBrands();
    }

    public function showDetail($brandId)
    {
        $this->brandId = $brandId;
        $this->dispatch('showDetail', $this->brandId);
        Flux::modal('modal-detail-brand')->show();
    }

    public function createBrand()
    {
        // dd('createBrand');
        Flux::modal('modal-create-brand')->show();
    }


    public function confirmDelete($brandId)
    {
        $this->dispatch('setIdSelected', $brandId);
        Flux::modal('confirm-delete')->show();
    }

    #[On('delete-confirm')]
    public function delete($idSelected)
    {
        $brand = Brand::find($idSelected);
        $brand->delete();
        $this->loadBrands();
        Flux::modal('confirm-delete')->close();

        $brandsList = Brand::all();
        $this->reset();
        $this->dispatch('update-brands', brands: $brandsList);
    }

    #[Computed()]
    public function loadBrands()
    {
        $this->brands = Brand::all();
    }

    public function render()
    {
        return view('livewire.dashboard.pages.brand.components.table-brand-list');
    }
}
