<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        // 1. Ambil query dasar (hanya milik user yang login)
        $query = Order::where('user_id', Auth::id());

        // 2. Logika filter status (jika ada input dari dropdown)
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // 3. Ambil data dengan relasi produk (eager loading) agar efisien
        $orders = $query->with('items.product')->latest()->paginate(5);

        // 4. Kirim variabel $orders ke view
        return view('partials.account.my-account-orders', compact('orders'));
    }

    public function invoice($id)
    {
        $order = Order::with(['items.product', 'user'])->where('user_id', auth()->id())->findOrFail($id);

        // Memuat view ke dalam PDF
        $pdf = Pdf::loadView('partials.account.invoice', compact('order'));

        // Langsung download file PDF-nya
        return $pdf->download('Invoice-' . $order->order_number . '.pdf');
    }
}