<?php

namespace App\Models;

use App\Models\Traits\HasFilter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Transaction extends Model
{
    use HasFactory, SoftDeletes, HasFilter;



    const STATUS_CREATED = 1;
    const STATUS_SUCCESS = 2;
    const STATUS_FAILED = 3;
    const STATUS_EXTERNAL_FAILED = 4;

    const STATUSES = [
        self::STATUS_CREATED => 'создан',
        self::STATUS_SUCCESS => 'оплачен',
        self::STATUS_FAILED => 'отменён',
        self::STATUS_EXTERNAL_FAILED => 'ошибка платёжки',
    ];

    const TYPE_DEBIT = 1;
    const TYPE_CREDIT = 2;

    const TYPES = [
        self::TYPE_DEBIT => 'пополнение баланса',
        self::TYPE_CREDIT => 'оплата заказа',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function getProfileBalanceAttribute()
    {
        return $this->user->profile->balance;
    }

    public function getPromocodeValueAttribute()
    {
        return $this->user->promocodes->where('is_active', true);
    }
}
