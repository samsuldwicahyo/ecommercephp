@extends('layouts.app')

@section('content')

    {{-- HEADER PAGE --}}
    <section class="bg-light pb-4">
        <div class="container-xl">
            <div class="mb-2 pt-5">
                <h1 class="fw-bold display-4 text-center">Akun Saya</h1>
                <p class="text-center small text-secondary">Beranda / Akun Saya</p>
            </div>
        </div>
    </section>

    {{-- MAIN CONTENT (SIDEBAR & PROFILE DETAILS) --}}
    <section class="container py-5">
        <div class="row g-5">

            {{-- KOLOM KIRI: SIDEBAR NAVIGASI (Selalu Muncul) --}}
            <div class="col-lg-4">
                @include('partials.sidebar')
            </div>

            {{-- KOLOM KANAN: KONTEN DINAMIS --}}
            <div class="col-lg-8">
                
                @auth
                    {{-- ==========================================
                         TAMPILAN JIKA USER SUDAH LOGIN
                         ========================================== --}}
                    @php
                        $user = Auth::user();

                        // Memecah nama menjadi First Name dan Last Name
                        $name_parts = explode(' ', $user->name, 2);
                        $firstName = $name_parts[0] ?? '';
                        $lastName = $name_parts[1] ?? '';

                        $countries = [
                            'ID' => 'Indonesia',
                            'US' => 'United States',
                            'IN' => 'India',
                            'GB' => 'United Kingdom',
                            'FR' => 'France',
                        ];
                    @endphp

                    <div class="card p-4 shadow-sm border-0 rounded-3">
                        <h4 class="fw-bold mb-4" style="color: #432356;">Informasi Pribadi</h4>

                        {{-- Avatar Pengguna --}}
                        <div class="d-flex align-items-center mb-4">
                            <div class="rounded-circle overflow-hidden me-3"
                                style="width: 80px; height: 80px; background-color: #e9ecef;">
                                <img src="{{ $user->avatar ?? 'https://placehold.co/80x80/e9ecef/432356?text=' . substr($user->name, 0, 1) }}"
                                    alt="Avatar" style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                            <div>
                                <h5 class="fw-bold mb-0">{{ $user->name }}</h5>
                                <p class="small text-secondary mb-0">{{ $user->email }}</p>
                            </div>
                        </div>

                        {{-- Form Informasi Pribadi --}}
                        <form action="{{ route('profile.update') }}" method="POST">
                            @csrf
                            @method('PUT')

                            {{-- Notifikasi Sukses --}}
                            @if (session('success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    {{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif

                            <div class="row g-3 mb-4">
                                {{-- First Name --}}
                                <div class="col-md-6">
                                    <label for="firstName" class="form-label small fw-bold">Nama Depan</label>
                                    <input type="text" class="form-control @error('first_name') is-invalid @enderror"
                                        id="firstName" name="first_name" value="{{ old('first_name', $firstName) }}" required>
                                    @error('first_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Last Name --}}
                                <div class="col-md-6">
                                    <label for="lastName" class="form-label small fw-bold">Nama Belakang</label>
                                    <input type="text" class="form-control @error('last_name') is-invalid @enderror"
                                        id="lastName" name="last_name" value="{{ old('last_name', $lastName) }}" required>
                                    @error('last_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Email --}}
                                <div class="col-md-6">
                                    <label for="email" class="form-label small fw-bold">Email</label>
                                    <input type="email" class="form-control bg-light" id="email" value="{{ $user->email }}" readonly>
                                </div>

                                {{-- Phone --}}
                                <div class="col-md-6">
                                    <label for="phone" class="form-label small fw-bold">Telepon</label>
                                    <input type="text" class="form-control @error('contact') is-invalid @enderror" id="phone"
                                        name="contact" value="{{ old('contact', $user->contact ?? '') }}">
                                    @error('contact')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Gender --}}
                                <div class="col-md-6">
                                    <label for="gender" class="form-label small fw-bold">Jenis kelamin</label>
                                    <select class="form-select @error('gender') is-invalid @enderror" id="gender" name="gender">
                                        <option value="male" {{ old('gender', $user->gender ?? '') == 'male' ? 'selected' : '' }}>Male</option>
                                        <option value="female" {{ old('gender', $user->gender ?? '') == 'female' ? 'selected' : '' }}>Female</option>
                                        <option value="other" {{ old('gender', $user->gender ?? '') == 'other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                    @error('gender')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Country --}}
                                <div class="col-md-6">
                                    <label for="country" class="form-label small fw-bold">Negara</label>
                                    <select class="form-select @error('country') is-invalid @enderror" id="country" name="country">
                                        @foreach($countries as $value => $label)
                                            <option value="{{ $value }}" {{ old('country', $user->country ?? '') == $value ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('country')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <button type="submit" class="btn text-white fw-bold py-2 px-4" style="background-color: #432356;">
                                Perbarui Perubahan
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
                            {{-- Icon Gembok/User --}}
                            <i class="bi bi-person-circle" style="font-size: 5rem; color: #e9ecef;"></i>
                        </div>
                        <h3 class="fw-bold" style="color: #432356;">Login Required</h3>
                        <p class="text-secondary mb-4">You need to be logged in to access your personal information and manage your account.</p>
                        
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