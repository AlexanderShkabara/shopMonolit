<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Doctor>
 */
class DoctorFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'specialization' => fake()->jobTitle,
            'name' => fake()->domainName,
            'second_name' => fake()->lastName,
            'third_name' => fake()->firstName,
            'work_period' => fake()->streetName,
            'experience' => fake()->numberBetween(1, 8),
        ];
    }
}
