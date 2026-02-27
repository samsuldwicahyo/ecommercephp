@extends('layouts.admin')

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

    {{-- 1. Order Status Statistics Cards (Sesuai Gambar) --}}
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

    {{-- 2. Main Data Table Card --}}
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-body p-0">

            {{-- Toolbar: Search, Dropdown, Export --}}
            <div class="p-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">

                {{-- Search Bar --}}
                <form action="{{ route('admin.orders.index') }}" method="GET" class="flex-grow-1" style="max-width: 400px;">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0 ps-3">
                            <i class="bi bi-search text-muted"></i>
                        </span>
                        <input type="text" name="search" class="form-control bg-light border-0 py-2"
                            placeholder="Cari nomor order atau nama..." value="{{ request('search') }}">
                    </div>
                </form>

                {{-- Action Buttons --}}
                <div class="d-flex align-items-center gap-2">
                    <select class="form-select border-light-subtle" style="width: 80px; font-size: 0.875rem;">
                        <option value="10">10</option>
                        <option value="20">20</option>
                        <option value="50">50</option>
                    </select>

                    <a href="#" class="btn btn-outline-custom fw-semibold d-flex align-items-center">
                        <i class="bi bi-box-arrow-up me-2"></i> Export
                    </a>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table align-middle table-hover mb-0">
                    <thead style="background-color: #f8f9fa;">
                        <tr class="small text-uppercase text-secondary fw-bold border-bottom">
                            <th class="ps-4 py-3" style="width: 40px;">
                                <div class="form-check custom-check">
                                    <input class="form-check-input" type="checkbox">
                                </div>
                            </th>
                            <th class="py-3">Order</th>
                            <th class="py-3">Date</th>
                            <th class="py-3">Customers</th>
                            <th class="py-3">Payment</th>
                            <th class="py-3">Status</th>
                            <th class="py-3">Method</th>
                            <th class="py-3 text-center pe-4">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($orders as $order)
                            <tr class="border-bottom">
                                <td class="ps-4">
                                    <div class="form-check custom-check">
                                        <input class="form-check-input" type="checkbox">
                                    </div>
                                </td>

                                {{-- Order Number --}}
                                <td>
                                    <span class="fw-bold text-custom">#{{ $order->order_number }}</span>
                                </td>

                                {{-- Date --}}
                                <td class="text-muted small">
                                    {{ $order->created_at->format('d M Y') }}
                                </td>

                                {{-- Customers --}}
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-circle me-2 shadow-sm">
                                            {{ substr($order->first_name, 0, 1) }}
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark small">{{ $order->first_name }}
                                                {{ $order->last_name }}</div>
                                            <div class="text-muted" style="font-size: 0.75rem;">{{ $order->email }}</div>
                                        </div>
                                    </div>
                                </td>

                                {{-- Payment --}}
                                <td>
                                    <span class="fw-bold text-dark">Rp
                                        {{ number_format($order->total_price, 0, ',', '.') }}</span>
                                </td>

                                {{-- Status --}}
                                <td>
                                    @php
                                        $status = strtolower($order->status);
                                        $color = match ($status) {
                                            'pending' => '#ffc107',
                                            'completed' => '#198754',
                                            'failed' => '#dc3545',
                                            'cancelled' => '#6c757d',
                                            default => '#432356'
                                        };
                                    @endphp
                                    <span class="badge rounded-pill fw-medium text-capitalize px-3 py-2"
                                        style="background-color: {{ $color }}15; color: {{ $color }}; border: 1px solid {{ $color }}30;">
                                        {{ $status }}
                                    </span>
                                </td>

                                {{-- Method --}}
                                <td class="small fw-medium text-secondary">
                                    @if($order->payment_method == 'cod')
                                        <i class="bi bi-truck me-1"></i> COD
                                    @elseif($order->payment_method == 'paypal')
                                        <i class="bi bi-paypal me-1"></i> PayPal
                                    @else
                                        <i class="bi bi-credit-card me-1"></i> {{ strtoupper($order->payment_method) }}
                                    @endif
                                </td>

                                {{-- Actions --}}
                                <td class="text-center pe-4">
                                    <div class="dropdown">
                                        <button class="btn btn-sm border-0 bg-light p-2 rounded-3" type="button"
                                            data-bs-toggle="dropdown">
                                            <i class="bi bi-three-dots-vertical text-custom"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 p-2">
                                            <li>
                                                <a class="dropdown-item rounded-2 py-2 mb-1"
                                                    href="{{ route('admin.orders.show', $order->id) }}">
                                                    <i class="bi bi-eye-fill me-2 text-custom"></i> View Details
                                                </a>
                                            </li>
                                            <li>
                                                <hr class="dropdown-divider">
                                            </li>
                                            <li>
                                                <form action="{{ route('admin.orders.destroy', $order->id) }}" method="POST"
                                                    onsubmit="return confirm('Delete order?')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="dropdown-item rounded-2 py-2 text-danger">
                                                        <i class="bi bi-trash-fill me-2"></i> Delete Order
                                                    </button>
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <div class="py-4">
                                        <i class="bi bi-inbox fs-1 text-muted opacity-25"></i>
                                        <p class="text-muted mt-2">Tidak ada pesanan ditemukan.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center p-4">
                <div class="small text-muted mb-3 mb-md-0 fw-medium">
                    Showing {{ $orders->firstItem() }} - {{ $orders->lastItem() }} of {{ $orders->total() }} entries
                </div>
                <div class="custom-pagination">
                    {{ $orders->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Global Custom Theme */
        :root {
            --purple-custom: #432356;
        }

        .text-custom {
            color: var(--purple-custom) !important;
        }

        /* Buttons */
        .btn-outline-custom {
            color: var(--purple-custom);
            border-color: var(--purple-custom);
            border-radius: 8px;
            font-size: 0.875rem;
        }

        .btn-outline-custom:hover {
            background-color: var(--purple-custom);
            color: white;
        }

        /* Avatar */
        .avatar-circle {
            width: 35px;
            height: 35px;
            background-color: var(--purple-custom);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 0.8rem;
        }

        /* Form Check */
        .custom-check .form-check-input:checked {
            background-color: var(--purple-custom);
            border-color: var(--purple-custom);
        }

        /* Pagination Override */
        .custom-pagination .page-link {
            color: var(--purple-custom);
            border: none;
            margin: 0 3px;
            border-radius: 6px !important;
        }

        .custom-pagination .page-item.active .page-link {
            background-color: var(--purple-custom) !important;
            color: white !important;
        }

        /* Table Hover */
        .table-hover tbody tr:hover {
            background-color: rgba(67, 35, 86, 0.02);
            transition: 0.2s;
        }

        .dropdown-item:active {
            background-color: var(--purple-custom);
        }
    </style>

@endsection