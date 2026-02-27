@extends('layouts.app')

@section('content')
    <style>
        @media print {

            .btn,
            header,
            footer,
            .bg-light {
                display: none !important;
            }

            .card {
                border: none !important;
                shadow: none !important;
            }
        }
    </style>

    {{-- HEADER PAGE --}}
    <section class="bg-light pb-4">
        <div class="container-xl">
            <div class="mb-2 pt-5">
                <h1 class="fw-bold display-4 text-center">Pesanan Selesai</h1>
                <p class="text-center small text-secondary">Beranda / Pesanan Selesai</p>
            </div>
        </div>
    </section>

    {{-- MAIN CONTENT --}}
    <section class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                {{-- KOTAK KONFIRMASI SUKSES --}}
                <div class="text-center mb-5">
                    <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
                    <h4 class="fw-bold mt-3">Pesanan Anda telah selesai!</h4>
                    <p class="text-secondary">Terima kasih. Pesanan Anda telah diterima.</p>
                </div>

                {{-- KOTAK DETAIL TRANSAKSI --}}
                <div class="card border-0 shadow-sm mb-4 p-4" style="background-color: #FFF9E9; border: 1px solid #FFD700;">
    <div class="row text-center align-items-center">
        <div class="col-md-3 border-end">
            <p class="mb-0 small text-secondary">ID Pesanan</p>
            <p class="fw-bold mb-0" style="color: #432356;">#{{ $order->order_number }}</p>
        </div>
        <div class="col-md-3 border-end">
            <p class="mb-0 small text-secondary">Metode Pembayaran</p>
            <p class="fw-bold mb-0 text-uppercase">
                {{ $order->payment_method == 'pickup' ? 'Bayar di Toko' : 'Transfer (Midtrans)' }}
            </p>
        </div>
        <div class="col-md-3 border-end">
            <p class="mb-0 small text-secondary">Tanggal Pemesanan</p>
            <p class="fw-bold mb-0">{{ $order->created_at->format('d M Y') }}</p>
        </div>
        <div class="col-md-3">
            <p class="mb-0 small text-secondary">Status</p>
            <span class="badge {{ $order->status == 'pending' ? 'bg-warning' : 'bg-success' }} text-uppercase">
                {{ $order->status }}
            </span>
        </div>
    </div>
</div>

<div class="alert alert-info border-0 shadow-sm mb-5 p-4 rounded-4">
    <div class="d-flex align-items-start">
        <i class="bi bi-shop fs-3 me-3"></i>
        <div>
            <h6 class="fw-bold">Instruksi Pengambilan Sendiri:</h6>
            <p class="small mb-2 text-dark">Silakan ambil pesanan Anda di gerai kami dengan rincian berikut:</p>
            <ul class="small mb-0">
                <li><strong>Lokasi:</strong> Jl. Alamat Toko Parfum Anda No. 123, Kota.</li>
                <li><strong>Waktu:</strong> Setiap hari (09.00 - 21.00 WIB).</li>
                <li><strong>Syarat:</strong> Tunjukkan <b>Order ID #{{ $order->order_number }}</b> kepada kasir kami.</li>
                @if($order->payment_method == 'pickup')
                    <li class="text-danger fw-bold">Siapkan pembayaran tunai/QRIS sesuai total belanja di kasir.</li>
                @endif
            </ul>
        </div>
    </div>
</div>

                {{-- DETAIL PESANAN DAN RINGKASAN HARGA --}}
                <div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        {{-- Header Bagian --}}
        <div class="d-flex align-items-center justify-content-between mb-4 pb-2 border-bottom">
            <h5 class="fw-bold mb-0">Rincian Pesanan</h5>
        </div>

        <div class="row g-4">
            {{-- KOLOM KIRI: DAFTAR PRODUK --}}
            <div class="col-lg-7">
                <p class="text-uppercase small fw-black text-secondary mb-3 letter-spacing-1" style="font-size: 0.75rem;">
                Barang yang Dibeli
                </p>

                <div class="product-list">
                    @foreach ($order->items as $item)
                        @php
                            // Default image logic
                            $imagePath = 'img/default-product.png';
                            if ($item->product && $item->product->images) {
                                // Pastikan images adalah array, ambil index pertama
                                $images = is_array($item->product->images) ? $item->product->images : json_decode($item->product->images);
                                if($images && isset($images[0])) {
                                    $imagePath = 'storage/' . $images[0];
                                }
                            }
                        @endphp

                        <div class="d-flex align-items-center mb-3 p-2 rounded-3 hover-bg-light transition-all border-bottom pb-3">
                            {{-- Container Gambar dengan Aspek Rasio 1:1 --}}
                            <div class="flex-shrink-0 border rounded-3 overflow-hidden bg-white" style="width: 70px; height: 70px;">
                                <img src="{{ asset($imagePath) }}" 
                                     alt="{{ $item->product_name }}"
                                     class="w-100 h-100 p-1" 
                                     style="object-fit: contain;">
                            </div>

                            {{-- Informasi Produk --}}
                            <div class="flex-grow-1 ms-3">
                                <h6 class="mb-1 fw-bold text-dark small">{{ $item->product_name }}</h6>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-secondary small">Jumlah: <b class="text-dark">{{ $item->quantity }}</b></span>
                                    <span class="fw-bold text-dark">Rp{{ number_format($item->price, 0, ',', '.') }}</span>
                                </div>
                                @if($item->size)
                                    <span class="badge bg-light text-secondary fw-normal mt-1 border" style="font-size: 0.7rem;">Size: {{ $item->size }}</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- KOLOM KANAN: RINGKASAN PEMBAYARAN --}}
            <div class="col-lg-5">
                <div class="p-3 rounded-4 bg-light shadow-none">
                    <p class="text-uppercase small fw-black text-secondary mb-3 letter-spacing-1" style="font-size: 0.75rem;">
                        Ringkasan Pembayaran
                    </p>

                    <div class="summary-details">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-secondary small">Subtotal</span>
                            <span class="fw-semibold small text-dark">Rp{{ number_format($order->total_price, 0, ',', '.') }}</span>
                        </div>
                        
                        <hr class="my-3 opacity-10">

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <span class="fw-bold text-dark">Jumlah Total</span>
                            <h4 class="fw-bold mb-0" style="color: #432356;">
                                Rp{{ number_format($order->total_price, 0, ',', '.') }}
                            </h4>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="d-grid gap-2">
                            <a href="{{ route('account.orders.invoice', $order->id) }}" target="_blank"
                               class="btn btn-dark btn-sm py-2 rounded-3 shadow-sm transition-all hover-lift">
                                <i class="bi bi-file-earmark-pdf me-2"></i>Unduh Faktur
                            </a>
                            <p class="text-center mt-2 mb-0">
                                <small class="text-secondary" style="font-size: 0.7rem;">
                                Metode Pembayaran: <span class="text-dark fw-bold uppercase">{{ strtoupper($order->payment_method) }}</span>
                                </small>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
            </div>
        </div>
    </section>
@endsection