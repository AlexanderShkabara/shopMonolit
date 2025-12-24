<?php

namespace App\Services;

use App\Models\Product;

class ProductService
{

    public static function index()
    {

        return Product::all();
    }

    public static function store(array $data)
    {
        $product = Product::create($data);
        return $product;
    }

    public static function show(Product $product)
    {
        return $product;
    }

    public static function update(Product $product, array $data)
    {
        $product->update($data);
        $product = $product->fresh();
        return $product;
    }

    public static function destroy(Product $product)
    {
        return ProductService::destroy($product);
    }
}
