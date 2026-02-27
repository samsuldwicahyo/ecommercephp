@extends('layouts.app')

@section('content')

    {{-- HEADER PAGE --}}
    <section class="bg-light pb-4">
        <div class="container-xl">
            <div class="mb-2 pt-5">
                <h1 class="fw-bold display-4 text-center">Our Blog</h1>
                <p class="text-center small text-secondary">Home / Blog</p>
            </div>
        </div>
    </section>

    {{-- MAIN CONTENT (LIST OF ARTICLES) --}}
    <section class="container py-5">

        {{-- Row untuk Artikel Blog --}}
        <div class="row g-4">

            {{-- ARTIKEL DUMMY (ULANGI 9 KALI UNTUK MENGISI 3 BARIS) --}}
            @for ($i = 1; $i <= 9; $i++)
                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm rounded-3 overflow-hidden h-100">

                        {{-- Gambar Artikel (Placeholder) --}}
                        <div class="position-relative" style="height: 200px;">
                            <div style="background-color: #f0f0f0; height: 100%;">
                            </div>
                            {{-- Tanggal Artikel --}}
                            <span class="position-absolute top-0 start-0 m-3 px-3 py-1 small fw-bold rounded-pill text-white"
                                style="background-color: #F8B400;">
                                {{ 15 - $i }} April 2024
                            </span>
                        </div>

                        {{-- Isi Artikel --}}
                        <div class="card-body p-4 d-flex flex-column">
                            <h5 class="fw-bold mb-3" style="color: #432356;">
                                Furniture Trends 2024: What's Hot and What's Not
                            </h5>
                            <p class="small text-secondary flex-grow-1">
                                Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut
                                labore et dolore magna aliqua.
                            </p>
                            <a href="{{ route('blog.detail', ['slug' => 'artikel-ke-' . $i]) }}"
                                class="small fw-bold text-decoration-none mt-2" style="color: #432356;">
                                Read More &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            @endfor

        </div>

        {{-- Pagination (Penomoran Halaman) --}}
        <div class="d-flex justify-content-center mt-5">
            <nav>
                <ul class="pagination">
                    <li class="page-item disabled"><a class="page-link" href="#"><i class="bi bi-chevron-left"></i></a></li>
                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                    <li class="page-item disabled"><span class="page-link">...</span></li>
                    <li class="page-item"><a class="page-link" href="#">10</a></li>
                    <li class="page-item"><a class="page-link" href="#"><i class="bi bi-chevron-right"></i></a></li>
                </ul>
            </nav>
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