<section class="container my-5 py-3">
    <div class="row g-4">

        {{-- Banner 1: Afnan --}}
        <div class="col-lg-6" data-aos="fade-right">
            @php
                $bg_color = '#f7f7f7';
                $text_color = '#333';
                $flat_discount = '9 PM Rebel';
            @endphp

            <div class="card p-4 shadow-sm border-0 rounded-4 h-100 banner-hover"
                style="background-color: {{ $bg_color }}; overflow: hidden;">
                <div class="card-body d-flex flex-column-reverse flex-lg-row p-0">

                    {{-- Kiri: Teks dan Tombol --}}
                    <div class="flex-grow-1 p-3">
                        <p class="mb-2 fw-bold" style="color: {{ $text_color }};" data-aos="fade-up" data-aos-delay="200">
                            {{ $flat_discount }}
                        </p>
                        <h3 class="display-4 fw-bold mb-3" style="color: {{ $text_color }}; line-height: 1.1;" data-aos="fade-up" data-aos-delay="300">
                            Parfum Pria Terbaru
                        </h3>
                        <p class="text-secondary mb-4" style="color: {{ $text_color }} !important;" data-aos="fade-up"

data-aos-delay="400">
                            Aroma ini, dengan profilnya yang segar dan maskulin, sangat ideal untuk dipakai sehari-hari.
                        </p>
                        <a href="{{ route('shop.index') }}" class="btn btn-primary btn-lg btn-animate"
                            style="background-color:#432356; border-color:#432356; border-radius:26.5px; font-weight:600;">
                            Belanja Sekarang
                        </a>
                    </div>

                    {{-- Kanan: Area Gambar --}}
                    <div class="flex-shrink-0 position-relative d-flex justify-content-center align-items-center mb-3 mb-lg-0"
                        style="width: 100%; height: 250px; overflow: visible; max-width: 250px; margin: 0 auto;"
                        data-aos="zoom-in" data-aos-delay="500">

                        {{-- Gambar Desktop --}}
                        <img src="{{ asset('img/Afnan.png') }}" alt="Perfume Bottle"
                            class="img-fluid position-absolute d-none d-lg-block img-animate" 
                            style="object-fit: contain; height: 120%; top: 50%; left: 50%; transform: translate(-50%, -25%); filter: drop-shadow(0px 10px 5px rgba(0, 0, 0, 0.4));">

                        {{-- Gambar Mobile --}}
                        <img src="{{ asset('img/Afnan.png') }}" alt="Perfume Bottle" 
                            class="img-fluid d-lg-none"
                            style="object-fit: contain; max-height: 100%; width: auto; filter: drop-shadow(0px 15px 10px rgba(0, 0, 0, 0.4));">
                    </div>
                </div>
            </div>
        </div>

        {{-- Banner 2: Escada --}}
        <div class="col-lg-6" data-aos="fade-left">
            @php
                $bg_color = '#ffb833';
                $text_color = '#333';
                $flat_discount = 'Escada Miami';
            @endphp

            <div class="card p-4 shadow-sm border-0 rounded-4 h-100 banner-hover"
                style="background-color: {{ $bg_color }}; overflow: hidden;">
                <div class="card-body d-flex flex-column-reverse flex-lg-row p-0">

                    <div class="flex-grow-1 p-3">
                        <p class="mb-2 fw-bold" style="color: {{ $text_color }};" data-aos="fade-up" data-aos-delay="200">
                            {{ $flat_discount }}
                        </p>
                        <h3 class="display-4 fw-bold mb-3" style="color: {{ $text_color }}; line-height: 1.1;" data-aos="fade-up" data-aos-delay="300">
                            Edisi Eksklusif Wanita
                        </h3>
                        <p class="text-secondary mb-4" style="color: {{ $text_color }} !important;" data-aos="fade-up"

data-aos-delay="400">
                            Temukan keanggunan dalam setiap semprotan dengan koleksi terbaru kami.
                        </p>
                        <a href="{{ route('shop.index') }}" class="btn btn-primary btn-lg btn-animate"
                            style="background-color:#432356; border-color:#432356; border-radius:26.5px; font-weight:600;">
                            Belanja Sekarang
                        </a>
                    </div>

                    <div class="flex-shrink-0 position-relative d-flex justify-content-center align-items-center mb-3 mb-lg-0"
                        style="width: 100%; height: 250px; overflow: visible; max-width: 250px; margin: 0 auto;"
                        data-aos="zoom-in" data-aos-delay="500">

                        {{-- Gambar Desktop --}}
                        <img src="{{ asset('img/EMI-removebg-preview.png') }}" alt="Perfume Bottle"
                            class="img-fluid position-absolute d-none d-lg-block img-animate" 
                            style="object-fit: contain; height: 120%; top: 50%; left: 50%; transform: translate(-50%, -25%); filter: drop-shadow(0px 10px 5px rgba(0, 0, 0, 0.4));">

                        {{-- Gambar Mobile --}}
                        <img src="{{ asset('img/EMI-removebg-preview.png') }}" alt="Perfume Bottle" 
                            class="img-fluid d-lg-none"
                            style="object-fit: contain; max-height: 100%; width: auto; filter: drop-shadow(0px 15px 10px rgba(0, 0, 0, 0.4));">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .banner-hover {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .banner-hover:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1) !important;
    }

    /* Memisahkan transform translate (posisi) dan scale (hover) */
    .banner-hover:hover .img-animate {
        /* Tetap menjaga translate -50% agar tetap di tengah saat di-scale */
        transform: translate(-50%, -25%) scale(1.08) rotate(-2deg) !important;
        transition: transform 0.5s ease;
    }

    .btn-animate {
        transition: all 0.3s ease;
    }

    .btn-animate:hover {
        background-color: #5a3070 !important;
        transform: scale(1.05);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    }
</style>