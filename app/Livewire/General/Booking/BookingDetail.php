<?php

namespace App\Livewire\General\Booking;

use App\Models\Booking;
use App\Models\PromoCode;
use Flux\Flux;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

class BookingDetail extends Component
{
    #[Layout('components.layouts.general')]


    public $booking_id;
    public $codePromo;
    public $isVerifiedCodePromo = false;
    public $promoSelected;
    public $discount = 0;
    public $discountAmount;
    public $limitUsagePromo = 0;
    public $transactionId;
    public function mount($booking_id)
    {
        $this->booking_id = $booking_id;
    }

    #[Computed()]
    public function booking()
    {
        $booking = Booking::with('car', 'user', 'payment', 'promo')->find($this->booking_id);

        if (!$booking)
            abort(404);

        return $booking;
    }

    private function findValidPromo(?string $code): ?PromoCode
    {
        if (empty($code)) {
            return null;
        }
        return PromoCode::where('code', $code)
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now())
            ->first();
    }

    public function checkKodePromo()
    {
        $promo = $this->findValidPromo($this->codePromo);

        if ($promo) {
            $this->promoSelected = $promo;
            $this->isVerifiedCodePromo = true;
            $this->discount = $promo->discount_percent;
            $this->limitUsagePromo = $promo->usage_limit;
            Flux::toast(variant: 'success', text: 'Kode Promo Valid');
        } else {
            $this->isVerifiedCodePromo = false;
            $this->promoSelected = null;
            $this->discount = 0;
            $this->limitUsagePromo = 0;
            if (!empty($this->codePromo)) {
                Flux::toast(variant: 'danger', text: 'Kode Promo Tidak Valid');
            }
        }
    }

    public function applyPromo()
    {
        $booking = $this->booking();
        $payment = $booking->payment;
        if (!$payment) {
            return;
        }

        $originalPrice = $booking->car->price_per_day * $booking->total_days;
        $discountAmount = 0;

        $wasPromoApplied = $booking->promo()->exists();
        $booking->promo()->delete();

        // $discountAmount = ($amount * $discount) / 100;

        $promo = $this->findValidPromo($this->codePromo);

        // dd($promo);
        if ($promo) {
            // dd($originalPrice, $promo->discount_percent);
            $calculatedDiscount = $originalPrice * $promo->discount_percent / 100;

            // dd($calculatedDiscount);
            // dd($promo->usage_limit);
            $discountAmount = ($promo->usage_limit < $calculatedDiscount)
                ? $promo->usage_limit
                : $calculatedDiscount;

            // dd($discountAmount);
            $booking->promo()->create([
                'promo_id' => $promo->id,
                'booking_id' => $booking->id,
                'discount_percent' => $promo->discount_percent,
                'discount_amount' => $discountAmount,
            ])->save();

            $promo->save();

            $this->isVerifiedCodePromo = true;
            $this->promoSelected = $promo;
            $this->discount = $promo->discount_percent;
            $this->limitUsagePromo = $promo->usage_limit;
            Flux::toast(variant: 'success', text: 'Kode Promo Berhasil Digunakan!');
        } else {
            $this->isVerifiedCodePromo = false;
            $this->promoSelected = null;
            $this->discount = 0;
            $this->limitUsagePromo = 0;
            if (!empty($this->codePromo)) {
                Flux::toast(variant: 'danger', text: 'Kode Promo Tidak Valid');
            } elseif ($wasPromoApplied) {
                Flux::toast(variant: 'info', text: 'Promo dihapus.');
            }
        }

        $payment->amount = $originalPrice - $discountAmount;
        $payment->save();
    }

    public function save()
    {
        $this->applyPromo();
        return redirect()->route('dashboard.payment.detail', $this->booking->payment->transaction_id);
    }
    public function render()
    {
        return view('livewire.general.booking.booking-detail');
    }
}
