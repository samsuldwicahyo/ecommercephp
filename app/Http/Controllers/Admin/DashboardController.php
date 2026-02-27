<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Statistik Utama (Top Stats)
        $totalUsers = User::count();
        $totalProducts = Product::count();
        $totalOrders = Order::count();
        $totalSales = Order::where('status', 'completed')->sum('total_price');
        
        // 2. Data Pesanan Terbaru (Table)
        $latestOrders = Order::with('user')->latest()->take(6)->get();

        // 3. Grafik Penjualan Bulanan (Revenue Bar Chart)
        $salesData = Order::where('status', 'completed')
            ->whereYear('created_at', date('Y')) // Gunakan 'Y' besar untuk format tahun 2024
            ->selectRaw('MONTH(created_at) as month, SUM(total_price) as total')
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month')
            ->toArray();

        $monthlySales = [];
        for ($i = 1; $i <= 12; $i++) {
            $monthlySales[] = (int) ($salesData[$i] ?? 0);
        }

        // 4. Logika Pelanggan Lama vs Baru (Customer Donut Chart)
        // Ambil ID user yang sudah belanja sebelum bulan ini
        $oldUserIds = Order::where('status', 'completed')
            ->where('created_at', '<', now()->startOfMonth())
            ->distinct()
            ->pluck('user_id');

        // Pelanggan Lama (Repeat Order) di bulan ini
        $currentCustomers = Order::where('status', 'completed')
            ->whereIn('user_id', $oldUserIds)
            ->whereMonth('created_at', now()->month)
            ->distinct('user_id')
            ->count();

        // Pelanggan Baru di bulan ini
        $newCustomers = Order::where('status', 'completed')
            ->whereNotIn('user_id', $oldUserIds)
            ->whereMonth('created_at', now()->month)
            ->distinct('user_id')
            ->count();

        // Persentase Retensi
        $totalMonthlyUsers = $currentCustomers + $newCustomers;
        $percentage = $totalMonthlyUsers > 0 
            ? round(($currentCustomers / $totalMonthlyUsers) * 100, 1) 
            : 0;

        // 5. Kirim data ke view
        return view('admin.dashboard', compact(
            'totalUsers', 
            'totalProducts', 
            'totalOrders', 
            'totalSales',
            'latestOrders', 
            'monthlySales',
            'currentCustomers',
            'newCustomers',
            'percentage'
        ));
    }
}