<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Order;
use App\Models\Favorite;
use App\Models\Cart;

/**
 * @property \Illuminate\Database\Eloquent\Collection|Product[] $favorites
 */
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
    'fname',
    'lname',
    'email',
    'password',
    'phone',
    'image',
    'address',
    'role',
];

    protected $hidden = ['password'];

    // Relations existantes
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class, 'admin_id');
    }

    // Relations Many-to-Many avec produits pour favorites
    public function favoriteProducts()
    {
        return $this->belongsToMany(Product::class, 'favorites')
                    ->withTimestamps();
    }
     public function favorites()
    {
        return $this->belongsToMany(Product::class, 'favorites'); 
        // 'favorites' = nom de la table pivot
    }

    // Relations Many-to-Many avec produits pour carts
    public function cartProducts()
    {
        return $this->belongsToMany(Product::class, 'carts')
                    ->withPivot('quantity')
                    ->withTimestamps();
    }
    // App\Models\User.php
    public function cart()
    {
        return $this->hasMany(Cart::class);
    }

}
