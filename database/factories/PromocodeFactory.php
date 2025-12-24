<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Promocode>
 */
class PromocodeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [

            'code' => fake()->titleFemale,
            'value' => fake()->numberBetween(100, 500),
            'limit_from' => fake()->numberBetween(1000, 5000),
            'expired_at' => fake()->date,
            'user_id' => null,
        ];
    }
}
