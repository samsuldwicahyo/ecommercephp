@extends('layouts.app')

@section('content')

    {{-- HEADER PAGE --}}
    <section class="bg-light pb-4">
        <div class="container-xl">
            <div class="mb-2">
                <h1 class="fw-bold display-4 text-center">Checkout</h1>
                <p class="text-center small text-secondary">Home / Shopping Cart / Checkout</p>
            </div>
        </div>
    </section>

    {{-- MAIN CONTENT --}}
    <section class="container py-5">
        {{-- PINDAHKAN FORM KE SINI AGAR MEMBUNGKUS SELURUH ROW --}}
        <form action="{{ route('billing.process') }}" method="POST">
            @csrf
            
            <div class="row g-5">

                {{-- KOLOM KIRI: INPUT DATA --}}
                <div class="col-lg-8">
                    <h5 class="fw-bold mb-4">Billing Details</h5>
                    <div class="card border-0 shadow-sm p-4 mb-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="small fw-bold">First Name *</label>
                                <input type="text" name="first_name" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="small fw-bold">Last Name *</label>
                                <input type="text" name="last_name" class="form-control" placeholder="Ex. Doe" required>
                            </div>

                            <div class="col-12">
                                <label class="small fw-bold">Company Name (Optional)</label>
                                <input type="text" name="company_name" class="form-control" placeholder="Enter Company Name">
                            </div>

                            <div class="col-12">
                                <label class="small fw-bold">Country *</label>
                                <select name="country" class="form-select" required>
                                    <option value="ID">Indonesia</option>
                                    <option value="US">United States</option>
                                </select>
                            </div>

                            <div class="col-12">
                                <label class="small fw-bold">Address *</label>
                                <input type="text" name="street_address" class="form-control" placeholder="Enter Street Address" required>
                            </div>

                            <div class="col-md-6">
                                <label class="small fw-bold">Phone *</label>
                                <input type="tel" name="phone" class="form-control" placeholder="Enter Phone Number" required>
                            </div>
                            <div class="col-md-6">
                                <label class="small fw-bold">Email *</label>
                                <input type="email" name="email" class="form-control" placeholder="Enter Email Address" required>
                            </div>
                        </div>

                        <div class="col-12 mt-4">
                                <label class="form-label small fw-bold">Delivery Address *</label>
                                <div class="d-flex gap-3 mt-1">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="delivery_address"
                                            id="same_as_billing" checked>
                                        <label class="form-check-label small" for="same_as_billing">
                                            Same as shipping address
                                        </label>
                                    </div>
                                    <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill small">Use a
                                        different billing address</button>
                                </div>
                            </div>
                    </div>
                </div>

                {{-- KOLOM KANAN: RINGKASAN & TOMBOL SUBMIT --}}
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm p-4">
                        <h5 class="fw-bold mb-4">Order Summary</h5>

                        <div class="d-flex justify-content-between mb-2 small">
                            <span>Items</span>
                            <span class="fw-bold">{{ $totalQuantity }}</span>
                        </div>

                        <div class="d-flex justify-content-between mb-4 small">
                            <span>Sub Total</span>
                            <span class="fw-bold">Rp{{ number_format($totalPrice, 0, ',', '.') }}</span>
                        </div>

                        <div class="d-flex justify-content-between fw-bold fs-5 mb-4 border-top pt-3">
                            <span>Total</span>
                            <span style="color: #432356;">Rp{{ number_format($totalPrice, 0, ',', '.') }}</span>
                        </div>

                        {{-- SEKARANG TOMBOL INI AKAN BERFUNGSI KARENA BERADA DI DALAM <form> --}}
                        <button type="submit"
                            class="btn text-white fw-bold py-2 rounded-pill d-block text-center w-100 border-0"
                            style="background-color: #432356;">
                            Proceed to Payment
                        </button>
                    </div>
                </div>

            </div>
        </form> {{-- TUTUP FORM DI SINI --}}
    </section>

    <section class="container py-4 border-top">
        @include('partials.service_features')
    </section>

@endsection