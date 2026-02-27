@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
<style>
    body {
        background-color: #f4f7fe;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    /* Theme Consistency */
    :root {
        --purple-theme: #432356;
        --purple-light: rgba(67, 35, 86, 0.1);
    }

    .card-glass {
        border: none;
        border-radius: 20px;
        background: #ffffff;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.02);
        transition: all 0.3s ease;
    }

    .card-glass:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(67, 35, 86, 0.08);
    }

    .icon-shape {
        width: 54px;
        height: 54px;
        background-color: var(--purple-light);
        color: var(--purple-theme);
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 15px;
    }

    /* Consistently Purple Button */
    .btn-purple {
        background-color: var(--purple-theme);
        color: white;
        border-radius: 10px;
        font-weight: 600;
        padding: 8px 20px;
        transition: 0.3s;
    }

    .btn-purple:hover {
        background-color: #2d173a;
        color: white;
        box-shadow: 0 4px 15px rgba(67, 35, 86, 0.3);
    }

    .text-label {
        font-size: 0.85rem;
        color: #8392ab;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .table thead th {
        background-color: #f8f9fa;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 1px;
        font-weight: 700;
        color: #8392ab;
        border-bottom: none;
    }

    .avatar-img {
        width: 36px; 
        height: 36px; 
        border-radius: 10px;
        object-fit: cover;
    }

    .badge-status {
        font-weight: 600;
        padding: 6px 12px;
        border-radius: 8px;
    }
</style>

