<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\Car;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Booking>
 */
class BookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startDate = fake()->dateTimeBetween('+1 day', '+1 month');
        $endDate = fake()->dateTimeBetween($startDate, (clone $startDate)->modify('+2 weeks'));
        $car = Car::inRandomOrder()->first();
        $days = $startDate->diff($endDate)->days;
        $totalPrice = $car->price_per_day * $days;

        return [
            'user_id' => User::inRandomOrder()->first()->id,
            'car_id' => $car->id,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'total_days' => $days,
            'total_price' => $totalPrice,
        ];
    }

    /**
     * Configure the model factory.
     */
    public function configure(): static
    {

        return $this->afterCreating(function (Booking $booking) {
            $initials = collect(explode(' ', config('app.name')))
                ->map(fn($word) => strtoupper($word[0] ?? ''))
                ->join('');

            Payment::factory()->create([
                'booking_id' => $booking->id,
                'amount' => $booking->total_price,
                'status' => fake()->randomElement(['PENDING', 'WAITING_REVIEW', 'ACCEPTED', 'FINISHED', 'REJECTED']),
                'transaction_id' => $initials . '_' . strtoupper(fake()->bothify('??##??##')),
            ]);
        });
    }
}
