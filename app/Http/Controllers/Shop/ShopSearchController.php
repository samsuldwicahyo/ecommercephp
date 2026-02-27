<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopSearchController extends Controller
{
    public function search(Request $request)
    {
        // 1. Ambil keyword dan bersihkan
        $keyword = trim($request->keyword);

        // 2. Validasi minimal karakter untuk menjaga performa server
        if (!$keyword || strlen($keyword) < 2) {
            return response()->json([]);
        }

        // 3. Query Database (Hanya ambil kolom yang dibutuhkan saja)
        $products = Product::where('status', 'Published')
            ->where(function ($q) use ($keyword) {
                $q->where('name', 'LIKE', "%{$keyword}%")
                  ->orWhere('sku', 'LIKE', "%{$keyword}%");
            })
            ->select(['id', 'name', 'slug', 'discount_price', 'base_price', 'images', 'stock'])
            ->orderByDesc('stock') // Menampilkan yang stoknya banyak (populer) di atas
            ->limit(8)
            ->get();

        // 4. Transformasi Data untuk dikirim ke JavaScript
        $result = $products->map(function ($product) {
            // Logika Gambar (Parsing JSON jika images disimpan sebagai string)
            $imagePath = 'no-image.png';
            $images = $product->images;
            
            if (!is_array($images)) {
                $images = json_decode($images, true);
            }

            if (!empty($images) && isset($images[0])) {
                $imagePath = $images[0];
            }

            return [
                'name'  => $product->name,
                'url'   => route('product.detail', $product->slug), 
                'price' => 'Rp' . number_format(
                    $product->discount_price ?? $product->base_price,
                    0, ',', '.'
                ),
                'image' => asset('storage/' . $imagePath),
                'in_stock' => $product->stock > 0 // Tambahan info stok jika perlu di dropdown
            ];
        });

        return response()->json($result);
    }
}