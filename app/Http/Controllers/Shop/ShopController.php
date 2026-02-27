<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        /* ================= BASE QUERY ================= */
        // Fokus mengambil data untuk grid produk saja
        $query = Product::query()
            ->where('status', 'Published')
            ->select('id', 'name', 'slug', 'base_price', 'discount_price', 'images', 'stock', 'category');

        /* ================= CATEGORY FILTER ================= */
        // Hanya memproses filter kategori jika checkbox dicentang
        if ($request->filled('category')) {
            $categories = is_array($request->category) ? $request->category : [$request->category];
            $query->whereIn('category', $categories);
        }

        /* ================= SORTING ================= */
        // Urutan standar: Populer (stok terbanyak) lalu terbaru
        $query->orderByDesc('stock')
              ->orderByDesc('created_at');

        /* ================= PAGINATION ================= */
        // Kelipatan 3 atau 4 agar rapi di grid (12 produk per halaman)
        $products = $query->paginate(12)->withQueryString();

        return view('shop.shop-page', compact('products'));
    }
}