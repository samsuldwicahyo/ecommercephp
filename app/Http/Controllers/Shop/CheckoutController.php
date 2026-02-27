<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\CartItem;
use App\Models\Coupon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function index()
    {
        $cartItems = CartItem::with('product')->where('user_id', Auth::id())->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja Anda kosong!');
        }

        $totalPrice = $cartItems->sum(function ($item) {
            return $item->price * $item->quantity;
        });

        $discount = 0;
        $couponCode = null;
        if (session()->has('coupon')) {
            $discount = session('coupon.discount');
            $couponCode = session('coupon.code');
        }

        $grandTotal = max(0, $totalPrice - $discount);
        $totalQuantity = $cartItems->sum('quantity');

        $itemDetails = $cartItems->map(function ($item) {
            return [
                'id' => 'PROD-' . $item->product_id,
                'price' => (int) $item->price,
                'quantity' => (int) $item->quantity,
                'name' => substr($item->product->name, 0, 50),
            ];
        })->toArray();

        if ($discount > 0) {
            $itemDetails[] = [
                'id' => 'DISC-' . $couponCode,
                'price' => -(int) $discount,
                'quantity' => 1,
                'name' => 'Diskon Kupon: ' . $couponCode,
            ];
        }

        // GENERATE TOKEN
        $snapToken = $this->generateMidtransToken($grandTotal, $itemDetails);

        return view('shop.checkout', compact('cartItems', 'totalPrice', 'discount', 'grandTotal', 'totalQuantity', 'snapToken'));
    }

    private function generateMidtransToken($totalAmount, $itemDetails)
{
    \Midtrans\Config::$serverKey = config('midtrans.server_key');
    \Midtrans\Config::$isProduction = (bool) config('midtrans.is_production');
    \Midtrans\Config::$isSanitized = (bool) config('midtrans.is_sanitized');
    \Midtrans\Config::$is3ds = (bool) config('midtrans.is_3ds');

    $params = [
        'transaction_details' => [
            // Gunakan ORD-LIVE agar berbeda dari testing sebelumnya
            'order_id' => 'ORD-LIVE-' . time() . '-' . Auth::id(),
            'gross_amount' => (int) $totalAmount,
        ],
        'item_details' => $itemDetails,
        'customer_details' => [
            'first_name' => Auth::user()->name ?? 'Customer',
            'email' => Auth::user()->email ?? 'customer@example.com',
        ],
    ];

    try {
        return \Midtrans\Snap::getSnapToken($params);
    } catch (\Exception $e) {
        \Log::error("Midtrans Error: " . $e->getMessage());
        return null;
    }
}

    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|numeric',
            'payment_method' => 'required|in:midtrans,pickup'
        ]);

        $cartItems = CartItem::with('product')->where('user_id', Auth::id())->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('home')->with('error', 'Keranjang Anda kosong.');
        }

        $totalPrice = $cartItems->sum(fn($item) => $item->price * $item->quantity);
        $discount = session()->has('coupon') ? session('coupon.discount') : 0;
        $grandTotal = max(0, $totalPrice - $discount);

        DB::beginTransaction();
        try {
            $order = Order::create([
                'user_id' => Auth::id(),
                'order_number' => 'INV-' . strtoupper(uniqid()),
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'phone' => $request->phone,
                'total_price' => $grandTotal,
                'discount' => $discount,
                'coupon_code' => session('coupon.code'),
                'payment_method' => $request->payment_method,
                'payment_status' => ($request->payment_method == 'midtrans') ? 'waiting' : 'unpaid',
                'status' => 'pending',
                'address' => 'Ambil di Toko (Self-Pickup)',
            ]);

            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id'     => $order->id,
                    'product_id'   => $item->product_id,
                    'product_name' => $item->product->name,
                    'quantity'     => $item->quantity,
                    'price'        => $item->price,
                    'size'         => $item->size,
                ]);

                if ($item->product) {
                    $item->product->decrement('stock', $item->quantity);
                }
            }

            if (session()->has('coupon')) {
                Coupon::where('code', session('coupon.code'))->increment('used');
            }

            CartItem::where('user_id', Auth::id())->delete();
            session()->forget('coupon');

            DB::commit();

            return redirect()->route('checkout.success', ['order' => $order->id])
                ->with('success', 'Pesanan Anda berhasil diproses!');

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error("Checkout Error: " . $e->getMessage());
            return back()->with('error', 'Gagal memproses pesanan: ' . $e->getMessage());
        }
    }
}
