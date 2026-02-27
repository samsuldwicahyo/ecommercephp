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

    {{-- MAIN CONTENT (SIDEBAR & ADDRESS DETAILS) --}}
    <section class="container py-5">
        <div class="row g-5">
            
            {{-- KOLOM KIRI: SIDEBAR NAVIGASI --}}
            <div class="col-lg-4">
                {{-- Memanggil Partial View Sidebar dengan menandai tab aktif --}}
                @include('partials.sidebar', ['active_tab' => 'account.address'])
            </div>

            {{-- KOLOM KANAN: KONTEN KELOLA ALAMAT --}}
            <div class="col-lg-8">
                @auth
                    {{-- ==========================================
                         TAMPILAN JIKA USER SUDAH LOGIN
                         ========================================== --}}
                    <div class="card p-4 shadow-sm border-0 rounded-3">
                        <h4 class="fw-bold mb-4" style="color: #432356;">Manage Address</h4>
                        
                        {{-- 1. DAFTAR ALAMAT TERSIMPAN --}}
                        <div class="border-bottom pb-4 mb-4">
                            
                            {{-- Alamat 1 (Primary/Default) --}}
                            <div class="d-flex justify-content-between align-items-start mb-3 p-3 rounded" style="background-color: #f8f8f8; border-left: 4px solid #F8B400;">
                                <div>
                                    <span class="fw-bold">Bessie Cooper</span>
                                    <span class="badge bg-warning text-dark small ms-2">Default</span>
                                    <p class="small text-secondary mb-0 mt-1">2454 Royal Ln, Mesa, New Jersey 45463</p>
                                </div>
                                <div class="small">
                                    <a href="#" class="text-success text-decoration-none me-2 fw-bold">Edit</a>
                                    <a href="#" class="text-danger text-decoration-none fw-bold">Delete</a>
                                </div>
                            </div>

                            {{-- Alamat 2 --}}
                            <div class="d-flex justify-content-between align-items-start mb-3 p-3 rounded" style="border: 1px solid #e9ecef;">
                                <div>
                                    <span class="fw-bold">Bessie Cooper</span>
                                    <p class="small text-secondary mb-0 mt-1">6391 Elgin St. Celina, Delaware 10399</p>
                                </div>
                                <div class="small">
                                    <a href="#" class="text-success text-decoration-none me-2 fw-bold">Edit</a>
                                    <a href="#" class="text-danger text-decoration-none fw-bold">Delete</a>
                                </div>
                            </div>
                        </div>

                        {{-- 2. FORM TAMBAH ALAMAT BARU --}}
                        <h5 class="fw-bold mb-3" style="color: #432356;">Add New Address</h5>
                        
                        <form action="#" method="POST">
                            @csrf
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label for="firstName" class="form-label small fw-bold">First Name *</label>
                                    <input type="text" class="form-control" id="firstName" placeholder="Ex. John" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="lastName" class="form-label small fw-bold">Last Name *</label>
                                    <input type="text" class="form-control" id="lastName" placeholder="Ex. Doe" required>
                                </div>

                                <div class="col-12">
                                    <label for="companyName" class="form-label small fw-bold">Company Name (Optional)</label>
                                    <input type="text" class="form-control" id="companyName" placeholder="Enter Company Name">
                                </div>

                                <div class="col-12">
                                    <label for="country" class="form-label small fw-bold">Country *</label>
                                    <select class="form-select" id="country" required>
                                        <option value="" selected disabled>Select Country</option>
                                        <option value="ID">Indonesia</option>
                                        <option value="MY">Malaysia</option>
                                    </select>
                                </div>

                                <div class="col-12">
                                    <label for="streetAddress" class="form-label small fw-bold">Street Address *</label>
                                    <input type="text" class="form-control" id="streetAddress" placeholder="Enter Street Address" required>
                                </div>

                                <div class="col-md-4">
                                    <label for="city" class="form-label small fw-bold">City *</label>
                                    <select class="form-select" id="city" required>
                                        <option value="" selected disabled>Select City</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label for="state" class="form-label small fw-bold">State *</label>
                                    <select class="form-select" id="state" required>
                                        <option value="" selected disabled>Select State</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label for="zipCode" class="form-label small fw-bold">Zip Code *</label>
                                    <input type="text" class="form-control" id="zipCode" placeholder="Enter Zip Code" required>
                                </div>

                                <div class="col-md-6">
                                    <label for="phone" class="form-label small fw-bold">Phone *</label>
                                    <input type="text" class="form-control" id="phone" placeholder="Enter Phone Number" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="email" class="form-label small fw-bold">Email *</label>
                                    <input type="email" class="form-control" id="email" placeholder="Enter Email Address" required>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn text-white fw-bold py-2 px-4" style="background-color: #432356;">
                                Add Address
                            </button>
                        </form>
                    </div>
                @endauth

                @guest
                    {{-- ==========================================
                         TAMPILAN JIKA USER BELUM LOGIN
                         ========================================== --}}
                    <div class="card p-5 shadow-sm border-0 rounded-3 text-center">
                        <div class="mb-4">
                            <i class="bi bi-geo-alt" style="font-size: 5rem; color: #e9ecef;"></i>
                        </div>
                        <h3 class="fw-bold" style="color: #432356;">Address Book</h3>
                        <p class="text-secondary mb-4">You need to be logged in to manage your shipping addresses and set your default delivery location.</p>
                        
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

    {{-- GARANSI DAN SUPPORT (Footer Section) --}}
    <section class="container py-4 border-top">
        @include('partials.service_features')
    </section>

@endsection