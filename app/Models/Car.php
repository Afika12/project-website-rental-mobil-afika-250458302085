<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Support\Str;

class Car extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'brand_id',
        'model',
        'year',
        'price_per_day',
        'seats',
        'transmission',
        'description',
    ];

    protected $casts = [
        'price' => 'integer',
    ];

    public static function boot()
    {
        parent::boot();

        static::saving(function ($car) {
            if (empty($car->slug)) {
                $car->slug = static::generateUniqueSlug($car->name);
            }
        });
    }

    public function update(array $attributes = [], array $options = [])
    {
        if (isset($attributes['title']) && $attributes['title'] !== $this->title) {
            $attributes['slug'] = static::generateUniqueSlug($attributes['title']);
        }
        return parent::update($attributes, $options);
    }

    /**
     * Fungsi untuk menghasilkan slug unik
     */
    public static function generateUniqueSlug($name)
    {
        $slug = Str::slug($name);
        $originalSlug = $slug;

        $count = 1;
        while (static::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count;
            $count++;
        }
        return $slug;
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(Attachment::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function reviews(): HasManyThrough
    {
        return $this->hasManyThrough(Review::class,  Booking::class);
    }
}
