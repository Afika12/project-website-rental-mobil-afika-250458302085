<?php

namespace Database\Factories;

use App\Models\Booking;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Payment>
 */
class PaymentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $booking = Booking::inRandomOrder()->first();
        return [
            'booking_id' => $booking->id,
            'amount' => $booking->total_price,
            'status' => fake()->randomElement(['pending', 'waiting review', 'success', 'rejected']),
            'transaction_id' => fake()->uuid(),
        ];
    }
}