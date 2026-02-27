<section class="container my-5 pt-4">

    <section class="container py-1">
        @include('partials.service_features')
    </section>

    <div class="row">

        <div class="col-lg-6 h-100 mb-4 mb-lg-0" data-aos="zoom-in-right">
            <div class="card shadow-sm border-0 h-100 card-hover"
                style="min-height: 600px; border-radius: 15px; overflow: hidden;">
                <div class="card-body p-4 d-flex align-items-start justify-content-between h-100"
                    style="background-color: #f8f9fa;">

                    <div style="z-index: 2; position: relative;">
                        <p class="mb-3 fw-semibold">
                            <span class="px-2 py-1 bg-white shadow-sm" style="border-radius: 15px;">
                                <span class="text-warning">200+</span>
                                <span class="text-dark">Items</span>
                            </span>
                        </p>
                        <h3 class="fw-bold display-6">Unisex Parfume</h3>
                        <ul class="list-unstyled mt-4 fs-5 text-secondary">
                            <li class="mb-2"><i class="bi bi-check2-circle me-2 text-warning"></i>Baccarat</li>
                            <li class="mb-2"><i class="bi bi-check2-circle me-2 text-warning"></i>Escoda Miami</li>
                            <li class="mb-2"><i class="bi bi-check2-circle me-2 text-warning"></i>Paris Siren</li>
                            <li class="mb-2"><i class="bi bi-check2-circle me-2 text-warning"></i>Orgasm</li>
                            <li class="mb-2"><i class="bi bi-check2-circle me-2 text-warning"></i>One Direction</li>
                            <li class="mb-2"><i class="bi bi-check2-circle me-2 text-warning"></i>Scarlet</li>
                        </ul>
                    </div>

                    <div class="position-absolute end-0 bottom-0 w-100 text-end" style="height: 100%; z-index: 1;">
                        <img src="img/Gucci.png" class="img-fluid d-none d-md-inline-block"
                            style="height: 90%; object-fit: contain; filter: drop-shadow(-20px 10px 20px rgba(38, 38, 38, 0.1));">

                        <img src="img/Gucci.png" class="img-fluid d-block d-md-none"
                            style="width: 90%; height: 90%; object-fit: cover; opacity: 0.3;">
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="row h-100">

                <div class="col-12 mb-4" data-aos="zoom-in-left" data-aos-delay="200">
                    <div class="card shadow-sm border-0 h-100 card-hover"
                        style="border-radius: 15px; overflow: hidden;">
                        <div class="card-body p-4 d-flex align-items-center justify-content-between"
                            style="background-color: #f8f9fa; min-height: 280px;">

                            <div>
                                <p class="mb-3 fw-semibold">
                                    <span class="px-2 py-1 bg-white shadow-sm" style="border-radius: 15px;">
                                        <span class="text-warning">200+</span>
                                        <span class="text-dark">Items</span>
                                    </span>
                                </p>
                                <h3 class="fw-bold fs-0">For Man</h3>
                                <p class="text-secondary">Koleksi maskulin terbaik.</p>
                                <ul class="list-unstyled mt-0 fs-5 text-secondary">
                                    <li class="mb-2"><i class="bi bi-check2-circle me-2 text-warning"></i>Baccarat</li>
                                    <li class="mb-2"><i class="bi bi-check2-circle me-2 text-warning"></i>Paris Siren
                                    </li>
                                    <li class="mb-2"><i class="bi bi-check2-circle me-2 text-warning"></i>Orgasm</li>
                                </ul>
                            </div>

                            <div class="flex-shrink-0">
                                <img src="img/Antonio.png" class="img-fluid"
                                    style="width: 150px; height: 200px; object-fit: contain; filter: drop-shadow(5px 5px 15px rgba(0,0,0,0.1));">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12" data-aos="zoom-in-left" data-aos-delay="400">
                    <div class="card shadow-sm border-0 h-100 card-hover"
                        style="border-radius: 15px; overflow: hidden;">
                        <div class="card-body p-4 d-flex align-items-center justify-content-between"
                            style="background-color: #f8f9fa; min-height: 280px;">

                            <div>
                                <p class="mb-3 fw-semibold">
                                    <span class="px-2 py-1 bg-white shadow-sm" style="border-radius: 15px;">
                                        <span class="text-warning">200+</span>
                                        <span class="text-dark">Items</span>
                                    </span>
                                </p>
                                <h3 class="fw-bold fs-0">For Women</h3>
                                <p class="text-secondary">Aroma elegan & memikat.</p>
                                <ul class="list-unstyled mt-0 fs-5 text-secondary">
                                    <li class="mb-2"><i class="bi bi-check2-circle me-2 text-warning"></i>Baccarat</li>
                                    <li class="mb-2"><i class="bi bi-check2-circle me-2 text-warning"></i>Paris Siren
                                    </li>
                                    <li class="mb-2"><i class="bi bi-check2-circle me-2 text-warning"></i>Orgasm</li>
                                </ul>
                            </div>

                            <div class="flex-shrink-0">
                                <img src="img/Scandal.png" class="img-fluid"
                                    style="width: 150px; height: 200px; object-fit: contain; filter: drop-shadow(5px 5px 15px rgba(0,0,0,0.1));">
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<style>
    /* Tambahan agar kartu terasa hidup saat disentuh mouse */
    .card-hover {
        transition: all 0.4s ease;
    }

    .card-hover:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1) !important;
    }
</style>