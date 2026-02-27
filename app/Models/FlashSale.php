<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FlashSale extends Model
{
    protected $fillable = [
        'title', 'discount_text', 'end_time', 'image_1', 'image_2', 'button_link', 'is_active'
    ];
// Carbon cast untuk memudahkan manipulasi tanggal di view
protected $casts = [
    'end_time' => 'datetime',
];
}
