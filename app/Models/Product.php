<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'sku',
        'tags',
        'description',
        'images',
        'variant',
        'variant_value',
        'stock',
        'variants',
        'base_price',
        'discount_price',
        'vendor',
        'category',
        'collection',
        'status',
        'top_notes',
        'middle_notes',
        'base_notes',
    ];

    protected $casts = [
        'images' => 'array',
        'variants' => 'array',
    ];

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }

}

