<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'discount',
        'stock',
        'is_featured',
        'is_bestseller',
        'is_new',
        'category_id',
        'brand_id',
        'ingredients',
        'volume',
        'gender',
        'image1',
        'image2',
        'image3',
        'image4',
        'how_use',
    ];

    protected $casts = [
        'is_featured'   => 'boolean',
        'is_bestseller' => 'boolean',
        'is_new'        => 'boolean',
        'price'         => 'float',
        'discount'      => 'integer',
    ];

    /* ================= RELATIONS ================= */

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function favoritedByUsers()
    {
        return $this->belongsToMany(User::class, 'favorites')
            ->withTimestamps();
    }

    public function cartedByUsers()
    {
        return $this->belongsToMany(User::class, 'carts')
            ->withPivot('quantity')
            ->withTimestamps();
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    /* ================= IMAGES ACCESSORS ================= */

    public function getImage1Attribute($value)
    {
        return $value ?: 'uploads/placeholder.jpg';
    }

    public function isFavorited()
    {
        if (!auth()->check()) return false;

        return $this->favorites()->where('user_id', auth()->id())->exists();
    }

    public function favorites()
    {
        return $this->hasMany(\App\Models\Favorite::class);
    }

    public function getImage2Attribute($value)
    {
        return $value ?: $this->image1;
    }

    public function getImage3Attribute($value)
    {
        return $value ?: $this->image1;
    }

    public function getImage4Attribute($value)
    {
        return $value ?: $this->image1;
    }
}
