<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        // 1. Ambil 1 produk unggulan untuk "Hero/Deals section"
        // Karena diskon sudah tidak ada, kita ambil produk terbaru yang memiliki rating tertinggi
        $deal = Product::withAvg([
            'reviews' => function ($query) {
                $query->published();
            }
        ], 'rating')
            ->withCount([
                'reviews' => function ($query) {
                    $query->published();
                }
            ])
            ->orderBy('reviews_avg_rating', 'desc') // Utamakan yang ratingnya bagus
            ->latest()
            ->first();

        // 2. Ambil produk untuk slider dengan LOGIKA FILTER
        $query = Product::withAvg([
            'reviews' => function ($query) {
                $query->published();
            }
        ], 'rating')
            ->withCount([
                'reviews' => function ($query) {
                    $query->published();
                }
            ]);

        // Logika Anti-Duplikasi: Jangan tampilkan produk yang sudah ada di bagian $deal
        if ($deal) {
            $query->where('id', '!=', $deal->id);
        }

        // Terapkan Filter sesuai klik user di Frontend
        if ($request->filter == 'terbaru') {
            $query->latest();
        } elseif ($request->filter == 'best_seller') {
            $query->orderBy('reviews_count', 'desc');
        } elseif ($request->filter == 'unggulan') {
            $query->where('is_flash_sale', true);
        } else {
            $query->latest();
        }
    
        $products = $query->take(6)->get();
    
        // JIKA REQUEST ADALAH AJAX, kirimkan partial HTML saja
        if ($request->ajax()) {
            return view('components.product_list', compact('products'))->render();
        }
    
        // JIKA REQUEST BIASA, kirim halaman penuh
        $deal = Product::orderBy('base_price', 'desc')->first(); // Contoh produk deal
        return view('welcome', compact('products', 'deal'));
    }
}