<?php

namespace App\Models;

use App\Models\Traits\HasFilter;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes, HasFilter;

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function doctors()
    {
        return $this->belongsToMany(Doctor::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class)->withPivot('qty');
    }

    public function productsInCart()
    {
        return $this->users()->products()->wherePivot('order_id', null)
            ->withPivot('qty');
    }


    public function files(): MorphMany
    {
        return $this->morphMany(File::class, 'fileable');
    }

    public function images()
    {
        return $this->hasMany(Image::class);
    }
}
