@extends('layouts.app')

@section('content')

    {{-- HEADER PAGE --}}
    <section class="bg-light pb-4">
        <div class="container-xl"> 
            <div class="mb-2 pt-5">
                <h1 class="fw-bold display-4 text-center">Akun Saya</h1>
                <p class="text-center small text-secondary">Beranda / Akun Saya / Pesanan Saya</p>
            </div>
        </div>
    </section>

    {{-- MAIN CONTENT --}}
    <section class="container py-5">
        <div class="row g-5">
            
            {{-- KOLOM KIRI (Sidebar) --}}
            <div class="col-lg-4">
                @include('partials.sidebar', ['active_tab' => 'account.orders'])
            </div>

            {{-- KOLOM KANAN (Content) --}}
            <div class="col-lg-8">
                @auth
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="fw-bold mb-0" style="color: #432356;">Pesanan Saya ({{ $orders->total() }})</h4>
                        <div class="d-flex align-items-center small">
                            <label for="sortOrder" class="me-2 text-secondary">Sort by:</label>
                            <form action="{{ route('account.orders') }}" method="GET" id="filterForm">
                                <select id="sortOrder" name="status" class="form-select form-select-sm" onchange="document.getElementById('filterForm').submit()">
                                    <option value="" {{ request('status') == '' ? 'selected' : '' }}>Semua Status</option>
                                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Tertunda</option>
                                    <option value="Paid" {{ request('status') == 'Paid' ? 'selected' : '' }}>Sudah Bayar</option>
                                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Selesai</option>
                                </select>
                            </form>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-4">
                        @forelse($orders as $order)
                            <div class="card shadow-sm border-0 rounded-3 overflow-hidden">
                                {{-- HEADER PESANAN (Kuning) --}}
                                <div class="bg-warning p-3 cursor-pointer" 
                                     data-bs-toggle="collapse" 
                                     data-bs-target="#orderDetail{{ $order->id }}" 
                                     aria-expanded="false"
                                     style="cursor: pointer;">
                                    
                                    <div class="row g-3 align-items-center text-dark">
                                        <div class="col-6 col-md-4">
                                            <div class="small fw-bold text-uppercase" style="font-size: 0.7rem; letter-spacing: 1px;">Nomor Pesanan</div>
                                            <div class="fw-bold">#{{ $order->order_number ?? 'ORD-'.$order->id }}</div>
                                        </div>
                                        <div class="col-6 col-md-4">
                                            <div class="small fw-bold text-uppercase" style="font-size: 0.7rem; letter-spacing: 1px;">Metode Pembayaran</div>
                                            <div class="fw-bold text-capitalize">{{ str_replace('_', ' ', $order->payment_method ?? 'Midtrans') }}</div>
                                        </div>
                                        <div class="col-12 col-md-4 text-md-end">
                                            <span class="small fw-bold d-none d-md-inline me-2">Detail Produk</span>
                                            <i class="bi bi-chevron-down toggle-icon"></i>
                                        </div>
                                    </div>
                                </div>

                                {{-- DETAIL PRODUK (Collapse) --}}
                                <div class="collapse" id="orderDetail{{ $order->id }}">
                                    <div class="card-body bg-white border-bottom p-4">
                                        <h6 class="fw-bold mb-3" style="color: #432356;">Item Pesanan:</h6>
                                        <div class="list-group list-group-flush mb-4">
                                            {{-- Pastikan relasi 'items' sudah di-load di Controller --}}
                                            @foreach($order->items as $item)
                                                @php
                                                    // Ambil gambar pertama jika produk punya banyak gambar (array/json)
                                                    $productImages = is_array($item->product->images) ? $item->product->images : json_decode($item->product->images ?? '[]', true);
                                                    $displayImg = !empty($productImages) ? $productImages[0] : 'default.png';
                                                @endphp
                                                <div class="list-group-item d-flex justify-content-between align-items-center px-0 bg-transparent border-0 mb-3">
                                                    <div class="d-flex align-items-center">
                                                        <img src="{{ asset('storage/' . $displayImg) }}" 
                                                             class="rounded border me-3" 
                                                             style="width: 60px; height: 60px; object-fit: cover;"
                                                             onerror="this.src='{{ asset('images/default-product.png') }}'">
                                                        <div>
                                                            <h6 class="mb-0 fw-bold">{{ $item->product->name ?? 'Produk Tidak Tersedia' }}</h6>
                                                            <small class="text-secondary">{{ $item->quantity }} x Rp{{ number_format($item->price, 0, ',', '.') }}</small>
                                                        </div>
                                                    </div>
                                                    <span class="fw-bold">Rp{{ number_format($item->price * $item->quantity, 0, ',', '.') }}</span>
                                                </div>
                                            @endforeach
                                        </div>

                                        {{-- AREA TOTAL PEMBAYARAN --}}
                                        {{-- 1. AREA PERHITUNGAN & LOGIKA (Taruh di atas area total) --}}
