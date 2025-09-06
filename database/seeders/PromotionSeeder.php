<?php

namespace Database\Seeders;

use App\Models\Promotion;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PromotionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         Promotion::insert([
            ['description' => 'Giảm giá mùa hè', 'discount' => 10, 'start_date' => now(), 'end_date' => now()->addMonth(), 'quantity' => 50],
            ['description' => 'Black Friday', 'discount' => 20, 'start_date' => now(), 'end_date' => now()->addDays(10), 'quantity' => 100],
        ]);
    }
}
