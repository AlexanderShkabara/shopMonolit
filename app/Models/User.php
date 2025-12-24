<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Traits\HasFilter;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes, HasFilter;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    protected $appends = ['is_admin'];

//    public function notes()
//    {
//        return $this->hasMany(Note::class, 'user_id', 'id');
//    }


    public function roles()
    {
        return $this->belongsToMany(Role::class);
    }


    public function getIsAdminAttribute()
    {
        return $this->roles->pluck('title')->contains(Role::ROLE_ADMIN);
    }


    public function games()
    {
        return $this->hasMany(Game::class, 'game_id', 'id');
    }


//    public function points()
//    {
//        return $this->hasMany(Point::class, 'point_id', 'id');
//    }

    public function teams()
    {
        return $this->hasMany(Team::class, 'team_id', 'id');
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function promocodes()
    {
        return $this->hasMany(Promocode::class);
    }

    public function is_active_promocode()
    {
        return $this->hasOne(Promocode::class)->where('is_active', true);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function profile()
    {
        return $this->hasOne(Profile::class);
    }

    public function badges(): MorphToMany
    {
        return $this->morphToMany(Badge::class, 'badgeable');
    }


    public function files(): MorphMany
    {
        return $this->morphMany(File::class, 'fileable');
    }


    public function products()
    {
        return $this->belongsToMany(Product::class);
    }


    public function productsInCart()
    {
        return $this->products()->wherePivot('order_id', null)
            ->withPivot('qty');
    }

    public function productsInOrder(Order $order)
    {
        return $this->products()->wherePivot('order_id', $order->id);
    }

    public function getTotalInCartAttribute(): int
    {
        $total = 0;
        foreach ($this->productsInCart as $product) {
            $total += (int) $product->price * (int)$product->pivot->qty;
        }
        return $total;
    }


    public function getAmountInCartAttribute(): int
    {
        $amount = 0;
        foreach ($this->productsInCart as $product) {
            $amount += (int) $product->pivot->qty;
        }
        return $amount;
    }

//        public function getAmountInCartAttribute()
//    {
//
//        $this->productsInCart->sum(function ($product): int {
//            return (int) $product->pivot->qty;
//        });
//    }


}
