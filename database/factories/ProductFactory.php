<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
           'title' => fake()->streetName,
           'vendor_code' => fake()->numberBetween(200,800),
           'price' => fake()->numberBetween(200,800),
           'description' => fake()->colorName,
           'duration' => fake()->numberBetween(20,80),
            'contraindication' => fake()->text,
           'readings' => fake()->text,
           'category_id' => Category::inRandomOrder()->first()->id
        ];
    }
}
