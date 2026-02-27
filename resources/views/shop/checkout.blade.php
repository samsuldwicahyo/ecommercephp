@extends('layouts.app')

@section('content')
    <section class="bg-light pb-4">
        <div class="container-xl text-center">
            <h1 class="fw-bold display-4">Check-out</h1>
            <p class="small text-secondary">Lengkapi data diri dan pilih metode pembayaran</p>
        </div>
    </section>

    <section class="container py-5">
        {{-- SATU FORM UNTUK SEMUA --}}
        <form id="main-checkout-form" action="{{ route('checkout.store') }}" method="POST">
            @csrf
            <div class="row g-5">
                
                {{-- KOLOM KIRI: DATA DIRI & METODE --}}
                <div class="col-lg-8">
                    <h5 class="fw-bold mb-4">Informasi Pemesanan</h5>
                    <div class="card border-0 shadow-sm p-4 mb-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="small fw-bold">Nama Depan</label>
                                <input type="text" name="first_name" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="small fw-bold">Nama Belakang</label>
                                <input type="text" name="last_name" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="small fw-bold">Alamat Email</label>
                                <input type="email" name="email" class="form-control" value="{{ Auth::user()->email }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="small fw-bold">Nomer Telpon</label>
                                <input type="tel" name="phone" class="form-control" placeholder="0812..." required>
                            </div>
                        </div>
                    </div>

                    <h5 class="fw-bold mb-4">Metode Pembayaran</h5>


                    {{-- Opsi Midtrans --}}
<div class="card border shadow-sm p-3 mb-3 payment-option" style="cursor: pointer;">
    <div class="form-check">
        <input class="form-check-input" type="radio" name="payment_method" id="pay_midtrans" value="midtrans" checked>
        <label class="form-check-label fw-bold d-flex align-items-center" for="pay_midtrans">
            <i class="bi bi-shield-check fs-4 text-primary me-2"></i> 
            Transfer / E-Wallet / Kartu 
        </label>
    </div>

    {{-- Dropdown Info Midtrans --}}
    <div id="midtrans-details" class="mt-3 p-3 bg-light rounded" style="border-left: 4px solid #0d6efd;">
        <label class="small fw-bold mb-2">Informasi Pembayaran Digital</label>
        <div class="p-2 rounded" style="background-color: #e7f1ff; border: 1px dashed #0d6efd;">
            <ul class="list-unstyled mb-0" style="font-size: 0.8rem; color: #084298;">
                <li class="mb-1">
                    <i class="bi bi-lightning-charge me-2"></i>
                    Mendukung <strong>QRIS, BCA KlikPay, & Virtual Account</strong>.
                </li>
                <li>
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    Batas maksimal pengambilan adalah <strong>1 x 24 jam</strong>.
                </li>
            </ul>
        </div>
    </div>
</div>

                    {{-- Opsi COD --}}
<div class="card border shadow-sm p-3 mb-3 payment-option" style="cursor: pointer;">

    <div class="form-check">
        <input class="form-check-input" type="radio" name="payment_method" id="pay_pickup" value="pickup">
        <label class="form-check-label fw-bold d-flex align-items-center" for="pay_pickup">
            <i class="bi bi-shop fs-4 text-warning me-2"></i>
            Bayar Ditempat
        </label>
    </div>

    {{-- Area Dropdown Ketentuan --}}
    <div id="pickup-details" class="mt-3 p-3 bg-light rounded d-none" style="border-left: 4px solid #432356;">
        <label class="small fw-bold mb-2">Informasi Pengambilan Parfum</label>
        
        {{-- Box Info Ketentuan Waktu --}}
        <div class="p-2 rounded" style="background-color: #f1e6f9; border: 1px dashed #432356;">
            <ul class="list-unstyled mb-0" style="font-size: 0.8rem; color: #432356;">
                <li class="mb-1">
                    <i class="bi bi-clock-history me-2"></i>
                    Pesanan dapat diambil <strong>15 menit</strong> setelah pembayaran sukses.
                </li>
                <li>
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    Batas maksimal pengambilan adalah <strong>1 x 24 jam</strong>.
                </li>
            </ul>
        </div>
    </div>
