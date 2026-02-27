<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'cart_items';

    // Kolom yang boleh diisi (Mass Assignment)
    protected $fillable = [
        'user_id',
        'product_id',
        'size',
        'quantity',
        'price',
    ];

    /**
     * Relasi ke Model User
     * Setiap item di keranjang dimiliki oleh satu user
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke Model Product
     * Digunakan untuk mengambil nama produk, gambar, dll di halaman Cart
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}