<div class="container-fluid py-4">
    {{-- Header Section --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1">Overview Performance</h3>
            <p class="text-muted small mb-0">Monitor your business metrics and latest transactions.</p>
        </div>
    </div>

    {{-- ROW 1: TOP STATS --}}
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-sm-6">
            <div class="card card-glass p-3">
                <div class="icon-shape"><i class="bi bi-box-seam"></i></div>
                <p class="text-label mb-1">Total Products</p>
                <h4 class="fw-bold text-dark mb-0">{{ number_format($totalProducts) }}</h4>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="card card-glass p-3">
                <div class="icon-shape"><i class="bi bi-wallet2"></i></div>
                <p class="text-label mb-1">Total Revenue</p>
                <h4 class="fw-bold text-dark mb-0">Rp {{ number_format($totalSales, 0, ',', '.') }}</h4>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="card card-glass p-3">
                <div class="icon-shape"><i class="bi bi-people-fill"></i></div>
                <p class="text-label mb-1">Total Customers</p>
                <h4 class="fw-bold text-dark mb-0">{{ number_format($totalUsers) }}</h4>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="card card-glass p-3">
                <div class="icon-shape"><i class="bi bi-cart-check"></i></div>
                <p class="text-label mb-1">Total Orders</p>
                <h4 class="fw-bold text-dark mb-0">{{ number_format($totalOrders) }}</h4>
            </div>
        </div>
    </div>

    {{-- ROW 2: CHARTS --}}
    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <div class="card card-glass h-100 p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h6 class="fw-bold text-dark mb-0">Revenue Analytics</h6>
                    <select class="form-select form-select-sm border-0 bg-light w-auto fw-bold">
                        <option>Year 2026</option>
                        <option>Year 2025</option>
                    </select>
                </div>
                <div style="height: 320px;">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card card-glass h-100 p-4 text-center">
                <h6 class="fw-bold text-dark text-start mb-4">Customer Retention</h6>
                <div class="position-relative d-flex justify-content-center align-items-center" style="height: 200px;">
                    <canvas id="customerDonutChart"></canvas>
                    <div class="position-absolute">
                        <h3 class="fw-bold text-dark mb-0">{{ $percentage }}%</h3>
                        <p class="text-muted small mb-0">Returning</p>
                    </div>
                </div>
                <div class="mt-4 text-start">
                    <div class="p-3 border rounded-3 mb-2 d-flex justify-content-between">
                        <span class="small text-muted fw-medium">New Customers</span>
                        <span class="small fw-bold text-dark">+{{ $newCustomers }}</span>
                    </div>
                    <div class="p-3 border rounded-3 d-flex justify-content-between">
                        <span class="small text-muted fw-medium">Old Customers</span>
                        <span class="small fw-bold text-dark">{{ $currentCustomers }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ROW 3: LATEST ORDERS --}}
    <div class="card card-glass overflow-hidden">
        <div class="card-header bg-white py-4 px-4 border-0 d-flex justify-content-between align-items-center">
            <h6 class="fw-bold text-dark mb-0">Recent Transactions</h6>
            <a href="#" class="btn btn-sm btn-light fw-bold text-custom px-3" style="color: var(--purple-theme);">View All</a>
        </div>
        <div class="table-responsive">
            <table class="table align-middle table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">ID Order</th>
                        <th>Customer</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Method</th>
                        <th class="text-center pe-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($latestOrders as $order)
                        <tr>
                            <td class="ps-4 fw-bold text-dark">#{{ $order->order_number ?? $order->id }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    @php 
                                        $name = $order->user->name ?? $order->first_name ?? 'Guest';
                                        $initial = strtoupper(substr($name, 0, 1));
                                    @endphp
                                    <div class="avatar-img bg-purple-light d-flex align-items-center justify-content-center text-purple fw-bold me-3" style="background: var(--purple-light); color: var(--purple-theme); min-width:36px;">
                                        {{ $initial }}
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark small">{{ $name }}</div>
                                        <div class="text-muted" style="font-size: 11px;">{{ $order->user->email ?? $order->email ?? '-' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="fw-bold text-dark">Rp{{ number_format($order->total_price, 0, ',', '.') }}</td>
                            <td>
                                @php
                                    $status = strtolower($order->status);
                                    $color = match ($status) {
                                        'pending' => '#f59e0b',
                                        'completed' => '#10b981',
                                        'failed' => '#ef4444',
                                        default => '#6b7280'
                                    };
                                @endphp
                                <span class="badge-status small" style="background-color: {{ $color }}15; color: {{ $color }};">
                                    <i class="bi bi-circle-fill me-1" style="font-size: 8px;"></i> {{ ucfirst($status) }}
                                </span>
                            </td>
                            <td class="text-muted small fw-medium">
                                <i class="bi bi-shield-check text-success me-1"></i> {{ strtoupper($order->payment_method ?? 'Bank Transfer') }}
                            </td>
                            <td class="text-center pe-4">
                                <button class="btn btn-sm btn-light rounded-circle"><i class="bi bi-eye text-custom"></i></button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">No orders recorded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Global Config for Purple Theme
    const purpleTheme = '#432356';

    // Revenue Chart
    const ctxBar = document.getElementById('revenueChart').getContext('2d');
    const barGradient = ctxBar.createLinearGradient(0, 0, 0, 300);
    barGradient.addColorStop(0, purpleTheme);
    barGradient.addColorStop(1, '#8e44ad');

    new Chart(ctxBar, {
        type: 'bar',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            datasets: [{
                label: 'Revenue',
                data: {!! json_encode($monthlySales) !!},
                backgroundColor: barGradient,
                borderRadius: 8,
                barThickness: 20,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { 
                    grid: { color: '#f1f5f9', drawBorder: false },
                    ticks: { color: '#8392ab', font: { size: 11 } }
                },
                x: { grid: { display: false }, ticks: { color: '#8392ab', font: { size: 11 } } }
            }
        }
    });

    // Customer Retention Chart
    const ctxDonut = document.getElementById('customerDonutChart').getContext('2d');
    new Chart(ctxDonut, {
        type: 'doughnut',
        data: {
            datasets: [{
                data: [{{ $currentCustomers }}, {{ $newCustomers }}],
                backgroundColor: [purpleTheme, '#e9ecef'],
                borderWidth: 0,
                cutout: '82%',
                borderRadius: 10
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { tooltip: { enabled: true } }
        }
    });
</script>
@endsection