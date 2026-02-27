<section class="my-0 py-5" style="background-color: #f7f7f7; overflow: hidden;">
    <div class="container text-center py-5">

        {{-- Header Section --}}
        <div class="mb-4" data-aos="zoom-in" data-aos-duration="1000">
            <p class="text-dark fw-bold mb-1 small d-flex align-items-center justify-content-center">
                <span class="d-inline-block me-2" style="width: 20px; height: 2px; background-color: #ffc107;"></span>
                Our Newsletter
            </p>
            <h1 class="display-4 fw-bold mb-3" style="color: #333;">
                Berlangganan buletin kami untuk Mendapatkan <br class="d-none d-lg-block">
                <span style="color:#432356;" data-aos="fade-up" data-aos-delay="400">Pembaruan Koleksi Terbaru Kami</span>.
            </h1>
            <p class="text-secondary small" data-aos="fade-up" data-aos-delay="600">
                Get 20% off on your first order just by subscribing to our newsletter.
            </p>
        </div>

        {{-- Subscription Form --}}
        <div class="row justify-content-center" data-aos="fade-up" data-aos-delay="800">
            <div class="col-lg-7 col-md-10">
                <form class="d-flex justify-content-center flex-column flex-sm-row newsletter-form">

                    {{-- Input Field --}}
                    <div class="input-group mb-3 mb-sm-0 me-sm-3 rounded-pill overflow-hidden shadow-sm input-container"
                        style="max-width: 400px; height: 50px; margin: 0 auto;">
                        <span class="input-group-text border-0 bg-white ps-4" id="basic-addon1" style="color: #432356;">
                            <i class="bi bi-envelope-fill"></i>
                        </span>
                        <input type="email" class="form-control border-0 py-3" placeholder="Enter Email Address"
                            aria-label="Email" aria-describedby="basic-addon1" style="box-shadow: none;">
                    </div>

                    {{-- Subscribe Button --}}
                    <button class="btn btn-subscribe text-white px-5 py-2 fw-bold shadow-sm" type="submit"
                        style="background-color: #ffc107; height: 50px; min-width: 160px; border-radius: 30px; border: none; transition: all 0.3s ease;">
                        Subscribe
                    </button>
                </form>
            </div>
        </div>

    </div>
</section>

<style>
    /* Efek Fokus pada Input Group */
    .input-container {
        transition: all 0.3s ease;
        border: 1px solid transparent;
    }
    
    .input-container:focus-within {
        transform: scale(1.02);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
        border: 1px solid #432356;
    }

    /* Animasi Tombol Subscribe */
    .btn-subscribe {
        position: relative;
        z-index: 1;
    }

    .btn-subscribe:hover {
        background-color: #432356 !important;
        transform: translateY(-3px);
        box-shadow: 0 8px 15px rgba(67, 35, 86, 0.3) !important;
    }

    /* Efek Pulse lembut agar user tertarik klik */
    @keyframes pulse-gold {
        0% { box-shadow: 0 0 0 0 rgba(255, 193, 7, 0.4); }
        70% { box-shadow: 0 0 0 15px rgba(255, 193, 7, 0); }
        100% { box-shadow: 0 0 0 0 rgba(255, 193, 7, 0); }
    }

    .btn-subscribe {
        animation: pulse-gold 2s infinite;
    }
    
    .btn-subscribe:hover {
        animation: none;
    }
</style>