@php
    // Gunakan nama kolom sesuai migrasi Anda: total_price
    $total = $order->total_price ?? 0;
    
    $method = strtolower($order->payment_method ?? '');
    // Di migrasi Anda ada payment_status, kita gunakan itu untuk akurasi lunas/tidaknya
    $payStatus = strtolower($order->payment_status ?? 'unpaid');
    $orderStatus = strtolower($order->status ?? 'pending');

    // Cek apakah sudah lunas
    // Berdasarkan migrasi: 'paid' berarti lunas
    $isSettled = ($payStatus === 'paid' || $orderStatus === 'completed');

    // Cek apakah Bayar di Toko (Pickup)
    $isPickup = in_array($method, ['pickup', 'bayar di toko', 'cod', 'offline']);

    // Penentuan Gaya Visual
    if ($isSettled) {
        $boxClass = 'bg-success bg-opacity-10 border-success';
        $priceColor = '#198754';
        $infoText = 'Pembayaran Lunas';
        $icon = 'bi-check-circle-fill';
        $label = 'Total Pembayaran Lunas:';
    } elseif ($isPickup) {
        $boxClass = 'bg-warning bg-opacity-10 border-warning';
        $priceColor = '#856404';
        $infoText = 'Tagihan: Bayar saat ambil barang di toko';
        $icon = 'bi-exclamation-triangle-fill';
        $label = 'Total yang Harus Dibayar:';
    } else {
        $boxClass = 'bg-light border-secondary';
        $priceColor = '#432356';
        $infoText = 'Menunggu Pembayaran';
        $icon = 'bi-clock-history';
        $label = 'Total Tagihan:';
    }
@endphp

{{-- 2. TAMPILAN TOTAL ALA CHECKOUT --}}
<div class="d-flex justify-content-between fw-bold fs-5 mb-4 border-top pt-3">
    <span>Total</span>
    <span style="color: #432356;">Rp{{ number_format($total, 0, ',', '.') }}</span>
</div>

{{-- 3. KOTAK INFORMASI METODE PEMBAYARAN --}}
<div class="p-3 rounded-3 border-start border-4 {{ $boxClass }} shadow-sm">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <span class="text-secondary small d-block text-uppercase fw-bold" style="font-size: 0.7rem; letter-spacing: 0.5px;">
                {{ $label }}
            </span>
            
            <h4 class="fw-bold mb-0" style="color: {{ $priceColor }};">
                Rp{{ number_format($total, 0, ',', '.') }}
            </h4>
            
            <div class="mt-1">
                <small class="fw-bold" style="color: {{ $priceColor }};">
                    <i class="bi {{ $icon }} me-1"></i> {{ $infoText }}
                </small>
            </div>
        </div>
        
        <div class="d-flex gap-2">
            <a href="{{ route('account.orders.invoice', $order->id) }}" target="_blank" class="btn btn-dark fw-bold btn-sm px-3 shadow-sm">
                <i class="bi bi-printer me-1"></i> Invoice
            </a>
        </div>
    </div>
</div>
                                        
                                        <div class="mt-3 text-muted small italic">
                                            <i class="bi bi-shop me-1"></i> Pesanan ini tersedia untuk <strong>Ambil di Toko Langsung</strong>.
                                        </div>
                                    </div>
                                </div>

                                {{-- FOOTER STATUS --}}
                                <div class="card-footer bg-white p-3 border-0">
                                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                                        <div class="d-flex align-items-center">
                                            @php
                                                $statusClass = 'bg-secondary text-white';
                                                if($order->status == 'pending') $statusClass = 'bg-warning text-dark';
                                                elseif($order->status == 'Paid' || $order->status == 'accepted') $statusClass = 'bg-info text-white';
                                                elseif($order->status == 'completed') $statusClass = 'bg-success text-white';
                                            @endphp
                                            <span class="badge {{ $statusClass }} px-3 py-2 fw-bold rounded-pill text-capitalize me-3">
                                                {{ $order->status }}
                                            </span>

                                            <small class="text-secondary fw-medium">
                                                @if($order->status == 'completed')
                                                    Selesai pada {{ $order->updated_at->format('d/m/Y') }}
                                                @elseif($order->status == 'Paid' || $order->status == 'accepted')
                                                    Siap Diambil di Toko
                                                @else
                                                    Sedang Diverifikasi Toko
                                                @endif
                                            </small>
                                        </div>

                                        <div class="small text-muted">
                                            Dipesan: {{ $order->created_at->format('d M Y') }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-5 bg-white rounded shadow-sm border">
                                <i class="bi bi-cart-x display-1 text-light"></i>
                                <h5 class="mt-3">Belum Ada Pesanan</h5>
                                <a href="{{ route('shop.index') }}" class="btn btn-dark rounded-pill px-4 mt-2">Mulai Belanja</a>
                            </div>
                        @endforelse

                        {{-- Pagination --}}
                        <div class="mt-4 d-flex justify-content-center">
                            {{ $orders->appends(request()->query())->links() }}
                        </div>
                    </div>
                @endauth

                @guest
                    {{-- Guest UI tetap sama --}}
                @endguest
            </div>
        </div>
    </section>

    <style>
        .toggle-icon { transition: transform 0.3s ease; }
        [aria-expanded="true"] .toggle-icon { transform: rotate(180deg); }
        .cursor-pointer:hover { background-color: #ffca2c !important; }
        .bg-opacity-10 { background-color: rgba(25, 135, 84, 0.1) !important; }
        .italic { font-style: italic; }
    </style>

@endsection