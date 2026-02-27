@extends('layouts.app')

@section('content')

    {{-- HEADER PAGE --}}
    <section class="bg-light pb-4">
        <div class="container-xl">
            <div class="mb-2 pt-5">
                <h1 class="fw-bold display-4 text-center">About Us</h1>
                <p class="text-center small text-secondary">Home / About Us</p>
            </div>
        </div>
    </section>

    {{-- BAGIAN 1: KUTIPAN DAN GAMBAR BRAND --}}
    <section class="container py-5 text-center">
        <p class="text-dark fw-bold mb-2 small d-flex align-items-center justify-content-center">
            <span class="d-inline-block me-2" style="width: 20px; height: 2px; background-color: #ffc107;"></span>
            Our Story
        </p>
        <h2 class="fw-bold mx-auto mb-4" style="color: #432356; max-width: 800px;">
            Diciptakan dengan Kualitas Terbaik, Menghadirkan Aroma Abadi.
        </h2>

        <p class="text-secondary mx-auto mb-5" style="max-width: 700px;">
            IU PARFUME didirikan di atas keyakinan bahwa kualitas aroma harus dapat diakses oleh semua orang. Kami memadukan
            seni *blending* tradisional dengan inovasi modern untuk menghasilkan parfum yang tidak hanya menawan indra,
            tetapi juga tahan lama.
        </p>

        {{-- Signature/Kutipan (Simulasi) --}}
        <div class="mb-5">
            <h5 class="fw-bold mb-0" style="color: #432356;">Izzatul Ula</h5>
            <p class="small text-secondary mt-0">Founder & CEO, IU PARFUME</p>
        </div>

        {{-- Area Gambar Bertumpuk --}}
        <div class="row g-3 justify-content-center">

            {{-- Gambar Utama Besar --}}
            <div class="col-lg-6">
                {{-- Menggunakan placeholder yang relevan dengan brand parfum --}}
                <div class="rounded-3 shadow-lg overflow-hidden" style="height: 520px;">
                    <img src="{{ asset('img/Produksi1.jpeg') }}" alt="Proses Produksi Parfum"
                        class="w-100 h-100 object-fit-cover">
                </div>
            </div>

            {{-- Kolom Gambar Kecil --}}
            <div class="col-lg-4">
                <div class="d-flex flex-column gap-3">
                    {{-- Gambar 1 --}}
                    <div class="rounded-3 shadow-sm overflow-hidden" style="height: 250px; background-color: #f0f0f0;">
                        <img src="{{ asset('img/Produksi2.jpeg') }}" alt="Proses Produksi Parfum"
                            class="w-100 h-100 object-fit-cover">
                    </div>
                    {{-- Gambar 2 --}}
                    <div class="rounded-3 shadow-sm overflow-hidden" style="height: 250px; background-color: #f0f0f0;">
                        <img src="{{ asset('img/Produksi3.jpeg') }}" alt="Proses Produksi Parfum"
                            class="w-100 h-100 object-fit-cover">
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- BAGIAN 2: STATISTIK BRAND (DI BAWAH GAMBAR) --}}
    <section class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="p-3 rounded-3 shadow-lg text-center d-flex justify-content-around align-items-center flex-wrap"
                    style="background-color: #F8B400; color: #432356;">

                    {{-- Statistik 1: Tahun Pengalaman (Ganti dengan data IU PARFUME) --}}
                    <div class="p-2">
                        <h3 class="fw-bold mb-0">3+</h3>
                        <p class="small mb-0">Years Experience</p>
                    </div>

                    {{-- Statistik 2: Koleksi Aroma --}}
                    <div class="p-2">
                        <h3 class="fw-bold mb-0">150+</h3>
                        <p class="small mb-0">Aroma Collections</p>
                    </div>

                    {{-- Statistik 3: Pelanggan --}}
                    <div class="p-2">
                        <h3 class="fw-bold mb-0">50k+</h3>
                        <p class="small mb-0">Happy Customers</p>
                    </div>

                    {{-- Statistik 4: Tingkat Kepuasan --}}
                    <div class="p-2">
                        <h3 class="fw-bold mb-0">99%</h3>
                        <p class="small mb-0">Satisfaction Rate</p>
                    </div>

                </div>
            </div>
        </div>
    </section>

    {{-- BAGIAN BARU 3: KUALITAS PRODUK / VALUE PROPOSITION --}}
    <section class="container py-5">
        <div class="row align-items-center g-5">

            {{-- Gambar Kualitas (Kolom Kiri) --}}
            <div class="col-lg-6">
                <div class="rounded-3 shadow-lg overflow-hidden" style="height: 550px; background-color: #f0f0f0;">

                    {{-- GANTI DENGAN KODE <video> INI --}}
                        <video width="100%" height="100%" controls autoplay loop muted class="w-100 h-100 object-fit-cover">
                            <source src="{{ asset('img/Draft.mp4') }}" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>

                </div>
            </div>

            {{-- KOLOM KANAN: KUALITAS DAN NILAI INTI (KETERANGAN DI SAMPING VIDEO) --}}
            <div class="col-lg-6">
                {{-- Tambahkan d-flex, flex-column, dan justify-content-center --}}
                <div class="card border-0 shadow-sm p-4 d-flex flex-column justify-content-center"
                    style="height: 550px; background-color: #f0f0f0;">
                    <p class="text-dark fw-bold mb-1 d-flex align-items-center">
                        <span class="d-inline-block me-2"
                            style="width: 20px; height: 2px; background-color: #ffc107;"></span>
                        Our Product Quality
                    </p>
                    <h2 class="fw-bold mb-4" style="color: #432356;">
                        Menetapkan Standar Baru untuk Kualitas Aroma
                    </h2>
                    <p class="text-secondary mb-4">
                        Setiap botol parfum yang kami produksi adalah hasil dari riset mendalam dan penggunaan bahan-bahan
                        terbaik, memastikan pengalaman aroma yang tak tertandingi dan ketahanan yang luar biasa.
                    </p>

                    <div class="row g-4">
                        <div class="col-md-6">
                            <i class="bi bi-patch-check-fill fs-3 me-3" style="color: #F8B400;"></i>
                            <div class="d-flex align-items-start">
                                <div>
                                    <h5 class="fw-bold mb-0">Bahan Baku Alami Terbaik</h5>
                                    <p class="small text-secondary">Menggunakan esensi alami yang diimpor untuk kesempurnaan
                                        aroma.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <i class="bi bi-flower1 fs-3 me-3" style="color: #F8B400;"></i>
                            <div class="d-flex align-items-start">
                                <div>
                                    <h5 class="fw-bold mb-0">Daya Tahan Tinggi</h5>
                                    <p class="small text-secondary">Formulasi konsentrat yang menjamin aroma bertahan hingga
                                        12
                                        jam.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- BAGIAN BARU 4: MEET OUR TEAM (TIM KAMI) --}}
    <section class="container py-5">
        <div class="text-center mb-5">
            <p class="text-dark fw-bold mb-2 small d-flex align-items-center justify-content-center">
                <span class="d-inline-block me-2" style="width: 20px; height: 2px; background-color: #ffc107;"></span>
                Our Team
            </p>
            <h3 class="fw-bold" style="color: #432356;">Kenali Tim Kami</h3>
        </div>

        <div class="row g-4 justify-content-center">

            {{-- Anggota Tim 2 (Peracik Aroma/Perfumer) --}}
            <div class="col-lg-3 col-md-6 col-sm-6 text-center">
                <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
                    {{-- CONTAINER GAMBAR: Tinggi tetap 300px --}}
                    <div class="d-flex justify-content-center align-items-center" style="background-color: #f0f0f0; height: 300px;">

                        {{-- GAMBAR: Mengikuti 100% Tinggi dan Lebar Container --}}
                        <img src="{{ asset('img/Team1.png') }}" alt="Anggota Tim 1" class="w-100 h-100 object-fit-cover">

                    </div>
                    <div class="p-3">
                        <h5 class="fw-bold mb-0">M. Ikhsanul Fatwa</h5>
                        <p class="small text-warning mb-2">Founder & CEO</p>
                        <div class="d-flex justify-content-center gap-2">
                            <a href="#" class="btn btn-sm btn-outline-secondary rounded-circle"><i
                                    class="bi bi-facebook"></i></a>
                            <a href="#" class="btn btn-sm btn-outline-secondary rounded-circle"><i
                                    class="bi bi-twitter"></i></a>
                            <a href="#" class="btn btn-sm btn-outline-secondary rounded-circle"><i
                                    class="bi bi-instagram"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Anggota Tim 2 (Peracik Aroma/Perfumer) --}}
            <div class="col-lg-3 col-md-6 col-sm-6 text-center">
                <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
                    {{-- CONTAINER GAMBAR: Tinggi tetap 300px --}}
                    <div class="d-flex justify-content-center align-items-center" style="background-color: #f0f0f0; height: 300px;">

                        {{-- GAMBAR: Mengikuti 100% Tinggi dan Lebar Container --}}
                        <img src="{{ asset('img/Team2.png') }}" alt="Anggota Tim 2" class="w-100 h-100 object-fit-cover" style="shadow-sm;">

                    </div>
                    <div class="p-3">
                        <h5 class="fw-bold mb-0">Ulul Afkar Ghozin</h5>
                        <p class="small text-warning mb-2">Head Perfumer</p>
                        <div class="d-flex justify-content-center gap-2">
                            <a href="#" class="btn btn-sm btn-outline-secondary rounded-circle"><i
                                    class="bi bi-facebook"></i></a>
                            <a href="#" class="btn btn-sm btn-outline-secondary rounded-circle"><i
                                    class="bi bi-twitter"></i></a>
                            <a href="#" class="btn btn-sm btn-outline-secondary rounded-circle"><i
                                    class="bi bi-instagram"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Anggota Tim 2 (Peracik Aroma/Perfumer) --}}
            <div class="col-lg-3 col-md-6 col-sm-6 text-center">
                <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
                    {{-- CONTAINER GAMBAR: Tinggi tetap 300px --}}
                    <div class="d-flex justify-content-center align-items-center" style="background-color: #f0f0f0; height: 300px;">

                        {{-- GAMBAR: Mengikuti 100% Tinggi dan Lebar Container --}}
                        <img src="{{ asset('img/Team3.png') }}" alt="Anggota Tim 2" class="w-100 h-100 object-fit-cover" style="shadow-sm;">

                    </div>
                    <div class="p-3">
                        <h5 class="fw-bold mb-0">Solihatun Havidah</h5>
                        <p class="small text-warning mb-2">Sales Parfume</p>
                        <div class="d-flex justify-content-center gap-2">
                            <a href="#" class="btn btn-sm btn-outline-secondary rounded-circle"><i
                                    class="bi bi-facebook"></i></a>
                            <a href="#" class="btn btn-sm btn-outline-secondary rounded-circle"><i
                                    class="bi bi-twitter"></i></a>
                            <a href="#" class="btn btn-sm btn-outline-secondary rounded-circle"><i
                                    class="bi bi-instagram"></i></a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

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
                <p class="text-secondary small mb-0">Pembayaran cicilan yang aman</p>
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