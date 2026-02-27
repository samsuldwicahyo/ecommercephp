<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product; // Import Model Product
use App\Models\User;    // Import Model User
use App\Models\OrderActivity;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Menampilkan daftar pesanan dengan statistik lengkap.
     */
    public function index()
    {
        // 1. Ambil data pesanan dengan eager loading
        $orders = Order::with('user')->latest()->paginate(10);

        // 2. Definisi variabel statistik untuk Card (Agar tidak undefined)
        $totalProducts = Product::count();
        $totalUsers = User::count();
        $totalOrders = Order::count();
        $totalSales = Order::where('status', 'completed')->sum('total_price');

        // 3. Statistik Status (untuk filter atau label)
        $stats = [
            'pending' => Order::where('status', 'pending')->count(),
            'completed' => Order::where('status', 'completed')->count(),
            'refunded' => Order::where('status', 'refunded')->count(),
            'failed' => Order::where('status', 'failed')->count(),
        ];

        // 4. Kirim SEMUA variabel ke view
        return view('admin.orders.index', compact(
            'orders',
            'stats',
            'totalProducts',
            'totalUsers',
            'totalOrders',
            'totalSales'
        ));
    }

    /**
     * Menampilkan detail pesanan.
     */
    public function show($id)
    {
        // Menambahkan items.product untuk melihat detail barang yang dibeli
        $order = Order::with(['user', 'items.product', 'activity'])->findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }

    /**
     * Update status pesanan.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,completed,cancelled'
        ]);

        $order = Order::findOrFail($id);
        $oldStatus = $order->status;
        $order->update(['status' => $request->status]);

        // Tambahkan pencatatan aktivitas otomatis jika status berubah
        if ($oldStatus !== $request->status) {
            $statusLabels = [
                'pending' => 'Menunggu Pengambilan',
                'completed' => 'Pembelian Selesai',
                'cancelled' => 'Pesanan Dibatalkan',
            ];

            $colors = [
                'pending' => 'warning',
                'completed' => 'success',
                'cancelled' => 'danger',
            ];

            OrderActivity::create([
                'order_id' => $order->id,
                'title' => 'Status Diperbarui',
                'desc' => "Status pesanan diubah menjadi " . ($statusLabels[$request->status] ?? $request->status),
                'color' => $colors[$request->status] ?? 'primary'
            ]);
        }

        return back()->with('success', 'Status pesanan berhasil diperbarui!');
    }

    /**
     * Konfirmasi Pembayaran Selesai.
     */
    public function confirmPayment($id)
    {
        $order = Order::with('user')->findOrFail($id);

        $order->update([
            'payment_status' => 'Paid',
            'status' => 'completed' // Biasanya jika sudah bayar langsung dianggap completed atau processing
        ]);

        // Simpan ke Log Aktivitas (Notifikasi Lonceng)
        OrderActivity::create([
            'order_id' => $order->id,
            'title' => 'Pembayaran Selesai',
            'desc' => "Pembayaran Pesanan #$order->order_number telah diverifikasi.",
            'color' => 'success'
        ]);

        return back()->with('success', 'Pembayaran berhasil dikonfirmasi');
    }

    public function destroy($id)
    {
        $order = Order::findOrFail($id);

        // Opsional: Hapus data terkait jika perlu (misal item pesanan)
        // $order->items()->delete(); 

        $order->delete();

        return back()->with('success', 'Pesanan berhasil dihapus!');
    }
}