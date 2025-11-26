<?php

namespace App\Livewire\Dashboard\Pages\Brand\Components;

use App\Models\Brand;
use Flux\Flux;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

class TableBrandList extends Component
{

    use \Livewire\WithPagination;

    public $brandId;
    public $sortBy = 'created_at';
    public $sortDirection = 'desc';
    public $search = '';

    public function sort($column)
    {
        if ($this->sortBy === $column) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $column;
            $this->sortDirection = 'asc';
        }
    }

    #[On('trigger-updated-brands')]
    public function reloadBrands()
    {
        $this->brands();
    }

    #[Computed()]
    public function brands()
    {
        return Brand::query()
            ->when($this->search, fn($query) => $query->where('name', 'like', '%' . $this->search . '%'))
            ->tap(fn($query) => $this->sortBy ? $query->orderBy($this->sortBy, $this->sortDirection) : $query)
            ->paginate(10);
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
        if (!$idSelected) {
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


    public function render()
    {
        return view('livewire.dashboard.pages.brand.components.table-brand-list');
    }
}
