<?php

namespace Database\Factories;

use App\Models\Brand;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Car>
 */
class CarFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->company() . ' ' . fake()->word(),
            'brand_id' => Brand::inRandomOrder()->first()->id,
            'model' => fake()->word(),
            'year' => fake()->numberBetween(2015, 2025),
            'price_per_day' => fake()->numberBetween(50000, 500000),
            'seats' => fake()->numberBetween(2, 8),
            'transmission' => fake()->randomElement(['manual', 'automatic']),
            'description' => fake()->paragraph(),
        ];
    }
}