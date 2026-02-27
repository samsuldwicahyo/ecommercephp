<style>
    /* Animasi Hover untuk Kartu */
    .card-hover-effect {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card-hover-effect:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1) !important;
    }

    /* Animasi Hover untuk Gambar di dalam Kartu */
    .img-zoom-container img {
        transition: transform 0.5s ease;
    }

    .card-hover-effect:hover .img-zoom-container img {
        transform: scale(1.1);
    }

    /* Animasi Button */
    .btn-animate {
        transition: all 0.3s ease;
    }

    .btn-animate:hover {
        letter-spacing: 1px;
        opacity: 0.9;
    }
</style>

<section class="container my-5 py-md-5">
    <div class="row align-items-center">

        <div class="col-lg-6 mb-4 mb-lg-0" data-aos="fade-right">
            <div class="p-3 bg-light-subtle d-inline-block mb-3" style="border:1px solid #ddd; border-radius: 100px;">
                <i class="bi bi-shop me-2 text-danger"></i> The Best Online Parfume Store
            </div>

            <h1 class="display-3 fw-bold" style="color: #333;">
                Wangi eksklusif dari<span style="color:#432356;"> komposisi aroma terbaik.</span>.
            </h1>

            <p class="lead text-secondary mt-4 mb-4 fs-5 fw-normal">
                Parfum kami adalah pilihan sempurna untuk setiap momen spesial Anda. Jelajahi koleksi parfum favorit
                pelanggan kami.
            </p>

            <div class="d-flex gap-5 mt-4">
                <a href="{{ route('shop.index') }}" class="btn btn-primary btn-lg btn-animate"
                    style="background-color:#432356; border-color:#6a0dad; border-radius:26.5px; font-weight:600;">
                    Beli Sekarang
                </a>

                <a href="{{ route('shop.index') }}" class="btn btn-link p-0 btn-animate"
                    style="text-decoration: underline; color:#333; font-weight:600;">
                    Lihat Semua Produk
                </a>
            </div>

            <div class="d-flex align-items-center mt-5" data-aos="fade-up" data-aos-delay="200">
                <div class="me-3">
                    <i class="bi bi-star-fill text-warning"></i>
                    <i class="bi bi-star-fill text-warning"></i>
                    <i class="bi bi-star-fill text-warning"></i>
                    <i class="bi bi-star-fill text-warning"></i>
                    <i class="bi bi-star-half text-warning"></i>
                </div>
                <div>
                    <h4 class="mb-0 fs-6">4.9 Ratings +</h4>
                    <small class="text-secondary">Trusted by 50K+ Customers</small>
                </div>
            </div>
        </div>

        <div class="col-lg-6 position-relative overflow-hidden" data-aos="fade-left" data-aos-delay="400">
            {{-- Wrapper Scrollbar --}}
            <div class="d-flex flex-nowrap overflow-auto py-3"
                style="scroll-snap-type: x mandatory; gap: 1.5rem; scrollbar-width: none; -ms-overflow-style: none;">
                {{-- Gaya CSS agar scrollbar tidak terlihat di Chrome/Safari --}}
                <style>
                    .d-flex::-webkit-scrollbar {
                        display: none;
                    }
                </style>

                {{-- Batasi hanya 4 produk menggunakan slice(0, 4) --}}
                @foreach($products->slice(0, 4) as $product)
                    @php
                        $images = is_array($product->images) ? $product->images : json_decode($product->images ?? '[]', true);
                        $firstImage = !empty($images) ? $images[0] : 'default-product.png';
                    @endphp

                    <div class="card shadow-sm flex-shrink-0 card-hover-effect"
                        style="width: 350px; border-radius: 16px; scroll-snap-align: start; border:none;">

                        {{-- Area Gambar --}}
                        <div class="img-zoom-container"
                            style="background-color: #432356; height: 350px; border-radius: 16px 16px 0 0; overflow: hidden; position: relative;">
                            <a href="{{ route('product.detail', $product->slug) }}">
                                <img src="{{ asset('storage/' . $firstImage) }}" alt="{{ $product->name }}"
                                    class="img-fluid"
                                    style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: contain;">
                            </a>
                        </div>

                        {{-- Detail Produk --}}
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h4 class="fw-bold mb-2 text-dark"
                                        style="font-size: 1.1rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 220px;">
                                        {{ $product->name }}
                                    </h4>

                                    {{-- Badge Stok --}}
                                    <span
                                        class="badge rounded-pill py-2 px-3 {{ $product->stock > 0 ? '' : 'bg-secondary' }}"
                                        style="{{ $product->stock > 0 ? 'background-color: #432356;' : '' }} text-white; font-size: 0.75rem;">
                                        @if($product->stock > 10)
                                            <i class="bi bi-check-circle-fill me-1"></i> Tersedia
                                        @elseif($product->stock > 0)
                                            <i class="bi bi-exclamation-triangle-fill me-1"></i> Stok Menipis
                                        @else
                                            <i class="bi bi-x-circle-fill me-1"></i> Habis
                                        @endif
                                    </span>
                                </div>

                                {{-- Tombol Detail --}}
                                <a href="{{ route('product.detail', $product->slug) }}"
                                    class="btn d-flex justify-content-center align-items-center btn-animate"
                                    style="background-color: #432356; color: #fff; width: 40px; height: 40px; border-radius: 50%;">
                                    <i class="bi-arrow-up-right" style="font-size: 1rem;"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>