<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = Product::factory(50)->create();
        $doctors = Doctor::all();

        foreach ($products as $product) {
        $product->doctors()->sync($doctors->random());
        }
    }
}