</div>
                </div>

                {{-- KOLOM KANAN: RINGKASAN --}}
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm p-4 sticky-top" style="top: 2rem;">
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

                        <button type="button" id="pay-button" class="btn text-white fw-bold py-3 rounded-pill w-100 border-0"
                            style="background-color: #432356;">
                            Proses Sekarang
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </section>
    <style>
    #pickup-details, #midtrans-details {
        transition: all 0.3s ease-in-out;
        overflow: hidden;
    }
    
    /* Efek hover pada kartu pembayaran */
    .payment-option {
        transition: transform 0.2s ease, border-color 0.2s ease;
    }
    
    .payment-option:hover {
        border-color: #432356 !important;
        transform: translateY(-2px);
    }

    /* Penanda kartu yang aktif */
    .payment-option.active {
        border: 2px solid #432356 !important;
        background-color: #fbf9ff;
    }
</style>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>

    <script type="text/javascript">
    document.addEventListener('DOMContentLoaded', function() {
        const payButton = document.getElementById('pay-button');
        const mainForm = document.getElementById('main-checkout-form');
        
        // --- PERBAIKAN DI SINI: Definisi variabel element ---
        const pickupDetails = document.getElementById('pickup-details');
        const midtransDetails = document.getElementById('midtrans-details'); 
        
        const radioButtons = document.querySelectorAll('input[name="payment_method"]');
        const paymentCards = document.querySelectorAll('.payment-option');

        // Fungsi untuk Toggle Detail secara otomatis
        function handlePaymentMethodChange(value) {
            if (value === 'pickup') {
                pickupDetails.classList.remove('d-none');
                midtransDetails.classList.add('d-none');
            } else {
                pickupDetails.classList.add('d-none');
                midtransDetails.classList.remove('d-none');
            }
            
            // Tambahkan class active pada card untuk visual yang lebih jelas
            paymentCards.forEach(card => {
                const radio = card.querySelector('input[type="radio"]');
                if (radio.value === value) {
                    card.classList.add('active');
                } else {
                    card.classList.remove('active');
                }
            });
        }

        // Inisialisasi awal: Cek metode mana yang sedang terpilih saat halaman dimuat
        const currentSelection = document.querySelector('input[name="payment_method"]:checked');
        if (currentSelection) {
            handlePaymentMethodChange(currentSelection.value);
        }

        // Listener untuk perubahan Radio Button
        radioButtons.forEach(radio => {
            radio.addEventListener('change', function() {
                handlePaymentMethodChange(this.value);
            });
        });

        // Listener untuk Klik pada Card agar radio ikut terpilih
        paymentCards.forEach(card => {
            card.addEventListener('click', function() {
                const radio = this.querySelector('input[type="radio"]');
                radio.checked = true;
                handlePaymentMethodChange(radio.value);
            });
        });

        // --- LOGIKA PROSES PESANAN (TETAP SAMA) ---
        payButton.addEventListener('click', function (e) {
            e.preventDefault();

            if (!mainForm.checkValidity()) {
                mainForm.reportValidity();
                return;
            }

            const selectedRadio = document.querySelector('input[name="payment_method"]:checked');
            if (!selectedRadio) {
                Swal.fire('Peringatan', 'Silakan pilih metode pembayaran', 'warning');
                return;
            }

            const paymentMethod = selectedRadio.value;

            if (paymentMethod === 'midtrans') {
                const snapToken = '{{ $snapToken ?? "" }}';
                if (!snapToken || snapToken === "") {
                    Swal.fire('Error', 'Sesi pembayaran kadaluarsa, silakan refresh halaman.', 'error');
                    return;
                }

                window.snap.pay(snapToken, {
                    onSuccess: function (result) { mainForm.submit(); },
                    onPending: function (result) { Swal.fire('Info', 'Harap selesaikan pembayaran.', 'info'); },
                    onError: function (result) { Swal.fire('Error', 'Pembayaran gagal.', 'error'); }
                });
            } else {
                Swal.fire({
                    title: 'Konfirmasi Pesanan',
                    text: "Pesanan akan kami siapkan untuk diambil di toko.",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#432356',
                    confirmButtonText: 'Ya, Pesan Sekarang'
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire({ title: 'Memproses...', allowOutsideClick: false, didOpen: () => { Swal.showLoading(); } });
                        mainForm.submit();
                    }
                });
            }
        });
    });
</script>
@endpush