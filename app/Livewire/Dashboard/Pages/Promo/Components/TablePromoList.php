<?php

namespace App\Livewire\Dashboard\Pages\Promo\Components;

use App\Models\PromoCode;
use Flux\Flux;
use Livewire\Attributes\On;
use Livewire\Component;

class TablePromoList extends Component
{
    public $promos;
    public $promoId;

    public function mount()
    {
        $this->loadPromos();
    }

    public function showDetail($promoId)
    {
        $this->promoId = $promoId;
        $this->dispatch('showDetail', $this->promoId);
        Flux::modal('modal-detail-promo')->show();
    }

    public function createPromo()
    {
        Flux::modal('modal-create-promo')->show();
    }


    public function confirmDelete($promoId)
    {
        $this->dispatch('setIdSelected', $promoId);
        Flux::modal('confirm-delete')->show();
    }

    #[On('delete-confirm-promo')]
    public function delete($idSelected)
    {
        if (!$idSelected) {
            Flux::toast(variant: 'error', text: 'Item Tidak Ditemukan');
            return;
        }
        $promo = PromoCode::find($idSelected);
        $promo->delete();

        Flux::modal('confirm-delete')->close();
        Flux::toast(variant: 'success', text: 'Item Berhasil Dihapus');
        $this->dispatch('trigger-updated-promos');
    }

    #[On('trigger-updated-promos')]
    public function loadPromos()
    {
        $this->promos = PromoCode::orderBy('created_at', 'desc')->get();
        $this->dispatch('update-promos', promos: $this->promos);
    }
    public function render()
    {
        return view('livewire.dashboard.pages.promo.components.table-promo-list');
    }
}
