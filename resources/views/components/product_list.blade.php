@forelse($products as $product)
    @php
        $images = is_array($product->images) ? $product->images : json_decode($product->images ?? '[]', true);
        $firstImage = !empty($images) ? $images[0] : 'default-product.png';
    @endphp

    <div class="card border-0 flex-shrink-0 bg-transparent" style="width: 350px; min-width: 350px;">
        <div class="position-relative bg-light rounded-4 overflow-hidden p-3 d-flex align-items-center justify-content-center"
            style="height: 300px;">
            <a href="{{ route('product.detail', $product->slug) }}"
                class="w-100 h-100 d-flex align-items-center justify-content-center">
                <img src="{{ asset('storage/' . $firstImage) }}" alt="{{ $product->name }}" class="img-fluid"
                    style="max-height: 280px; object-fit: contain;">
            </a>
        </div>
        <div class="card-body p-0 pt-3">
            <small class="text-secondary d-block text-capitalize mb-1" style="font-size: 0.8rem; letter-spacing: 0.3px;">
                {{ $product->category ?? 'Perfume' }}
            </small>
            <h5 class="fw-bold mb-1">
                <a href="{{ route('product.detail', $product->slug) }}"
                    class="text-decoration-none text-dark">{{ $product->name }}</a>
            </h5>
            <div class="d-flex align-items-center mb-0">
                <div class="d-flex align-items-center mb-2">
                    <i class="bi bi-star-fill text-warning me-1"></i>
                    <span class="text-dark fw-bold">
                        {{ number_format($product->reviews_avg_rating ?? 0, 1) }}
                    </span>
                </div>
            </div>
            <div class="fw-bold text-dark fs-5">Rp {{ number_format($product->base_price, 0, ',', '.') }}</div>
        </div>
    </div>
@empty
    <div class="text-center w-100 py-5">
        <p class="text-muted">Produk tidak ditemukan.</p>
    </div>
@endforelse