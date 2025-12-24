<?php

namespace App\Models;

use App\Models\Traits\HasFilter;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory, SoftDeletes, HasFilter;

    protected $appends = ['status_title'];

    const STATUS_CREATED = 1;
    const STATUS_SUCCESS = 2;
    const STATUS_FAILED = 3;

    const STATUSES = [
        self::STATUS_CREATED => 'создан',
        self::STATUS_SUCCESS => 'оплачен',
        self::STATUS_FAILED => 'отменён',

    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'product_user', 'order_id', 'product_id')
            ->withPivot('qty');
    }

    public function getAmountAttribute()
    {
        $this->products->sum(function ($product) {
            return $product->pivot->qty * $product->price;
        });
    }

    public function getStatusTitleAttribute()
    {
        return self::STATUSES[$this->status];
    }

}
