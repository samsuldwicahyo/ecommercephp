@extends('layouts.admin')

@section('title', 'User Management')

@section('content')
    <div class="container py-4">
        <div class="row">
            {{-- Sidebar User Profile --}}
            <div class="col-lg-4 mb-4">
                <div class="card border-0 shadow-sm rounded-4 p-4">
                    <div class="text-center">
                        <img src="{{ $user->avatar ?? 'https://placehold.co/120x120/432356/ffffff?text=' . substr($user->name, 0, 1) }}"
                            alt="Avatar" class="rounded-circle mb-3 shadow-sm"
                            style="width: 120px; height: 120px; object-fit: cover; border: 3px solid #f8f9fa;">

                        <h5 class="fw-bold mb-0">{{ $user->name }}</h5>
                        <p class="text-muted small">Customer ID #{{ $user->id }}</p>
                    </div>

                    <div class="d-flex justify-content-around text-center mt-4 bg-light p-3 rounded-4">
                        <div>
                            <div class="fw-bold text-dark">{{ $user->orders_count ?? 0 }}</div>
                            <small class="text-muted">Orders</small>
                        </div>
                        <div class="border-start mx-2"></div>
                        <div>
                            <div class="fw-bold text-dark">Rp {{ number_format($user->total_spent ?? 0, 0, ',', '.') }}
                            </div>
                            <small class="text-muted">Spent</small>
                        </div>
                    </div>

                    <hr class="my-4 opacity-25">

                    {{-- User Details List --}}
                    <div class="small">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Username:</span>
                            <span class="fw-semibold">{{ $user->username ?? '-' }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Email:</span>
                            <span class="fw-semibold">{{ $user->email }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Status:</span>
                            @if($user->status == 'active')
                                <span class="badge bg-success-subtle text-success px-3">Active</span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary px-3">Inactive</span>
                            @endif
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Contact:</span>
                            <span class="fw-semibold">{{ $user->contact ?? '-' }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Country:</span>
                            <span class="fw-semibold">{{ $user->country ?? '-' }}</span>
                        </div>
                    </div>

                    <button type="button" class="btn w-100 mt-4 fw-bold shadow-sm rounded-3"
                        style="background-color: #432356; color: white;" data-bs-toggle="modal"
                        data-bs-target="#editUserModal">
                        <i class="bi bi-pencil-square me-2"></i> Edit Details
                    </button>
                </div>
            </div>

            {{-- Main Content - Tabs --}}
            <div class="col-lg-8">
                {{-- Custom Styled Tabs Navigation --}}
                <ul class="nav nav-pills mb-3 bg-white p-2 rounded-4 shadow-sm" id="userTab" role="tablist">
                    <li class="nav-item flex-fill" role="presentation">
                        <button class="nav-link active w-100 fw-bold py-2 rounded-3" id="order-tab" data-bs-toggle="tab"
                            data-bs-target="#order-content" type="button" role="tab">
                            <i class="bi bi-bag-check me-2"></i>Daftar Order
                        </button>
                    </li>
                    <li class="nav-item flex-fill" role="presentation">
                        <button class="nav-link w-100 fw-bold py-2 rounded-3" id="cart-tab" data-bs-toggle="tab"
                            data-bs-target="#cart-content" type="button" role="tab">
                            <i class="bi bi-cart3 me-2"></i>Keranjang
                        </button>
                    </li>
                </ul>

                <div class="tab-content border-0" id="userTabContent">
                    {{-- Order Tab Content --}}
                    <div class="tab-pane fade show active" id="order-content" role="tabpanel" aria-labelledby="order-tab">
                        <div class="card border-0 shadow-sm rounded-4 p-4">
                            <h6 class="fw-bold mb-3 text-dark">Riwayat Pembelian</h6>
                            @if($user->orders && $user->orders->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle">
                                        <thead class="table-light">
                                            <tr class="small text-muted text-uppercase">
                                                <th>ID Order</th>
                                                <th>Tanggal</th>
                                                <th>Total</th>
                                                <th>Status</th>
                                                <th class="text-end">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($user->orders as $order)
                                                <tr>
                                                    <td class="fw-bold text-primary">#{{ $order->order_number }}</td>
                                                    <td>{{ $order->created_at->format('d M Y') }}</td>
                                                    <td class="fw-semibold text-dark">
                                                        Rp {{ number_format((float) ($order->total_price ?? 0), 0, ',', '.') }}
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="badge {{ $order->status == 'completed' ? 'bg-success' : 'bg-warning' }} rounded-pill px-3">
                                                            {{ strtoupper($order->status) }}
                                                        </span>
                                                    </td>
                                                    <td class="text-end">
                                                        <a href="{{ route('admin.orders.show', $order->id) }}"
                                                            class="btn btn-sm px-3 rounded-pill fw-bold"
                                                            style="background-color: #432356; color: white;">Detail</a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-5">
                                    <i class="bi bi-box2 text-muted opacity-25" style="font-size: 4rem;"></i>
                                    <p class="mt-3 text-muted fw-medium">Belum ada riwayat pembelian untuk user ini.</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Cart Tab Content --}}
                    <div class="tab-pane fade" id="cart-content" role="tabpanel" aria-labelledby="cart-tab">
                        <div class="card border-0 shadow-sm rounded-4 p-4">
                            <h6 class="fw-bold mb-3 text-dark">Isi Keranjang Saat Ini</h6>
                            @if($user->cartItems && $user->cartItems->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle">
                                        <thead class="table-light">
                                            <tr class="small text-muted text-uppercase">
                                                <th>Produk</th>
                                                <th>Varian</th>
                                                <th class="text-center">Qty</th>
                                                <th class="text-end">Subtotal</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($user->cartItems as $item)
                                                <tr>
                                                    <td>
                                                        <span
                                                            class="fw-bold text-dark">{{ $item->product->name ?? 'Produk Tidak Ditemukan' }}</span>
                                                    </td>
                                                    <td><span
                                                            class="badge bg-light text-dark border">{{ $item->size ?? '-' }}</span>
                                                    </td>
                                                    <td class="text-center fw-bold">{{ $item->quantity }}</td>
                                                    <td class="text-end fw-bold text-success">
                                                        Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-5">
                                    <i class="bi bi-cart-x text-muted opacity-25" style="font-size: 4rem;"></i>
                                    <p class="mt-3 text-muted fw-medium">Keranjang user ini sedang kosong.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- CSS Tambahan agar Nav Pills Berwarna Ungu --}}
    <style>
        .nav-pills .nav-link {
            color: #6c757d;
        }

        .nav-pills .nav-link.active {
            background-color: #432356 !important;
            color: white !important;
        }

        .nav-link:hover:not(.active) {
            color: #432356;
        }
    </style>

    @include('admin.users.edit', ['user' => $user])
@endsection