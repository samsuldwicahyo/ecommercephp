<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Coupon;
use App\Models\CartItem;
use App\Models\Product; // Pastikan ini diimport untuk hitung harga
use Illuminate\Support\Facades\Auth;

class CouponController extends Controller
{
    // ==========================
    // AREA ADMIN
    // ==========================

    public function edit()
    {
        $coupon = Coupon::first() ?? new Coupon();
        return view('admin.coupons.edit', compact('coupon'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
            'type' => 'required|in:fixed,percent',
            'value' => 'required|numeric|min:0',
            'limit' => 'required|integer|min:1',
            'expiry_date' => 'required',
        ]);

        Coupon::updateOrCreate(
            ['id' => $request->id],
            [
                'code' => strtoupper($request->code),
                'type' => $request->type,
                'value' => $request->value,
                'limit' => $request->limit,
                'expiry_date' => $request->expiry_date,
                'is_active' => $request->has('is_active') ? 1 : 0,
            ]
        );

        return redirect()->back()->with('success', 'Kupon database berhasil diperbarui!');
    }

    // ==========================
    // AREA CUSTOMER (CART)
    public function apply(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'Silahkan login terlebih dahulu.']);
        }

        $coupon = Coupon::where('code', strtoupper($request->code))
            ->where('is_active', true)
            ->where('expiry_date', '>', now())
            ->first();

        if (!$coupon) {
            return response()->json(['success' => false, 'message' => 'Kupon tidak valid atau kadaluwarsa.']);
        }

        // Cek kuota
        if ($coupon->used >= $coupon->limit) {
            return response()->json(['success' => false, 'message' => 'Kuota kupon sudah habis.']);
        }

        // HITUNG TOTAL DARI DATABASE (Menggunakan fungsi yang sudah diperbaiki)
        $cartTotal = $this->calculateCartTotal();

        if ($cartTotal <= 0) {
            return response()->json(['success' => false, 'message' => 'Keranjang belanja Anda kosong di database.']);
        }

        // Hitung Diskon
        $discountAmount = 0;
        if ($coupon->type == 'percent') {
            $discountAmount = ($cartTotal * $coupon->value) / 100;
        } else {
            $discountAmount = min($coupon->value, $cartTotal);
        }

        session()->put('coupon', [
            'code' => $coupon->code,
            'type' => $coupon->type,
            'value' => $coupon->value,
            'discount' => $discountAmount
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Kupon berhasil dipasang!',
            'discount' => $discountAmount
        ]);
    }

    /**
     * PERBAIKAN: Ambil data dari Database CartItem, bukan Session
     */
    private function calculateCartTotal()
    {
        return CartItem::where('user_id', Auth::id())
            ->get()
            ->sum(function($item) {
                return $item->price * $item->quantity;
            });
    }

    public function removeCoupon()
    {
        session()->forget('coupon');
        return response()->json(['success' => true, 'message' => 'Kupon dilepas.']);
    }


}