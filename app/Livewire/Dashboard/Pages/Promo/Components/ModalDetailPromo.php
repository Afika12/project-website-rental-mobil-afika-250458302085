<?php

namespace App\Livewire\Dashboard\Pages\Promo\Components;

use App\Models\PromoCode;
use Flux\Flux;
use Livewire\Attributes\On;
use Livewire\Component;

class ModalDetailPromo extends Component
{

    public $promoId;
    public $promoSelected;
    public $code;
    public $discountPercent;
    public $startDate;
    public $endDate;
    public $usageLimit;


    protected $rules = [
        'code' => 'required',
        'discountPercent' => 'required|numeric|between:0,100',
        'startDate' => 'required',
        'endDate' => 'required',
        'usageLimit' => 'required|numeric',
    ];

    protected $messages = [
        'code.required' => 'code promo harus diisi',
        'discountPercent.required' => 'persentase discount harus diisi',
        'discountPercent.numeric' => 'persentase discount harus berupa angka',
        'startDate.required' => 'start date harus diisi',
        'endDate.required' => 'end date harus diisi',
        'usageLimit.required' => 'usage limit harus diisi',
        'usageLimit.numeric' => 'usage limit harus berupa angka',
    ];


    #[On('showDetail')]
    public function loadBrand($promoId)
    {
        $this->promoId = $promoId;
        $this->promoSelected = PromoCode::find($promoId);
        if (!$this->promoSelected) {
            Flux::toast(variant: 'error', text: 'Item Tidak Ditemukan');
            return;
        }
        $this->code = $this->promoSelected->code;
        $this->discountPercent = $this->promoSelected->discount_percent;
        $this->startDate = $this->promoSelected->start_date;
        $this->endDate = $this->promoSelected->end_date;
        $this->usageLimit = $this->promoSelected->usage_limit;
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function updatePromo()
    {

        $this->validate();
        try {
            PromoCode::updateOrCreate(
                ['id' => $this->promoId],
                [
                    'code' => $this->code,
                    'discount_percent' => $this->discountPercent,
                    'start_date' => $this->startDate,
                    'end_date' => $this->endDate,
                    'usage_limit' => $this->usageLimit,
                ]
            );

            Flux::modal('modal-detail-promo')->close();
            Flux::toast(variant: 'success', text: 'promo Berhasil Diupdate');

            $this->reset();
            $this->dispatch('trigger-updated-promos');
        } catch (\Throwable $th) {
            throw $th;
            Flux::toast(variant: 'error', text: 'Terjadi Kesalahan');
        }
    }

    public function render()
    {
        return view('livewire.dashboard.pages.promo.components.modal-detail-promo');
    }
}
