<?php

namespace App\Livewire\Dashboard\Pages\Promo\Components;

use App\Models\PromoCode;
use Flux\Flux;
use Livewire\Component;

class ModalCreatePromo extends Component
{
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
        'startDate.required' => 'Waktu mulai harus diisi',
        'endDate.required' => 'Waktu selesai harus diisi',
        'usageLimit.required' => 'usage limit harus diisi',
        'usageLimit.numeric' => 'usage limit harus berupa angka',
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }
    public function createPromo()
    {

        $this->validate();
        try {
            PromoCode::create([
                'code' => $this->code,
                'discount_percent' => $this->discountPercent,
                'start_date' => $this->startDate,
                'end_date' => $this->endDate,
                'usage_limit' => $this->usageLimit,
            ]);

            Flux::modal('modal-create-promo')->close();
            Flux::toast(variant: 'success', text: 'promo Berhasil Ditambahkan');

            $this->reset();
            $this->dispatch('trigger-updated-promos');
        } catch (\Throwable $th) {
            throw $th;
            Flux::toast(variant: 'error', text: 'Terjadi Kesalahan');
        }
    }
    public function render()
    {
        return view('livewire.dashboard.pages.promo.components.modal-create-promo');
    }
}
