<?php

namespace Database\Seeders;

use App\Models\PromoCode;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PromoCodeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        PromoCode::create([
            'code' => 'HEMAT10',
            'discount_percent' => 10,
            'start_date' => '2025-01-01',
            'end_date' => '2025-12-31',
            'usage_limit' => 100,
        ]);

        PromoCode::create([
            'code' => 'DRIVE20',
            'discount_percent' => 20,
            'start_date' => '2025-01-01',
            'end_date' => '2025-12-31',
            'usage_limit' => 50,
        ]);
    }
}