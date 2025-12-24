<?php

namespace App\Http\Filters;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class ProductFilter extends AbstractFilter
{
    protected array $keys = [
        'title',
        'vendor_code',
        'price_from',
        'price_to',
        'description',
        'duration_from',
        'duration_to',
        'contraindication',
        'readings',
        'category_id',
        'category_title',
        'created_from',
        'created_to',
    ];

    protected function title(Builder $builder, $value)
    {
        $builder->where('title', 'like', "%$value%");
    }

    protected function description(Builder $builder, $value)
    {
        $builder->where('description', 'like', "%$value%");
    }

    protected function vendorCode(Builder $builder, $value)
    {
        $builder->where('vendor_code', 'like', "%$value%");
    }

    protected function contraindication(Builder $builder, $value)
    {
        $builder->where('contraindication', 'like', "%$value%");
    }

    protected function readings(Builder $builder, $value)
    {
        $builder->where('readings', 'like', "%$value%");
    }

    protected function priceFrom(Builder $builder, $value)
    {
        $builder->where('price', '>=', $value);
    }

    protected function priceTo(Builder $builder, $value)
    {
        $builder->where('price', '<=', $value);
    }

    protected function durationFrom(Builder $builder, $value)
    {
        $builder->where('duration', '>=', $value);
    }

    protected function durationTo(Builder $builder, $value)
    {
        $builder->where('duration', '<=', $value);
    }

    protected function createdFrom(Builder $builder, $value)
    {
        $builder->where('created_at', '>=', $value);
    }

    protected function createdTo(Builder $builder, $value)
    {
        $builder->where('created_at', '<=', $value);
    }

    protected function categoryId(Builder $builder, $value)
    {
        $builder->where('category_id', $value);
    }

    protected function categoryTitle(Builder $builder, $value)
    {
        $builder->whereHas('category', function ($category) use ($value) {
            return $category->where('title', 'like', "%$value%");
        });
    }


}
