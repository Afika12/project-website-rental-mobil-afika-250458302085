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
        Flux::modal('modal-create-brand')->show();
    }


    public function confirmDelete($brandId)
    {
        $this->dispatch('setIdSelected', $brandId);
        Flux::modal('confirm-delete')->show();
    }

    #[On('delete-confirm-brand')]
    public function delete($idSelected)
    {
        if(!$idSelected) {
            Flux::toast(variant: 'error', text: 'Item Tidak Ditemukan');
            return;
        }
        $brand = Brand::find($idSelected);
        $brand->delete();

        Flux::modal('confirm-delete')->close();
        Flux::toast(variant: 'success', text: 'Item Berhasil Dihapus');
        $this->reset();
        $this->dispatch('trigger-updated-brands');
    }

    #[On('trigger-updated-brands')]
    public function loadBrands()
    {
        $this->brands = Brand::orderBy('created_at', 'desc')->get();
        $this->dispatch('update-brands', brands: $this->brands);
    }

    public function render()
    {
        return view('livewire.dashboard.pages.brand.components.table-brand-list');
    }
}
