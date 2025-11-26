<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'car_id',
        'start_date',
        'end_date',
        'total_days',
        'total_price',
        'message',
    ];

    protected $casts = [
        'count_days' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function car(): BelongsTo
    {
        return $this->belongsTo(Car::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }

    public function promo(): HasOne
    {
        return $this->hasOne(BookingPromo::class);
    }

    public function carAttachments(): HasManyThrough
    {
        return $this->hasManyThrough(
            Attachment::class,
            Car::class,
            'id', // Foreign key on the cars table...
            'car_id', // Foreign key on the attachments table...
            'car_id', // Local key on the bookings table...
            'id' // Local key on the cars table...
        );
    }
}
