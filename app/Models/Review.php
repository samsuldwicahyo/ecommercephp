<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage; // Tambahkan ini

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'product_id',
        'rating',
        'title',
        'review',
        'media',
        'status'
    ];

    /**
     * Relasi: Ulasan dimiliki oleh satu Pengguna (User).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi: Ulasan milik satu Produk (Product).
     */
    // File: app/Models/Review.php
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    /**
     * Local Scope untuk mengambil hanya ulasan yang berstatus 'Published'.
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'Published');
    }

    /**
     * Accessor: Mendapatkan URL lengkap untuk Media (Penyempurnaan)
     * Ini memudahkan Anda memanggil URL gambar di Blade dengan $review->media_url
     */
    public function getMediaUrlAttribute()
    {
        if ($this->media) {
            return asset('storage/' . $this->media);
        }
        return null;
    }
}