<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    // app/Models/OrderItem.php
    protected $fillable = ['order_id', 'product_id', 'product_name', 'quantity', 'price', 'size'];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
