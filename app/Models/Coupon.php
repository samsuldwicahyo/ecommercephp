<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'type',
        'value',
        'expiry_date',
        'is_active',
    ];

    // Opsional: Casting agar expiry_date otomatis jadi objek Carbon/Tanggal
    protected $casts = [
        'expiry_date' => 'datetime',
        'is_active' => 'boolean',
    ];
}