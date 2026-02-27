@extends('layouts.app')

@section('content')

    {{-- HEADER PAGE --}}
    <section class="bg-light pb-4">
        <div class="container-xl"> 
            <div class="mb-2 pt-5">
                <h1 class="fw-bold display-4 text-center">My Account</h1>
                <p class="text-center small text-secondary">Home / My Account</p>
            </div>
        </div>
    </section>

    {{-- MAIN CONTENT (SIDEBAR & PAYMENT METHOD DETAILS) --}}
    <section class="container py-5">
        <div class="row g-5">
            
            {{-- KOLOM KIRI: SIDEBAR NAVIGASI --}}
            <div class="col-lg-4">
                @include('partials.sidebar', ['active_tab' => 'account.payment'])
            </div>

            {{-- KOLOM KANAN: KONTEN METODE PEMBAYARAN --}}
            <div class="col-lg-8">
                @auth
                    {{-- ==========================================
                         TAMPILAN JIKA USER SUDAH LOGIN
                         ========================================== --}}
                    <div class="card p-4 shadow-sm border-0 rounded-3">
                        <h4 class="fw-bold mb-4" style="color: #432356;">Payment Method</h4>
                        
                        {{-- 1. METODE PEMBAYARAN TERSIMPAN --}}
                        <div class="mb-5">
                            <h5 class="fw-bold mb-3 small text-uppercase text-secondary">Saved Methods</h5>
                            
                            {{-- PayPal --}}
                            <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-paypal me-2 fs-4 text-primary"></i>
                                    <span class="fw-bold">Paypal</span>
                                </div>
                                <a href="#" class="btn btn-sm btn-outline-success">Link Account</a>
                            </div>

                            {{-- VISA / Debit Card --}}
                            <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-credit-card-fill me-2 fs-4 text-secondary"></i>
                                    <span class="fw-bold">VISA **** **** 8047</span>
                                </div>
                                <a href="#" class="btn btn-sm btn-link text-danger text-decoration-none">Delete</a>
                            </div>
                            
                            {{-- Google Pay --}}
                            <div class="d-flex justify-content-between align-items-center py-2">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-google me-2 fs-4 text-dark"></i>
                                    <span class="fw-bold">Google Pay</span>
                                </div>
                                <a href="#" class="btn btn-sm btn-outline-success">Link Account</a>
                            </div>
                        </div>
                        
                        {{-- 2. TAMBAH METODE BARU --}}
                        <h5 class="fw-bold mb-3 small text-uppercase text-secondary">Other Options</h5>

                        <div class="d-grid gap-4">
                            {{-- OPSI A: QRIS --}}
                            <div class="card p-3 border-secondary border-2">
                                <div class="form-check d-flex align-items-center">
                                    <input class="form-check-input me-3" type="radio" name="newPayment" id="qrisRadio">
                                    <label class="form-check-label d-flex align-items-center fw-bold" for="qrisRadio">
                                        <div style="width: 30px; height: 30px; background-color: #019251; border-radius: 4px;" class="me-2 d-flex align-items-center justify-content-center">
                                            <span class="text-white small fw-bolder" style="font-size: 0.6rem;">QRIS</span>
                                        </div>
                                        QRIS Payment
                                    </label>
                                </div>
                                <div class="collapse mt-3" id="qrisDetails">
                                    <p class="small text-secondary mb-2">Scan QR code saat checkout untuk menyelesaikan pembayaran.</p>
                                </div>
                            </div>

                            {{-- OPSI B: Tambah Kartu Baru --}}
                            <div class="card p-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="newPayment" id="newCardRadio">
                                    <label class="form-check-label fw-bold" for="newCardRadio">
                                        <i class="bi bi-credit-card me-2"></i> Add New Credit/Debit Card
                                    </label>
                                </div>

                                <div class="collapse mt-3" id="newCardForm">
                                    <form action="#" method="POST">
                                        @csrf
                                        <div class="mb-3">
                                            <label for="cardHolder" class="form-label small fw-bold">Card Holder Name *</label>
                                            <input type="text" class="form-control" id="cardHolder" placeholder="Ex. John Doe" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="cardNumber" class="form-label small fw-bold">Card Number *</label>
                                            <input type="text" class="form-control" id="cardNumber" placeholder="4718 9627 1635 8047" required>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-6">
                                                <label for="expiryDate" class="form-label small fw-bold">Expiry Date *</label>
                                                <input type="text" class="form-control" id="expiryDate" placeholder="MM/YY" required>
                                            </div>
                                            <div class="col-6">
                                                <label for="cvv" class="form-label small fw-bold">CVV *</label>
                                                <input type="password" class="form-control" id="cvv" placeholder="000" maxlength="3" required>
                                            </div>
                                        </div>
                                        <div class="form-check mb-3">
                                            <input class="form-check-input" type="checkbox" value="" id="saveCardCheck" checked>
                                            <label class="form-check-label small" for="saveCardCheck">
                                                Save card for future payments
                                            </label>
                                        </div>
                                        <button type="submit" class="btn text-white fw-bold py-2 px-4" style="background-color: #432356;">
                                            Add Card
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endauth

                @guest
                    {{-- ==========================================
                         TAMPILAN JIKA USER BELUM LOGIN
                         ========================================== --}}
                    <div class="card p-5 shadow-sm border-0 rounded-3 text-center">
                        <div class="mb-4">
                            <i class="bi bi-wallet2" style="font-size: 5rem; color: #e9ecef;"></i>
                        </div>
                        <h3 class="fw-bold" style="color: #432356;">Payment Methods</h3>
                        <p class="text-secondary mb-4">Please log in to manage your saved cards, link your digital wallets, or add new payment options.</p>
                        
                        <div class="d-grid gap-2 d-md-block">
                            <a href="{{ route('login') }}" class="btn text-white fw-bold py-2 px-5 me-md-2" style="background-color: #432356;">
                                Login
                            </a>
                            <a href="{{ route('register') }}" class="btn btn-outline-secondary fw-bold py-2 px-5">
                                Create Account
                            </a>
                        </div>
                    </div>
                @endguest
            </div>
        </div>
    </section>

    {{-- GARANSI DAN SUPPORT --}}
    <section class="container py-4 border-top">
        @include('partials.service_features')
    </section>

    {{-- Script untuk mengontrol Collapse Form --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const qrisRadio = document.getElementById('qrisRadio');
            const newCardRadio = document.getElementById('newCardRadio');
            const qrisDetails = document.getElementById('qrisDetails');
            const newCardForm = document.getElementById('newCardForm');
            
            if (qrisRadio && newCardRadio) {
                function toggleForms() {
                    if (qrisRadio.checked) {
                        qrisDetails.classList.add('show');
                        newCardForm.classList.remove('show');
                    } else if (newCardRadio.checked) {
                        qrisDetails.classList.remove('show');
                        newCardForm.classList.add('show');
                    }
                }

                qrisRadio.addEventListener('change', toggleForms);
                newCardRadio.addEventListener('change', toggleForms);

                // Set default active form (New Card Form)
                newCardRadio.checked = true;
                toggleForms();
            }
        });
    </script>
@endsection