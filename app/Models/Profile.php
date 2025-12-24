<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Profile extends Model
{
    use HasFactory, SoftDeletes;

//    protected $casts = ['birthday_at' => 'date'];
//    protected $appends = ['formatted_birthday_at'];



    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getFormattedBirthdayAtAttribute()
    {
        return $this->birthday_at ? $this->birthday_at->format('d.m.y') : null;
    }
}
