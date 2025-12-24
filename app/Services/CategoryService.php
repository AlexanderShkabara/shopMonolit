<?php

namespace App\Services;

use App\Models\Category;

class CategoryService
{

    public static function index()
    {

        return Category::all();
    }

    public static function store(array $data)
    {
        return Category::create($data);
    }

    public static function show(Category $category)
    {
        return $category;
    }

    public static function update(Category $category, array $data)
    {
        $category->update($data);
        return $category->fresh();
    }

    public static function destroy(Category $category)
    {
        return $category->delete();
    }
}
