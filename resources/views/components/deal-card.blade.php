<div class="container-fluid px-3 px-md-4">
    <div class="d-flex overflow-auto gap-3 pb-4 custom-scroll"
        style="scroll-behavior: smooth; -webkit-overflow-scrolling: touch;">

        @foreach($products as $product)
            {{-- Lebar card dipatenkan di 500px agar di HP tetap lebar dan harus di-scroll --}}
            <div class="flex-shrink-0" style="width: 700px; scroll-snap-align: start;">
                <div class="card p-3 shadow-sm border-1 rounded-4 h-100">

                    {{-- d-flex tetap menyamping (row) tanpa perubahan di mobile --}}
                    <div class="d-flex align-items-center h-100">

                        @php
                            $images = is_array($product->images) ? $product->images : json_decode($product->images ?? '[]', true);
                            $firstImage = !empty($images) ? $images[0] : 'default-product.png';
                            $hasDiscount = $product->discount_price && $product->discount_price < $product->base_price;
                        @endphp

                        {{-- Kiri: Area Gambar - Ukuran DIPATENKAN 200px --}}
                        <div class="bg-light rounded-4 overflow-hidden d-flex justify-content-center align-items-center"
                            style="width: 350px; min-width: 350px; height: 350px; flex-shrink: 0;">

                            <img src="{{ asset('storage/' . $firstImage) }}" alt="{{ $product->name }}" class="img-fluid"
                                style="max-height: 85%; object-fit: contain; filter: drop-shadow(4px 6px 4px rgba(0, 0, 0, 0.2));">
                        </div>

                        {{-- Kanan: Detail Produk - Sisa ruang digunakan sepenuhnya --}}
                        <div class="ms-4 d-flex flex-column justify-content-center" style="min-width: 0; flex: 1;">
                            <div>
                                <small class="text-secondary d-block mb-1" style="font-size: 0.9rem;">
                                    {{ $product->category ?? 'Fragrance' }}
                                </small>

                                {{-- Judul dengan ukuran tetap --}}
                                <h4 class="fw-bold mb-2 text-dark" style="font-size: 1.25rem; white-space: normal;">
                                    {{ $product->name }}
                                </h4>

                                {{-- Harga: Menampilkan base_price secara langsung dengan spasi --}}
                                <div class="mb-2">
                                    <span class="fw-bold text-dark fs-5">
                                        Rp {{ number_format($product->base_price, 0, ',', '.') }}
                                    </span>
                                    {{-- Bagian discount_price dan harga coret telah dihapus --}}
                                </div>

                                {{-- Rating --}}
                                <div class="d-flex align-items-center mb-2">
                                    <i class="bi bi-star-fill text-warning me-1"></i>
                                    <span class="text-dark fw-bold">
                                        {{ number_format($product->reviews_avg_rating ?? 0, 1) }}
                                    </span>
                                </div>

                                {{-- Deskripsi dipatenkan maksimal 3 baris --}}
                                <p class="text-secondary mb-3"
                                    style="font-size: 0.9rem; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                                    {{ $product->description }}
                                </p>
                            </div>

                            <div class="mt-auto pt-5">
                                <a href="{{ route('product.detail', $product->slug) }}"
                                    class="text-dark fw-bold text-decoration-none d-flex align-items-center gap-2">
                                    <span>Shop Now</span>
                                    <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<style>
    /* Scrollbar minimalis agar tidak merusak tampilan */
    .custom-scroll::-webkit-scrollbar {
        height: 6px;
    }

    .custom-scroll::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }

    .custom-scroll::-webkit-scrollbar-thumb {
        background: #432356;
        border-radius: 10px;
    }

    /* Mencegah card tertekuk di layar sangat kecil */
    .flex-shrink-0 {
        flex-shrink: 0 !important;
    }
</style>