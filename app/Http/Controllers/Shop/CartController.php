<?php

namespace App\Http\Controllers\Shop;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\CartItem;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silahkan login terlebih dahulu.');
        }

        $cart = CartItem::with('product')
            ->where('user_id', Auth::id())
            ->get();

        $totalPrice = $cart->sum(fn($item) => $item->price * $item->quantity);
        $totalQuantity = $cart->sum('quantity');

        // --- LOGIKA DISKON MULAI DI SINI ---
        if (session()->has('coupon')) {
            $couponData = session('coupon');
            $coupon = \App\Models\Coupon::where('code', $couponData['code'])->first();

            if ($coupon) {
                // Hitung ulang nominal diskon berdasarkan total belanja terbaru
                $discountValue = ($coupon->type == 'percentage')
                    ? ($coupon->value / 100) * $totalPrice
                    : $coupon->value;

                // Update session dengan nominal diskon terbaru
                session()->put('coupon', [
                    'code' => $coupon->code,
                    'discount' => $discountValue,
                ]);
            }
        }
        // --- LOGIKA DISKON SELESAI ---

        $cartMapped = $cart->mapWithKeys(function ($item) {
            $mainImage = (is_array($item->product->images) && count($item->product->images) > 0)
                ? $item->product->images[0] : null;

            return [
                $item->id => [
                    'id' => $item->product_id,
                    'name' => $item->product->name,
                    'quantity' => $item->quantity,
                    'price' => $item->price,
                    'size' => $item->size,
                    'image' => $mainImage,
                ]
            ];
        });

        return view('shop.cart', [
            'cart' => $cartMapped,
            'totalPrice' => $totalPrice,
            'totalQuantity' => $totalQuantity
        ]);
    }

    public function addToCart(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('info', 'Silahkan login untuk belanja.');
        }

        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'size' => 'nullable|string',
        ]);

        $product = Product::findOrFail($request->product_id);
        $size = $request->size ?? 'Default';

        // Hitung harga berdasarkan varian/diskon
        $finalPrice = $product->discount_price > 0 ? $product->discount_price : $product->base_price;
        if (!empty($product->variants) && $size !== 'Default') {
            foreach ($product->variants as $variant) {
                if (trim($variant['size'] ?? '') === trim($size)) {
                    $finalPrice = $variant['price'];
                    break;
                }
            }
        }

        // Update jika item sama (produk + size) sudah ada
        $existingItem = CartItem::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->where('size', $size)
            ->first();

        if ($existingItem) {
            $existingItem->increment('quantity', $request->quantity);
        } else {
            CartItem::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'size' => $size,
                'quantity' => $request->quantity,
                'price' => $finalPrice
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function removeCart($id)
    {
        $cartItem = CartItem::where('id', $id)
            ->where('user_id', Auth::id())
            ->first();

        if ($cartItem) {
            $cartItem->delete();

            // Jika keranjang kosong total setelah dihapus, bersihkan kupon
            if (CartItem::where('user_id', Auth::id())->count() == 0) {
                session()->forget('coupon');
            }

            return redirect()->back()->with('success', 'Item dihapus.');
        }

        return redirect()->back()->with('error', 'Item tidak ditemukan.');
    }

    public function updateQuantity(Request $request)
    {
        $item = CartItem::where('id', $request->item_id)
            ->where('user_id', Auth::id())
            ->first();

        if (!$item)
            return response()->json(['success' => false], 404);

        // 1. Update Jumlah
        if ($request->action == 'plus') {
            $item->increment('quantity');
        } elseif ($request->action == 'minus' && $item->quantity > 1) {
            $item->decrement('quantity');
        }

        // 2. Hitung Total Harga Baru
        $allCartItems = CartItem::where('user_id', Auth::id())->get();
        $totalPrice = $allCartItems->sum(fn($i) => $i->quantity * $i->price);

        // 3. HITUNG ULANG DISKON (Penting agar diskon % ikut naik saat qty naik)
        $discountAmount = 0;
        if (session()->has('coupon')) {
            $couponData = session('coupon');
            $coupon = \App\Models\Coupon::where('code', $couponData['code'])->first();

            if ($coupon) {
                // Gunakan 'percent' sesuai database Anda
                $discountAmount = ($coupon->type == 'percent')
                    ? ($totalPrice * $coupon->value) / 100
                    : $coupon->value;

                // Pastikan diskon tidak melebihi harga total
                $discountAmount = min($discountAmount, $totalPrice);

                // Simpan nilai diskon terbaru ke session
                session()->put('coupon.discount', $discountAmount);
            }
        }

        $grandTotal = $totalPrice - $discountAmount;

        return response()->json([
            'success' => true,
            'quantity' => $item->quantity,
            'subtotal' => 'Rp' . number_format($item->quantity * $item->price, 0, ',', '.'),
            'totalPrice' => 'Rp' . number_format($totalPrice, 0, ',', '.'),
            'totalPriceGrand' => 'Rp' . number_format($grandTotal, 0, ',', '.'),
            'discountAmount' => 'Rp' . number_format($discountAmount, 0, ',', '.'),
            'totalQuantity' => $allCartItems->sum('quantity')
        ]);
    }

    /**
     * PERBAIKAN FUNGSI CLEAR
     * Menghapus data dari Database, bukan hanya Session
     */
    public function clear()
    {
        if (Auth::check()) {
            // Hapus semua item keranjang milik user di DATABASE
            CartItem::where('user_id', Auth::id())->delete();

            // Hapus session kupon jika ada
            session()->forget('coupon');
            session()->forget('cart'); // Tetap lakukan ini untuk jaga-jaga

            return redirect()->back()->with('success', 'Keranjang belanja telah dikosongkan.');
        }

        return redirect()->route('login');
    }
}