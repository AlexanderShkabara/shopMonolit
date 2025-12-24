<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->titleMale(),
            'total' => fake()->numberBetween(100, 300),
            'status' => fake()->numberBetween(1, 3),
            'user_id' => User::inRandomOrder()->first()->id
        ];
    }
}
