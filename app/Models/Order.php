<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    /**
     * Menggunakan fillable lebih aman daripada guarded kosong untuk menghindari 
     * Mass Assignment vulnerability pada data sensitif.
     */
    protected $fillable = [
        'user_id',
        'order_number',
        'first_name',
        'last_name',
        'email',
        'phone',
        'address',
        'total_price',
        'payment_method',
        'discount',      
        'coupon_code',
        'status'
    ];

    /**
     * Relasi ke User (Opsional jika user login)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke Order Items (Detail Produk)
     */
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Relasi ke Order Activity (Log Status)
     */
    // app/Models/Order.php

    public function activity() // Ganti jadi activity agar cocok dengan Blade
    {
        // Gunakan hasMany ke model OrderActivity
        return $this->hasMany(OrderActivity::class, 'order_id');
    }

    /**
     * Helper untuk mendapatkan nama lengkap pemesan
     */
    public function getFullNameAttribute()
    {
        return "{$this->first_name} {$this->last_name}";
    }
}