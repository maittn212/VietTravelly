<?php

namespace Database\Factories;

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
        return [
            'tour_id' => rand(1, 10),
            'user_id' => rand(1, 5),
            'booking_date' => fake()->dateTimeBetween('now', '+1 month'),
            'num_adult' => rand(1, 5),
            'num_children' => rand(0, 3),
            'status' => 'pending',
            'special_request' => fake()->sentence(),
        ];
    }
}
