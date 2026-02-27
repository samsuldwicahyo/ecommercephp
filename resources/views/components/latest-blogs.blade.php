<section class="container my-5 py-5">

    {{-- Header Section (Menggunakan Flexbox untuk menata Judul dan Tombol) --}}
    <div class="d-flex justify-content-between align-items-center mb-5 flex-column flex-md-row">

        <div class="col-lg-6 mb-4 mb-lg-0">
            <p class="text-dark fw-bold mb-1 d-flex align-items-center">
                <span class="d-inline-block me-2" style="width: 20px; height: 2px; background-color: #ffc107;"></span>
                Today Deals
            </p>
            <h2 class="display-5 fw-bold">Our Latest<span span style="color: #432356;">
                    New & Blogs
                </span>
            </h2>
        </div>

        {{-- Tombol View All Blogs --}}
        <button class="btn btn-lg text-white fw-bold rounded-pill px-5 py-3"
            style="background-color: #432356; border: none;">
            <a class="nav-link" href="{{ url('/blog') }}">View All Blog</a>
        </button>
    </div>

    {{-- Blog Grid --}}
    <div class="row g-4 justify-content-center">

        {{-- CARD BLOG 1 --}}
        <div class="col-lg-4 col-md-6">
            <div class="card border-0 rounded-4 overflow-hidden h-100 shadow-sm">

                {{-- Area Gambar --}}
                <div class="position-relative">
                    {{-- Placeholder Gambar Blog --}}
                    <img src="img/about photo.png" alt="Blog Image" class="card-img-top"
                        style="height: 250px; object-fit: cover;">

                    {{-- Badge Tanggal --}}
                    <div class="position-absolute bottom-0 start-0 m-3 p-2 rounded-3 text-white fw-bold"
                        style="background-color: #ffc107;">
                        15 Desember 2025
                    </div>
                </div>

                {{-- Detail Blog --}}
                <div class="card-body p-4">

                    {{-- Judul Blog --}}
                    <h5 class="fw-bold mb-3" style="font-size: 1.5rem;">
                        Trend Parfume 2025: Parfum Cewek Terenak
                    </h5>

                    {{-- Deskripsi Singkat --}}
                    <p class="small text-secondary mb-3">
                        Parfum cewek pilihan sempurna untuk setiap momen spesial.
                    </p>

                    {{-- Link Read More --}}
                    <a href="#" class="text-dark fw-bold text-decoration-none d-flex align-items-center">
                        Read More <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>

        {{-- CARD BLOG 2 --}}
        <div class="col-lg-4 col-md-6">
            <div class="card border-0 rounded-4 overflow-hidden h-100 shadow-sm">

                {{-- Area Gambar --}}
                <div class="position-relative">
                    {{-- Placeholder Gambar Blog --}}
                    <img src="img/POSTER EXPO.png" alt="Blog Image" class="card-img-top"
                        style="height: 250px; object-fit: cover;">

                    {{-- Badge Tanggal --}}
                    <div class="position-absolute bottom-0 start-0 m-3 p-2 rounded-3 text-white fw-bold"
                        style="background-color: #ffc107;">
                        15 Desember 2025
                    </div>
                </div>

                {{-- Detail Blog --}}
                <div class="card-body p-4">

                    {{-- Judul Blog --}}
                    <h5 class="fw-bold mb-3" style="font-size: 1.5rem;">
                        Trend Parfume 2025: Parfum Cewek Terenak
                    </h5>

                    {{-- Deskripsi Singkat --}}
                    <p class="small text-secondary mb-3">
                        Parfum cewek pilihan sempurna untuk setiap momen spesial.
                    </p>

                    {{-- Link Read More --}}
                    <a href="#" class="text-dark fw-bold text-decoration-none d-flex align-items-center">
                        Read More <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>

        {{-- CARD BLOG 3 --}}
        <div class="col-lg-4 col-md-6">
            <div class="card border-0 rounded-4 overflow-hidden h-100 shadow-sm">

                {{-- Area Gambar --}}
                <div class="position-relative">
                    {{-- Placeholder Gambar Blog --}}
                    <img src="img/about photo.png" alt="Blog Image" class="card-img-top"
                        style="height: 250px; object-fit: cover;">

                    {{-- Badge Tanggal --}}
                    <div class="position-absolute bottom-0 start-0 m-3 p-2 rounded-3 text-white fw-bold"
                        style="background-color: #ffc107;">
                        15 Desember 2025
                    </div>
                </div>

                {{-- Detail Blog --}}
                <div class="card-body p-4">

                    {{-- Judul Blog --}}
                    <h5 class="fw-bold mb-3" style="font-size: 1.5rem;">
                        Trend Parfume 2025: Parfum Cewek Terenak
                    </h5>

                    {{-- Deskripsi Singkat --}}
                    <p class="small text-secondary mb-3">
                        Parfum cewek pilihan sempurna untuk setiap momen spesial.
                    </p>

                    {{-- Link Read More --}}
                    <a href="#" class="text-dark fw-bold text-decoration-none d-flex align-items-center">
                        Read More <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>

    </div>
</section>