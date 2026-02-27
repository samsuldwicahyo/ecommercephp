@extends('layouts.app')

@section('content')

    {{-- HEADER PAGE --}}
    <section class="bg-light pb-3 shadow-sm">
        <div class="container-fluid">
            <div class="mb-2 pt-4">
                <h1 class="fw-bold display-4 text-center">Shop</h1>
                <p class="text-center small text-secondary">Home / Shop</p>
            </div>
        </div>
    </section>
    
    <section class="container py-4">
        <div class="row g-5">

            {{-- KOLOM KIRI: FILTER SIDEBAR --}}
            <div class="col-lg-3 d-none d-lg-block">
                <h5 class="fw-bold mb-4">Filter Options</h5>

                <form action="{{ route('shop.index') }}" method="GET" id="shopFilterForm">
                    
                    {{-- 1. Category --}}
                    <div class="mb-4 pb-3 border-bottom">
                        <h6 class="fw-bold mb-3">Category</h6>
                        @foreach(['For Women', 'For Man', 'Unisex'] as $cat)
                            <div class="form-check mb-2">
                                <input class="form-check-input filter-input" type="checkbox" name="category[]" 
                                    value="{{ $cat }}" id="cat{{ $loop->index }}"
                                    {{ in_array($cat, (array)request('category')) ? 'checked' : '' }}>
                                <label class="form-check-label small" for="cat{{ $loop->index }}">{{ $cat }}</label>
                            </div>
                        @endforeach
                    </div>

                    {{-- 2. Price Range --}}
                    <div class="mb-4 pb-3 border-bottom">
                        <h6 class="fw-bold mb-3">Price Range</h6>
                        <div class="px-2">
                            <input type="range" class="form-range filter-input" name="min_price" 
                                min="0" max="500000" step="10000" id="priceRange" 
                                value="{{ request('min_price', 0) }}">
                            <div class="d-flex justify-content-between small mt-2">
                                <span>Rp 0</span>
                                <span class="fw-bold text-primary" id="priceLabel">
                                    Rp {{ number_format(request('min_price', 0), 0, ',', '.') }}
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- 3. Ukuran Botol --}}
                    <div class="mb-4 pb-3 border-bottom">
                        <h6 class="fw-bold mb-3">Ukuran Botol</h6>
                        @foreach(['30ml', '50ml', '100ml'] as $size)
                            <div class="form-check mb-2">
                                <input class="form-check-input filter-input" type="checkbox" name="size[]" 
                                    value="{{ $size }}" id="size{{ $size }}"
                                    {{ in_array($size, (array)request('size')) ? 'checked' : '' }}>
                                <label class="form-check-label small" for="size{{ $size }}">{{ $size }}</label>
                            </div>
                        @endforeach
                    </div>

                    {{-- 4. Availability --}}
                    <div class="mb-4 pb-3 border-bottom">
                        <h6 class="fw-bold mb-3">Availability</h6>
                        <div class="form-check mb-2">
                            <input class="form-check-input filter-input" type="radio" name="stock" value="in_stock" id="stockIn"
                                {{ request('stock') == 'in_stock' ? 'checked' : '' }}>
                            <label class="form-check-label small" for="stockIn">In Stock</label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input filter-input" type="radio" name="stock" value="out_of_stock" id="stockOut"
                                {{ request('stock') == 'out_of_stock' ? 'checked' : '' }}>
                            <label class="form-check-label small" for="stockOut">Out of Stock</label>
                        </div>
                    </div>

                    <div class="d-grid gap-2 mt-4">
                        <button type="submit" class="btn btn-primary btn-sm rounded-pill py-2 fw-bold">Apply Filters</button>
                        <a href="{{ route('shop.index') }}" class="btn btn-outline-danger btn-sm rounded-pill py-2">Clear All</a>
                    </div>
                </form>
            </div>

            {{-- KOLOM KANAN: AREA PRODUK --}}
            <div class="col-lg-9">

                {{-- Toolbar Atas --}}
                <div class="d-flex justify-content-between align-items-center mb-4 small">
                    <p class="mb-0 text-secondary">
                        Showing {{ $products->firstItem() ?? 0 }}-{{ $products->lastItem() ?? 0 }} of {{ $products->total() }} results
                    </p>
                    <div class="d-flex align-items-center">
                        <span class="me-2">Sort by:</span>
                        <select class="form-select form-select-sm filter-input-sort" name="sort" form="shopFilterForm" style="width: 160px;" onchange="document.getElementById('shopFilterForm').submit()">
                            <option value="default" {{ request('sort') == 'default' ? 'selected' : '' }}>Default Sorting</option>
                            <option value="low_high" {{ request('sort') == 'low_high' ? 'selected' : '' }}>Price: Low to High</option>
                            <option value="high_low" {{ request('sort') == 'high_low' ? 'selected' : '' }}>Price: High to Low</option>
                            <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Latest</option>
                        </select>
                    </div>
                </div>

                {{-- Active Filter Badges --}}
                @if(request()->anyFilled(['category', 'min_price', 'size', 'stock']))
                    <div class="mb-4 d-flex flex-wrap gap-2 small align-items-center">
                        <span class="me-1 fw-bold">Active Filter:</span>
                        
                        @if(request('min_price') > 0)
                            <span class="badge rounded-pill bg-warning text-dark px-3 py-2">
                                Price: Rp {{ number_format(request('min_price')) }} <i class="bi bi-x ms-1"></i>
                            </span>
                        @endif

                        @foreach((array)request('category') as $c)
                            <span class="badge rounded-pill bg-warning text-dark px-3 py-2">
                                {{ $c }} <i class="bi bi-x ms-1"></i>
                            </span>
                        @endforeach

                        <a href="{{ route('shop.index') }}" class="text-danger fw-bold text-decoration-none ms-2">Clear All</a>
                    </div>
                @endif

                {{-- Grid Produk --}}
                <div class="row g-3 g-md-4">
                    @forelse ($products as $product)
                        <div class="col-6 col-md-4 col-lg-4 col-xl-3">
                            @include('shop.shop-product-card', ['product' => $product])
                        </div>
                    @empty
                        <div class="col-12 text-center py-5">
                            <div class="mb-3">
                                <i class="bi bi-search text-muted" style="font-size: 3rem;"></i>
                            </div>
                            <p class="text-muted">Tidak ada produk ditemukan sesuai filter.</p>
                            <a href="{{ route('shop.index') }}" class="btn btn-outline-primary btn-sm rounded-pill px-4">Reset Filter</a>
                        </div>
                    @endforelse
                </div>

                {{-- Pagination --}}
                <div class="d-flex justify-content-center mt-5">
                    {{ $products->appends(request()->query())->links() }}
                </div>

            </div>
        </div>
    </section>

@endsection

@push('scripts')
<script>
    // Auto-submit saat input filter berubah
    document.querySelectorAll('.filter-input').forEach(input => {
        input.addEventListener('change', function() {
            document.getElementById('shopFilterForm').submit();
        });
    });

    // Update label harga saat slider digeser secara real-time
    const priceRange = document.getElementById('priceRange');
    const priceLabel = document.getElementById('priceLabel');
    
    if(priceRange) {
        priceRange.addEventListener('input', function() {
            const val = parseInt(this.value).toLocaleString('id-ID');
            priceLabel.textContent = 'Rp ' + val;
        });
    }
</script>
@endpush