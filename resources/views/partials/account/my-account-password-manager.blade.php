@extends('layouts.app')

@section('content')

    {{-- HEADER PAGE --}}
    <section class="bg-light pb-4">
        <div class="container-xl"> 
            <div class="mb-2 pt-5">
                <h1 class="fw-bold display-4 text-center">My Account</h1>
                <p class="text-center small text-secondary">Beranda / Akun Saya / Pengelola Kata Sandi</p>
            </div>
        </div>
    </section>

    {{-- MAIN CONTENT (SIDEBAR & PASSWORD MANAGER) --}}
    <section class="container py-5">
        <div class="row g-5">
            
            {{-- KOLOM KIRI: SIDEBAR NAVIGASI --}}
            <div class="col-lg-4">
                {{-- Memanggil Partial View Sidebar dengan menandai tab aktif --}}
                @include('partials.sidebar', ['active_tab' => 'account.password'])
            </div>

            {{-- KOLOM KANAN: KONTEN DINAMIS --}}
            <div class="col-lg-8">
                @auth
                    {{-- ==========================================
                         TAMPILAN JIKA USER SUDAH LOGIN
                         ========================================== --}}
                    <div class="card p-4 shadow-sm border-0 rounded-3">
                        <h4 class="fw-bold mb-4" style="color: #432356;">Pengelola Kata Sandi</h4>
                        
                        {{-- Notifikasi Error/Success --}}
                        @if (session('status'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('status') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <form action="{{ route('account.password') }}" method="POST">
                            @csrf
                            @method('PUT')
                            
                            {{-- 1. Password Lama --}}
                            <div class="mb-4">
                                <label for="currentPassword" class="form-label fw-bold small">Kata Sandi Saat Ini</label>
                                <div class="input-group">
                                    <input type="password" class="form-control @error('current_password') is-invalid @enderror" 
                                           id="currentPassword" name="current_password" placeholder="Enter Current Password" required>
                                    <span class="input-group-text bg-white border-start-0 text-secondary small">
                                        <i class="bi bi-shield-lock"></i>
                                    </span>
                                    @error('current_password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mt-1 text-end">
                                    <a href="#" class="text-success text-decoration-none small fw-bold">Lupa kata sandi?</a>
                                </div>
                            </div>

                            {{-- 2. Password Baru --}}
                            <div class="mb-4">
                                <label for="newPassword" class="form-label fw-bold small">Kata Sandi Baru</label>
                                <div class="input-group">
                                    <input type="password" class="form-control @error('new_password') is-invalid @enderror" 
                                           id="newPassword" name="new_password" placeholder="Enter New Password" required>
                                    <span class="input-group-text bg-white border-start-0 text-secondary small">
                                        <i class="bi bi-pencil-square"></i>
                                    </span>
                                    @error('new_password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- 3. Konfirmasi Password Baru --}}
                            <div class="mb-4">
                                <label for="confirmNewPassword" class="form-label fw-bold small">Konfirmasi Kata Sandi Baru</label>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="confirmNewPassword" 
                                           name="new_password_confirmation" placeholder="Confirm New Password" required>
                                    <span class="input-group-text bg-white border-start-0 text-secondary small">
                                        <i class="bi bi-pencil-square"></i>
                                    </span>
                                </div>
                            </div>

                            {{-- Tombol Submit --}}
                            <button type="submit" class="btn text-white fw-bold py-2 px-4" style="background-color: #432356;">
                                Perbarui Kata Sandi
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
                            <i class="bi bi-key" style="font-size: 5rem; color: #e9ecef;"></i>
                        </div>
                        <h3 class="fw-bold" style="color: #432356;">Security Access</h3>
                        <p class="text-secondary mb-4">For security reasons, you must be logged in to your account to change or manage your password settings.</p>
                        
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