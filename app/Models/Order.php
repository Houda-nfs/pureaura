<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'delivery_id',
        'name',
        'phone', 
        'address', 
        'city',
        'payment_method', 
        'total', 
        'status', 
        'payment_status'
    ];


    protected static function booted()
    {
        // When an order is created
        static::created(function ($order) {
            OrderHistory::create([
                'order_id' => $order->id,
                'user_id' => $order->user_id,
                'total' => $order->total,
                'status' => $order->status,
                'payment_status' => $order->payment_status,
                'name' => $order->name,
                'phone' => $order->phone,
                'address' => $order->address,
                'city' => $order->city
            ]);
        });
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function delivery()
    {
        return $this->belongsTo(Delivery::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}


