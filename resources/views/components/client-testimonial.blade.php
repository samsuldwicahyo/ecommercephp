<section class="container my-5 py-5">

    {{-- Header Section --}}
    <div class="text-center mb-5" data-aos="fade-down">
        <p class="text-dark fw-bold mb-1 small d-flex align-items-center justify-content-center">
            <span class="d-inline-block me-2" style="width: 20px; height: 2px; background-color: #ffc107;"></span>
            Testimoni
        </p>
        <h2 class="fw-bold display-5">Apa Kata Klien Kami</h2>
    </div>

    {{-- Testimonial Grid --}}
    <div class="row g-4 justify-content-center">

        {{-- CARD TESTIMONIAL 1 --}}
        <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
            <div class="card p-4 shadow-sm border-0 rounded-4 testimonial-card" style="background-color: #f7f7f7;">
                <div class="card-body p-0">

                    {{-- Header Testimonial --}}
                    <div class="d-flex align-items-start mb-4">

                        {{-- Foto Profil --}}
                        <div class="flex-shrink-0 me-3 position-relative avatar-container" style="width: 70px; height: 70px;">
                            <div class="rounded-circle d-flex justify-content-center align-items-center h-100 w-100"
                                style="background-color: #432356;">
                                <img src="img/kucing.jpg" alt="Client Photo" class="img-fluid rounded-circle"
                                    style="width: 60px; height: 60px; object-fit: cover; border: 2px solid white;">
                            </div>
                        </div>

                        {{-- Detail Klien --}}
                        <div class="flex-grow-1 pt-2">
                            <h6 class="mb-0 fw-bold">Alex Johnson</h6>
                            <p class="small text-secondary mb-1">Fragrance Enthusiast</p>

                            {{-- Rating Bintang --}}
                            <div class="text-warning fs-6">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-half"></i>
                            </div>
                        </div>

                        {{-- Ikon Kutipan --}}
                        <div class="flex-shrink-0 ms-auto quote-icon">
                            <i class="bi bi-quote fs-1" style="color: #432356; opacity: 0.3;"></i>
                        </div>
                    </div>

                    {{-- Kutipan Testimonial --}}
                    <p class="text-dark fst-italic">
                        "Parfum ini adalah pilihan sempurna untuk setiap momen spesial aku. Banyak koleksi parfum favoritku di sini yang aromanya sangat tahan lama."
                    </p>

                </div>
            </div>
        </div>

        {{-- CARD TESTIMONIAL 2 --}}
        <div class="col-lg-6" data-aos="fade-up" data-aos-delay="300">
            <div class="card p-4 shadow-sm border-0 rounded-4 testimonial-card" style="background-color: #f7f7f7;">
                <div class="card-body p-0">

                    <div class="d-flex align-items-start mb-4">
                        <div class="flex-shrink-0 me-3 position-relative avatar-container" style="width: 70px; height: 70px;">
                            <div class="rounded-circle d-flex justify-content-center align-items-center h-100 w-100"
                                style="background-color: #432356;">
                                <img src="img/kucing.jpg" alt="Client Photo" class="img-fluid rounded-circle"
                                    style="width: 60px; height: 60px; object-fit: cover; border: 2px solid white;">
                            </div>
                        </div>

                        <div class="flex-grow-1 pt-2">
                            <h6 class="mb-0 fw-bold">Sarah Miller</h6>
                            <p class="small text-secondary mb-1">Lifestyle Blogger</p>

                            <div class="text-warning fs-6">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                            </div>
                        </div>

                        <div class="flex-shrink-0 ms-auto quote-icon">
                            <i class="bi bi-quote fs-1" style="color: #432356; opacity: 0.3;"></i>
                        </div>
                    </div>

                    <p class="text-dark fst-italic">
                        "Pelayanan sangat cepat dan barang sampai dengan aman. Aroma yang direkomendasikan benar-benar pas dengan kepribadian saya!"
                    </p>

                </div>
            </div>
        </div>

    </div>
</section>

<style>
    /* Efek Interaktif pada Kartu Testimoni */
    .testimonial-card {
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    
    .testimonial-card:hover {
        transform: translateY(-10px);
        background-color: #ffffff !important;
        box-shadow: 0 15px 35px rgba(0,0,0,0.1) !important;
    }

    /* Animasi pada Foto Profil saat Hover */
    .testimonial-card:hover .avatar-container {
        transform: scale(1.1) rotate(5deg);
        transition: transform 0.3s ease;
    }

    /* Animasi pada Ikon Kutipan */
    .quote-icon {
        transition: transform 0.4s ease;
    }
    
    .testimonial-card:hover .quote-icon {
        transform: scale(1.2) rotate(-10deg);
        color: #ffc107 !important;
    }
</style>