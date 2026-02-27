@extends('layouts.app')

@section('content')

    {{-- HEADER PAGE --}}
    <section class="bg-light pb-4">
        <div class="container-xl">
            <div class="mb-2">
                <h1 class="fw-bold display-5 display-md-4 text-center">Keranjang Belanja</h1>
                <p class="text-center small text-secondary">Beranda / Keranjang Belanja</p>
            </div>
        </div>
    </section>

    {{-- MAIN CONTENT --}}
    <section class="container py-3 py-md-5">
        <div class="row g-4">

            {{-- KOLOM KIRI: TABEL PRODUK --}}
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm p-2 p-md-3">

                    {{-- HEADER TABEL (Hanya muncul di Desktop) --}}
                    <div class="row text-center fw-bold small text-secondary py-2 d-none d-md-flex mx-0"
                        style="background-color: #f7f7f7; border-radius: 8px;">
                        <div class="col-1"></div>
                        <div class="col-4 text-start ps-4">Produk</div>
                        <div class="col-2">Harga</div>
                        <div class="col-2">Kuantitas</div>
                        <div class="col-3">Subtotal</div>
                    </div>

                    {{-- LOOP PRODUK --}}
                    @php $totalPrice = 0; @endphp
                    @forelse ($cart as $itemKey => $item)
                        <div class="row align-items-center py-3 border-bottom mx-0">

                            {{-- Kolom Hapus (Posisi pojok kanan atas di Mobile) --}}
                            <div class="col-2 col-md-1 order-2 order-md-1 text-end text-md-center">
                                <form action="{{ route('cart.remove', $itemKey) }}" method="POST" class="delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-link text-danger p-0 border-0 btn-delete">
                                        <i class="bi bi-trash3 fs-5"></i>
                                    </button>
                                </form>
                            </div>

                            {{-- Kolom Produk --}}
                            <div class="col-10 col-md-4 order-1 order-md-2 d-flex align-items-center mb-3 mb-md-0">
                                <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['name'] }}"
                                    style="width: 60px; height: 60px; object-fit: contain;" class="me-3 border rounded-2 p-1">
                                <div>
                                    <p class="mb-0 fw-bold small text-truncate" style="max-width: 150px;">{{ $item['name'] }}
                                    </p>
                                    <p class="mb-0 small text-secondary">Ukuran: {{ $item['size'] }}</p>
                                    {{-- Harga muncul di sini hanya saat Mobile --}}
                                    <p class="mb-0 fw-bold d-md-none small mt-1">
                                        Rp{{ number_format($item['price'], 0, ',', '.') }}</p>
                                </div>
                            </div>

                            {{-- Kolom Harga (Hanya Desktop) --}}
                            <div class="col-md-2 d-none d-md-block text-center fw-bold small order-md-3">
                                Rp{{ number_format($item['price'], 0, ',', '.') }}
                            </div>

                            {{-- Kolom Kuantitas --}}
                            <div class="col-6 col-md-2 order-3 order-md-4 mt-2 mt-md-0">
                                <div class="input-group input-group-sm" style="width: 100px;">
                                    <button class="btn btn-sm border btn-light quantity-btn-cart" type="button"
                                        data-action="minus" data-id="{{ $itemKey }}">
                                        <i class="bi bi-dash"></i>
                                    </button>

                                    <input type="text" id="qty-{{ $itemKey }}"
                                        class="form-control form-control-sm text-center border bg-white"
                                        value="{{ $item['quantity'] }}" readonly>

                                    <button class="btn btn-sm border btn-light quantity-btn-cart" type="button"
                                        data-action="plus" data-id="{{ $itemKey }}">
                                        <i class="bi bi-plus"></i>
                                    </button>
                                </div>
                            </div>

                            {{-- Kolom Subtotal --}}
                            @php $subtotal = $item['price'] * $item['quantity']; @endphp
                            <div class="col-6 col-md-3 order-4 order-md-5 text-end text-md-center fw-bold small mt-2 mt-md-0"
                                style="color: #432356;">
                                <span class="d-md-none text-secondary fw-normal">Subtotal: </span>
                                {{-- Tambahkan span dengan ID unik di sini --}}
                                <span id="subtotal-{{ $itemKey }}">
                                    Rp{{ number_format($subtotal, 0, ',', '.') }}
                                </span>
                            </div>

                            @php $totalPrice += $subtotal; @endphp
                        </div>
                    @empty
                        <div class="alert alert-info text-center mt-3 mx-2">Keranjang belanja Anda kosong.</div>
                    @endforelse

                    {{-- AREA KUPON & CLEAR CART --}}
                    <div class="row mt-4 px-2 gy-3">
                        <div class="col-md-7">
                            <div class="d-flex gap-2">
                                <input type="text" id="coupon_code" class="form-control form-control-sm"
                                    placeholder="Masukkan Kode Kupon (Contoh: HEMAT20)"
                                    value="{{ session('coupon.code') }}">
                                <button id="apply_coupon_btn" class="btn btn-sm text-white fw-bold px-3"
                                    style="background-color: #432356;">
                                    Menerapkan
                                </button>
                            </div>
                            <div id="coupon_message" class="small mt-1"></div> {{-- Tempat muncul pesan sukses/error --}}

                            @if(session()->has('coupon'))
                                <button onclick="removeCoupon()"
                                    class="btn btn-link btn-sm text-danger p-0 mt-1 text-decoration-none">
                                    <i class="bi bi-x-circle"></i> Hapus Kupon
                                </button>
                            @endif
                        </div>
                        <div class="col-md-5 text-md-end">
                            <form action="{{ route('cart.clear') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-secondary w-100 w-md-auto">Hapus
                                    Keranjang Belanja</button>
                            </form>
                        </div>
                    </div>

                </div>
            </div>

            {{-- KOLOM KANAN: RINGKASAN PESANAN --}}
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm p-4 sticky-top" style="top: 20px;">
                    <h5 class="fw-bold mb-4">Ringkasan Pesanan</h5>

                    <div class="d-flex justify-content-between mb-2 small">
                        <span>Item</span>
                        <span class="fw-bold" id="total-qty">{{ $totalQuantity }}</span>
                    </div>

                    <div class="d-flex justify-content-between mb-2 small">
                        <span>Sub Total</span>
                        <span class="fw-bold" id="total-price">Rp{{ number_format($totalPrice, 0, ',', '.') }}</span>
                    </div>

                    <div class="d-flex justify-content-between mb-3 small border-bottom pb-3">
                        <span>Kupon Diskon <span id="display_coupon_code" class="badge bg-light text-dark">
                                {{ session('coupon.code') ? '(' . session('coupon.code') . ')' : '' }}
                            </span></span>
                        <span class="text-danger fw-bold" id="discount_amount">
                            -Rp{{ number_format(session('coupon.discount', 0), 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="d-flex justify-content-between fw-bold fs-5 mb-4">
                        <span>Total</span>
                        <span id="total-price-grand">
    Rp{{ number_format($totalPrice - session('coupon.discount', 0), 0, ',', '.') }}
</span>
                    </div>

                    <a href="{{ route('checkout.index') }}"
                        class="btn text-white fw-bold py-3 rounded-4 text-decoration-none d-block text-center"
                        style="background-color: #432356;">
                        Lanjutkan ke Pembayaran
                    </a>
                </div>
            </div>
        </div>
        <section class="container py-1 border-top">
            @include('partials.service_features')
        </section>
    </section>

    {{-- Script tetap sama --}}
    <script>

        document.querySelectorAll('.btn-delete').forEach(button => {
            button.addEventListener('click', function (e) {
                const form = this.closest('.delete-form');

                Swal.fire({
                    title: 'Hapus Item?',
                    text: "Parfum ini akan dihapus dari keranjang Anda.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#432356', // Warna ungu brand Anda
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal',
                    borderRadius: '15px'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });

        document.querySelectorAll('.quantity-btn-cart').forEach(button => {
            button.addEventListener('click', function () {
                const action = this.getAttribute('data-action');
                const itemId = this.getAttribute('data-id');
                const input = document.getElementById(`qty-${itemId}`);

                let currentVal = parseInt(input.value);
                if (action === 'minus' && currentVal <= 1) return;

                // Efek Loading sederhana
                input.style.opacity = '0.5';

                fetch("{{ route('cart.update-quantity') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        item_id: itemId,
                        action: action
                    })
                })
                    .then(response => response.json())
                    .then(data => {
                        input.style.opacity = '1';
                        if (data.success) {
                            // Update angka input
                            input.value = data.quantity;

                            // Update Subtotal per Baris
                            const subtotalEl = document.getElementById(`subtotal-${itemId}`);
                            if (subtotalEl) subtotalEl.innerText = data.subtotal;

                            // Update Order Summary (Total Harga & Item)
                            if (document.getElementById('total-price')) {
                                document.getElementById('total-price').innerText = data.totalPrice;
                            }
                            if (document.getElementById('total-price-grand')) {
                                document.getElementById('total-price-grand').innerText = data.totalPrice;
                            }
                            if (document.getElementById('total-qty')) {
                                document.getElementById('total-qty').innerText = data.totalQuantity;
                            }

                            // Update Badge di Navbar
                            const cartBadge = document.querySelector('.badge');
                            if (cartBadge) cartBadge.innerText = data.totalQuantity;
                        }
                    })
                    .catch(error => {
                        input.style.opacity = '1';
                        console.error('Error:', error);
                    });
            });
        });
    </script>

@endsection

@push('scripts')
    
        <script>
            // --- 1. LOGIKA UPDATE QUANTITY (TAMBAH/KURANG) ---
            document.querySelectorAll('.quantity-btn-cart').forEach(button => {
                button.addEventListener('click', function () {
                    const action = this.getAttribute('data-action');
                    const itemId = this.getAttribute('data-id');
                    const input = document.getElementById(`qty-${itemId}`);

                    let currentVal = parseInt(input.value);
                    if (action === 'minus' && currentVal <= 1) return;

                    input.style.opacity = '0.5';

                    fetch("{{ route('cart.update-quantity') }}", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": "{{ csrf_token() }}"
                        },
                        body: JSON.stringify({ item_id: itemId, action: action })
                    })
                        .then(response => response.json())
                        .then(data => {
                            input.style.opacity = '1';
                            if (data.success) {
                                // Jika ada kupon aktif, WAJIB reload agar perhitungan diskon sinkron
                                if ("{{ session()->has('coupon') }}" == "1") {
                                    location.reload();
                                } else {
                                    input.value = data.quantity;
                                    document.getElementById(`subtotal-${itemId}`).innerText = data.subtotal;
                                    document.getElementById('total-price').innerText = data.totalPrice;
                                    document.getElementById('total-price-grand').innerText = data.totalPrice;
                                    document.getElementById('total-qty').innerText = data.totalQuantity;
                                }
                            }
                        });
                });
            });

            // --- 2. LOGIKA MENERAPKAN KUPON ---
            // Gunakan DOMContentLoaded agar script jalan setelah halaman siap
document.addEventListener('DOMContentLoaded', function() {
    const applyCouponBtn = document.getElementById('apply_coupon_btn');
    
    if (applyCouponBtn) {
        applyCouponBtn.addEventListener('click', function() {
            const codeInput = document.getElementById('coupon_code');
            const code = codeInput.value.trim();

            if (!code) {
                Swal.fire('Oops!', 'Silakan masukkan kode kupon terlebih dahulu.', 'info');
                return;
            }

            // Tambahkan visual loading pada tombol
            applyCouponBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';
            applyCouponBtn.disabled = true;

            fetch("{{ route('coupon.apply') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}",
                    "Accept": "application/json"
                },
                body: JSON.stringify({ code: code })
            })
            .then(response => response.json())
            .then(data => {
                applyCouponBtn.innerHTML = 'Menerapkan';
                applyCouponBtn.disabled = false;

                if (data.success) {
                    Swal.fire({
                        title: 'Berhasil!',
                        text: data.message,
                        icon: 'success',
                        confirmButtonColor: '#432356'
                    }).then(() => {
                        location.reload(); 
                    });
                } else {
                    Swal.fire('Gagal', data.message || 'Kode kupon tidak valid', 'error');
                }
            })
            .catch(error => {
                applyCouponBtn.innerHTML = 'Menerapkan';
                applyCouponBtn.disabled = false;
                console.error('Error:', error);
                Swal.fire('Error', 'Terjadi kesalahan sistem.', 'error');
            });
        });
    }
});

            // --- 3. LOGIKA HAPUS KUPON ---
            function removeCoupon() {
                fetch("{{ route('coupon.remove') }}", {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": "{{ csrf_token() }}",
                        "Content-Type": "application/json"
                    }
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            location.reload();
                        }
                    });
            }

            // --- 4. LOGIKA HAPUS ITEM (SWEETALERT) ---
            document.querySelectorAll('.btn-delete').forEach(button => {
                button.addEventListener('click', function () {
                    const form = this.closest('.delete-form');
                    Swal.fire({
                        title: 'Hapus Item?',
                        text: "Parfum ini akan dihapus dari keranjang Anda.",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#432356',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Ya, Hapus!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) form.submit();
                    });
                });
            });
        </script>


@endpush