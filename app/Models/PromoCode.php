<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PromoCode extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'discount_percent',
        'start_date',
        'end_date',
        'usage_limit',
    ];

    public function bookingPromos(): HasMany
    {
        return $this->hasMany(BookingPromo::class);
    }
}
