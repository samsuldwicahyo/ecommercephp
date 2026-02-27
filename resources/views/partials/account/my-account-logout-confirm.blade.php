@extends('layouts.app')

@section('content')

    {{-- HEADER PAGE --}}
    <section class="bg-light pb-4">
        <div class="container-xl">
            <div class="mb-2 pt-5">
                <h1 class="fw-bold display-4 text-center">Akun Saya</h1>
                <p class="text-center small text-secondary">Home / My Account / Keluar</p>
            </div>
        </div>
    </section>

    {{-- MAIN CONTENT (SIDEBAR & LOGOUT CONFIRMATION) --}}
    <section class="container py-5">
        <div class="row g-5">

            {{-- KOLOM KIRI: SIDEBAR NAVIGASI --}}
            <div class="col-lg-4">
                {{-- Memanggil Partial View Sidebar dengan menandai tab aktif --}}
                @include('partials.sidebar', ['active_tab' => 'account.logout.confirm'])
            </div>

            {{-- KOLOM KANAN: KONTEN LOGOUT --}}
            <div class="col-lg-8">
                <div class="card p-4 shadow-sm border-0 rounded-3">
                    <h4 class="fw-bold mb-4" style="color: #432356;">Keluar</h4>

                    {{-- Pesan Konfirmasi Logout --}}
                    <p class="text-secondary mb-3">Apakah Anda yakin ingin keluar?</p>

                    {{-- Formulir Logout POST (Harus menggunakan POST di Laravel) --}}
                    {{-- Ganti 'logout' dengan route logout Anda yang sebenarnya (misal: route('logout')) --}}
                    {{-- Formulir Logout POST yang Benar --}}
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn text-white fw-bold py-2 px-4" style="background-color: #432356;">
                            Ya, Keluar
                        </button>
                        <a href="{{ route('account.index') }}" class="btn btn-outline-secondary py-2 px-4 ms-2">
                            Membatalkan
                        </a>
                    </form>

                </div>
            </div>
        </div>
    </section>

    {{-- GARANSI DAN SUPPORT (Footer Section) --}}
    <section class="container py-4 border-top">
        @include('partials.service_features')
    </section>

@endsection