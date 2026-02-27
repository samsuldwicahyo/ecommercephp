@extends('layouts.app')

@section('content')

    {{-- HEADER PAGE --}}
    <section class="bg-light pb-4">
        <div class="container-xl">
            <div class="mb-2 pt-5">
                <h1 class="fw-bold display-4 text-center">Blog Details</h1>
                <p class="text-center small text-secondary">Home / Blog Details</p>
            </div>
        </div>
    </section>

    {{-- MAIN CONTENT (ARTICLE & SIDEBAR) --}}
    <section class="container py-5">
        <div class="row g-5">

            {{-- KOLOM UTAMA: DETAIL ARTIKEL (col-lg-8) --}}
            <div class="col-lg-8">

                {{-- Gambar Utama Artikel --}}
                <div class="rounded-3 overflow-hidden mb-5 shadow-sm" style="height: 450px;">
                    <div class="w-100 h-100 bg-secondary d-flex align-items-center justify-content-center">
                        [Placeholder Image of Blog Article Header]
                    </div>
                </div>

                {{-- Tags Kategori --}}
                <div class="d-flex gap-2 justify-content-center mb-4">
                    <span class="badge text-white px-3 py-2 rounded-pill" style="background-color: #432356;">Parfume</span>
                    <span class="badge text-white px-3 py-2 rounded-pill" style="background-color: #F8B400;">Aroma
                        Tips</span>
                    <span class="badge text-white px-3 py-2 rounded-pill" style="background-color: #432356;">Tutorial</span>
                </div>

                {{-- Judul Artikel --}}
                <h1 class="fw-bold text-center mb-4" style="color: #432356;">
                    The Ultimate Guide to Choosing the Perfect Aroma for Your Mood
                </h1>

                {{-- Info Penulis & Tanggal --}}
                <div class="text-center mb-5 small text-secondary border-bottom pb-4">
                    Written by <span class="fw-bold text-dark">Izzatul Ula</span> | 14 April 2024 | 12 min read
                </div>

                <div class="row g-4">
                    <div class="col-auto">
                        <p class="small fw-bold mb-2">SHARE</p>
                        <div class="d-flex flex-column gap-2">

                            {{-- Tombol 1: Facebook --}}
                            <a href="#"
                                class="btn btn-outline-secondary btn-sm rounded-circle d-flex align-items-center justify-content-center"
                                style="width: 36px; height: 36px;">
                                <i class="bi bi-facebook"></i>
                            </a>

                            {{-- Tombol 2: Twitter --}}
                            <a href="#"
                                class="btn btn-outline-secondary btn-sm rounded-circle d-flex align-items-center justify-content-center"
                                style="width: 36px; height: 36px;">
                                <i class="bi bi-twitter"></i>
                            </a>

                            {{-- Tombol 3: LinkedIn --}}
                            <a href="#"
                                class="btn btn-outline-secondary btn-sm rounded-circle d-flex align-items-center justify-content-center"
                                style="width: 36px; height: 36px;">
                                <i class="bi bi-linkedin"></i>
                            </a>

                            {{-- Tombol 4: Pinterest --}}
                            <a href="#"
                                class="btn btn-outline-secondary btn-sm rounded-circle d-flex align-items-center justify-content-center"
                                style="width: 36px; height: 36px;">
                                <i class="bi bi-pinterest"></i>
                            </a>

                        </div>
                    </div>

                    {{-- ISI ARTIKEL --}}
                    <div class="col">
                        <p class="text-secondary lead small">
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut enim ad minim veniam, quis nostrud
                            exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in
                            reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.
                        </p>

                        {{-- Section 1 --}}
                        <h4 class="fw-bold mt-5 mb-3" style="color: #432356;" id="section-1">
                            Identifying Your Priorities: Comfort, Style, Durability
                        </h4>
                        <p class="text-secondary">
                            Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque
                            laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto
                            beatae vitae dicta sunt explicabo. Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut
                            odit aut fugit, sed quia consequuntur magni dolores eos qui ratione voluptatem sequi nesciunt.
                        </p>

                        {{-- Section 2 --}}
                        <h4 class="fw-bold mt-5 mb-3" style="color: #432356;" id="section-2">
                            Exploring Sofa Styles
                        </h4>
                        <p class="text-secondary">
                            Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim
                            id est laborum. Duis mollis, est non commodo luctus, nisi erat porttitor ligula, eget lacinia
                            odio sem nec elit.
                        </p>

                        {{-- Gambar dalam Konten --}}
                        <div class="row g-3 my-4">
                            <div class="col-md-6">
                                <div class="rounded-3 overflow-hidden" style="height: 250px; background-color: #e9ecef;">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="rounded-3 overflow-hidden" style="height: 250px; background-color: #e9ecef;">
                                </div>
                            </div>
                        </div>

                        {{-- Section 3 --}}
                        <h4 class="fw-bold mt-5 mb-3" style="color: #432356;" id="section-3">
                            Matching Your Scent to Your Décor
                        </h4>
                        <p class="text-secondary">
                            Neque porro quisquam est, qui dolorem ipsum quia dolor sit amet, consectetur, adipisci velit,
                            sed quia non numquam eius modi tempora incidunt ut labore et dolore magnam aliquam quaerat
                            voluptatem.
                        </p>

                        {{-- Kotak Info Tambahan --}}
                        <div class="p-3 rounded-3 mt-5" style="background-color: #e9e9e9;">
                            <p class="small fw-bold mb-0">Also Read:</p>
                            <a href="#" class="small text-decoration-none" style="color: #432356;">
                                <i class="bi bi-arrow-right-short"></i> The 5 Must-Have Winter Fragrances
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- KOLOM SIDEBAR (col-lg-4) --}}
            <div class="col-lg-4">

                {{-- Filter by Categories --}}
                <div class="card p-4 shadow-sm mb-4 border-0">
                    <h5 class="fw-bold mb-3" style="color: #432356;">Filter by Categories</h5>
                    <div class="d-flex flex-wrap gap-2">
                        <span class="badge text-white px-3 py-1 small rounded-pill"
                            style="background-color: #432356;">Parfume</span>
                        <span
                            class="badge text-dark px-3 py-1 small rounded-pill border border-secondary bg-transparent">Aroma</span>
                        <span
                            class="badge text-dark px-3 py-1 small rounded-pill border border-secondary bg-transparent">Tips</span>
                        <span
                            class="badge text-dark px-3 py-1 small rounded-pill border border-secondary bg-transparent">Oud</span>
                        <span
                            class="badge text-dark px-3 py-1 small rounded-pill border border-secondary bg-transparent">Minyak
                            Wangi</span>
                        <span
                            class="badge text-dark px-3 py-1 small rounded-pill border border-secondary bg-transparent">Unisex</span>
                    </div>
                </div>

                {{-- Table of Content / Daftar Isi --}}
                <div class="card p-4 shadow-sm mb-4 border-0">
                    <h5 class="fw-bold mb-3" style="color: #432356;">Table of Content</h5>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><a href="#section-1" class="text-decoration-none text-secondary">Identifying
                                Priorities: Comfort, Style, Durability</a></li>
                        <li class="mb-2"><a href="#section-2" class="text-decoration-none text-secondary">Exploring Sofa
                                Styles</a></li>
                        <li class="mb-2"><a href="#section-3" class="text-decoration-none text-secondary">Matching Your Sofa
                                to Your Décor</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-secondary">Cleaning and Maintenance
                                Tips</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-secondary">Protecting Your
                                Investment</a></li>
                    </ul>
                </div>

                {{-- Banner Promo --}}
                <div class="p-4 rounded-3 text-center" style="background-color: #432356;">
                    <h5 class="text-white fw-bold">Latest Offers</h5>
                    <p class="text-warning fw-bold fs-4">20% OFF</p>
                    <p class="text-white small">on Latest Fragrances</p>
                    <a href="{{ route('shop.index') }}" class="btn btn-warning fw-bold btn-sm mt-2 rounded-pill">Shop
                        Now</a>
                </div>

            </div>
        </div>
    </section>

    {{-- BAGIAN BARU: RELATED NEWS & BLOGS --}}
    <section class="container py-5">
        <div class="text-center mb-5">
            <p class="small text-warning fw-bold mb-2">— Related News & Blogs</p>
            <h3 class="fw-bold" style="color: #432356;">Latest Related News & Blogs</h3>
        </div>

        <div class="row g-4 justify-content-center">

            {{-- ARTIKEL TERKAIT DUMMY (ULANGI 3 KALI) --}}
            @for ($i = 1; $i <= 3; $i++)
                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm rounded-3 overflow-hidden h-100">

                        {{-- Gambar Artikel --}}
                        <div class="position-relative" style="height: 200px;">
                            <div style="background-color: #f0f0f0; height: 100%;">
                            </div>
                            {{-- Tanggal Artikel --}}
                            <span class="position-absolute top-0 start-0 m-3 px-3 py-1 small fw-bold rounded-pill text-white"
                                style="background-color: #F8B400;">
                                {{ 11 - $i }} April 2024
                            </span>
                        </div>

                        {{-- Isi Artikel --}}
                        <div class="card-body p-4 d-flex flex-column">
                            <h5 class="fw-bold mb-3" style="color: #432356;">
                                Choosing the Right Material for Your Fragrance
                            </h5>
                            <p class="small text-secondary flex-grow-1">
                                Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor.
                            </p>
                            <a href="{{ route('blog.detail', ['slug' => 'artikel-terkait-' . $i]) }}"
                                class="small fw-bold text-decoration-none mt-2" style="color: #432356;">
                                Read More &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            @endfor

        </div>
    </section>

    {{-- GARANSI DAN SUPPORT (Footer Section) --}}
    <div class="d-flex justify-content-center align-items-start gap-5 my-5 flex-wrap">
        <!-- Item 1 -->
        <div class="d-flex align-items-center">
            <div class="d-flex justify-content-center align-items-center me-3"
                style="width: 70px; height: 70px; border-radius: 50%; background-color: #fff; border: 1px solid #ddd;">
                <i class="bi bi-box-seam fs-2 text-warning"></i>
            </div>
            <div>
                <h5 class="mb-1">Pick Up at Store</h5>
                <p class="text-secondary small mb-0">Ambil langsung ketika sudah bayar</p>
            </div>
        </div>
        <!-- Item 2 -->
        <div class="d-flex align-items-center">
            <div class="d-flex justify-content-center align-items-center me-3"
                style="width: 70px; height: 70px; border-radius: 50%; background-color: #fff; border: 1px solid #ddd;">
                <i class="bi bi-credit-card fs-2 text-warning"></i>
            </div>
            <div>
                <h5 class="mb-1">Flexible Payment</h5>
                <p class="text-secondary small mb-0">Pembayaran cicilan yang lebih aman</p>
            </div>
        </div>
        <!-- Item 3 -->
        <div class="d-flex align-items-center">
            <div class="d-flex justify-content-center align-items-center me-3"
                style="width: 70px; height: 70px; border-radius: 50%; background-color: #fff; border: 1px solid #ddd;">
                <i class="bi bi-headset fs-2 text-warning"></i>
            </div>
            <div>
                <h5 class="mb-1">24x7 Support</h5>
                <p class="text-secondary small mb-0">Melayani online sepanjang hari</p>
            </div>
        </div>
    </div>

@endsection