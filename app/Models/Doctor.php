<?php

namespace App\Models;

use App\Models\Traits\HasFilter;
use http\Exception\BadUrlException;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Doctor extends Model
{
    use HasFactory, SoftDeletes, HasFilter;

    public function products()
    {
        return $this->belongsToMany(Product::class);
    }


    public function files(): MorphMany
    {
        return $this->morphMany(File::class, 'fileable');
    }

    public function badges() : MorphToMany
    {
        return $this->morphToMany(Badge::class, 'badgeable');
    }

    public function getFullNameAttribute()
    {
//        return $this->name . ' ' . $this->profile->second_name . ' ' . $this->profile->third_name;
        return implode(' ', [$this->name, $this->profile->second_name, $this->profile->third_name]);
    }
}
