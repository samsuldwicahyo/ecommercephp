<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Midtrans\Config;
use Midtrans\Snap;
use Exception;

class PaymentController extends Controller
{
    /**
     * Menampilkan halaman pembayaran Snap Midtrans
     * Berdasarkan Route: /payment/pay/{order_id}
     */
    public function pay($order_id) // Mengambil parameter langsung dari URL {order_id}
    {
        try {
            // 1. Ambil data order beserta item dan produknya
            // Menggunakan findOrFail agar otomatis 404 jika ID tidak valid
            $order = Order::with('items.product')->findOrFail($order_id);

            // 2. Konfigurasi Midtrans dari file config/.env
            Config::$serverKey = config('midtrans.server_key');
            Config::$isProduction = (bool) config('midtrans.is_production');
            Config::$isSanitized = (bool) config('midtrans.is_sanitized');
            Config::$is3ds = (bool) config('midtrans.is_3ds');

            // 3. Siapkan detail item
            // Midtrans mewajibkan (price * qty) + diskon == gross_amount
            $item_details = [];
            foreach ($order->items as $item) {
                $item_details[] = [
                    'id'       => 'PRD-' . $item->product_id,
                    'price'    => (int) $item->price, 
                    'quantity' => (int) $item->quantity,
                    'name'     => substr($item->product->name, 0, 50), 
                ];
            }

            // 4. Tambahkan diskon sebagai item dengan harga MINUS jika ada
            if ($order->discount > 0) {
                $item_details[] = [
                    'id'       => 'DISC-01',
                    'price'    => -(int) $order->discount, 
                    'quantity' => 1,
                    'name'     => 'Kupon Diskon',
                ];
            }

            // 5. Parameter Transaksi
            $params = [
                'transaction_details' => [
                    // Tambahkan timestamp agar Order ID selalu unik (Syarat Production)
                    'order_id' => $order->order_number . '-' . time(), 
                    'gross_amount' => (int) $order->total_price,
                ],
                'customer_details' => [
                    'first_name' => $order->first_name,
                    'last_name'  => $order->last_name,
                    'email'      => $order->email,
                    'phone'      => $order->phone,
                ],
                'item_details' => $item_details,
                'expiry' => [
                    'start_time' => date("Y-m-d H:i:s O"),
                    'unit'       => 'day',
                    'duration'   => 1
                ],
            ];

            // 6. Generate Snap Token
            $snapToken = Snap::getSnapToken($params);

            // 7. Arahkan ke view payment
            return view('shop.payment', compact('snapToken', 'order'));

        } catch (Exception $e) {
            // Log error untuk pengecekan admin
            \Log::error("Midtrans Payment Error: " . $e->getMessage());
            
            return redirect()->route('account.orders')
                             ->with('error', 'Gagal memproses pembayaran: ' . $e->getMessage());
        }
    }

    /**
     * Menangani notifikasi dari Midtrans (Webhook)
     */
    public function callback(Request $request)
    {
        // Logika update status database diletakkan di sini
        // Pastikan Route ini di luar Middleware Auth di web.php
    }
}
