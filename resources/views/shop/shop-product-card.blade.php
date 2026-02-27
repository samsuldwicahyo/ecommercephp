<a href="{{ route('product.detail', $product->slug) }}"
    class="text-decoration-none text-dark d-block mb-4 product-card">
    <div class="d-flex flex-column h-100 w-100">

        {{-- Card Image Container --}}
        <div class="card-img-container position-relative overflow-hidden mb-2"
            style="aspect-ratio: 1/1; background: #f8f9fa; border-radius: 12px; transition: all 0.3s ease;">

            {{-- Badge Sale --}}
            <!-- @if(!empty($product->discount_price))
                <span class="badge position-absolute top-0 start-0 m-3 text-white px-3 py-2 rounded-pill fw-bold"
                      style="background-color: #432356; z-index: 2; font-size: 0.7rem;">
                    Sale
                </span>
            @endif -->

            {{-- Image --}}
            @php
                $images = is_array($product->images) ? $product->images : json_decode($product->images ?? '[]', true);
                $firstImage = $images[0] ?? 'default.png';
            @endphp

            <div class="d-flex justify-content-center align-items-center h-100 p-3" style="background-color: #f7f7f7;">
                <img src="{{ asset('storage/' . $firstImage) }}"
                    onerror="this.src='https://via.placeholder.com/300x300?text=No+Image'" alt="{{ $product->name }}"
                    class="img-fluid product-image"
                    style="max-height: 100%; object-fit: contain; transition: transform 0.5s ease;">
            </div>

            {{-- Countdown Timer --}}
            @if(isset($showCountdown) && $showCountdown)
                <div class="position-absolute start-50 translate-middle-x d-flex align-items-center justify-content-around text-dark fw-bold shadow-sm rounded-3 p-2"
                    style="background-color: #ffc107; width: 85%; bottom: 15px; z-index: 4;">
                    <div class="text-center">
                        <div class="lh-1 small">05</div><small style="font-size: 0.5rem;">Days</small>
                    </div>
                    <span>:</span>
                    <div class="text-center">
                        <div class="lh-1 small">12</div><small style="font-size: 0.5rem;">Hours</small>
                    </div>
                    <span>:</span>
                    <div class="text-center">
                        <div class="lh-1 small">30</div><small style="font-size: 0.5rem;">Mins</small>
                    </div>
                    <span>:</span>
                    <div class="text-center">
                        <div class="lh-1 small">25</div><small style="font-size: 0.5rem;">Sec</small>
                    </div>
                </div>
            @endif
        </div>

        {{-- Info Produk --}}
        <div class="px-1 mt-1">
            <small class="text-secondary d-block text-capitalize mb-1"
                style="font-size: 0.8rem; letter-spacing: 0.3px;">
                {{ $product->category ?? 'Perfume' }}
            </small>

            <h6 class="fw-bold mb-1 text-dark text-truncate" style="font-size: 0.9rem; line-height: 1.2;">
                {{ $product->name }}
            </h6>

            <div class="fw-bolder" style="font-size: 1rem; color: #432356;">
                {{-- Langsung tampilkan base_price tanpa mengecek discount_price --}}
                Rp {{ number_format($product->base_price, 0, ',', '.') }}
            </div>
        </div>

    </div>
</a>

<style>
    .product-card {
        transition: all 0.3s ease;
    }

    /* Efek Bayangan saat Diam */
    .product-card .card-img-container {
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.03);
    }

    /* Efek Hover: Bayangan Menguat & Gambar Sedikit Zoom */
    .product-card:hover .card-img-container {
        box-shadow: 0 10px 20px rgba(67, 35, 86, 0.12);
        /* Bayangan soft ungu */
        transform: translateY(-5px);
    }

    .product-card:hover .product-image {
        transform: scale(1.08);
    }
</style>