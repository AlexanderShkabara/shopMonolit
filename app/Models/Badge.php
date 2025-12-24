<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Badge extends Model
{
    use HasFactory, SoftDeletes;

    public function users()
    {
        return $this->morphedByMany(User::class, 'badgeable');
    }

    public function doctors()
    {
        return $this->morphedByMany(Doctor::class, 'badgeable');
    }
}
