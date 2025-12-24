<?php

namespace App\Models;

use App\Models\Traits\HasFilter;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Promocode extends Model
{
    use HasFactory, SoftDeletes, HasFilter;

    protected $casts = ['expired_at' => 'date'];
//    protected $appends = ['formatted_expired_at'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function files(): MorphMany
    {
        return $this->morphMany(File::class, 'fileable');
    }

//    public function getFormattedExpiredAtAtAttribute()
//    {
//        return $this->expired_at ? $this->expired_at->format('d.m.y') : null;
//    }
}
