<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Checkout>
 */
class CheckoutFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'booking_id' => rand(1, 15),
            'payment_method' => fake()->randomElement(['vnpay', 'momo', 'cash']),
            'amount' => fake()->randomFloat(2, 1000000, 10000000),
            'payment_status' => fake()->randomElement(['pending', 'paid', 'failed']),
            'transaction_id' => Str::uuid(),
        ];
    }
}
