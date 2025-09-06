<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Tour>
 */
class TourFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'description' => fake()->paragraph(),
            'thumbnail' => fake()->imageUrl(640, 480, 'travel'),
            'quantity' => rand(10, 100),
            'price_adult' => fake()->randomFloat(2, 500000, 5000000),
            'price_child' => fake()->randomFloat(2, 300000, 2000000),
            'duration' => rand(1, 10) . ' ngày',
            'status' => 'active',
            'itinerary' => fake()->paragraph(2),
        ];
    }
}
