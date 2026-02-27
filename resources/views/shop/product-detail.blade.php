@extends('layouts.app')

@section('content')

    @php
        // pastikan images selalu array agar tidak error
        $images = is_array($product->images)
            ? $product->images
            : json_decode($product->images ?? '[]', true);
    @endphp

    {{-- Breadcrumb --}}
    <section class="bg-light pb-3 shadow-sm">
        <div class="container-fluid">
            <div class="mb-2">
                <h1 class="fw-bold display-4 text-center">Shop</h1>
                <p class="text-center small text-secondary">Home / Shop / Product Details</p>
            </div>
        </div>
    </section>

    <section class="container py-5">

        <div class="row g-5">

            {{-- KOLOM KIRI: GALERI GAMBAR --}}
            <div class="col-lg-6">

                {{-- Gambar Utama --}}
                <div class="bg-light rounded-4 p-4 mb-3 d-flex justify-content-center align-items-center position-relative"
                    style="min-height: 450px;">

                    {{-- Tombol kiri --}}
                    <button id="prevImage"
                        class="btn btn-warning position-absolute start-0 top-50 translate-middle-y ms-3 rounded-circle">
                        <i class="bi bi-chevron-left text-dark"></i>
                    </button>

                    {{-- Gambar utama --}}
                    @if(!empty($images))
                        <img id="mainImage" src="{{ asset('storage/' . $product->images[0]) }}" alt="{{ $product->name }}"
                            class="img-fluid" style="max-height: 400px; filter: drop-shadow(5px 10px 5px rgba(0, 0, 0, 0.4));">
                    @else
                        <img id="mainImage" src="{{ asset('img/default.png') }}" class="img-fluid">
                    @endif

                    {{-- Tombol kanan --}}
                    <button id="nextImage"
                        class="btn btn-warning position-absolute end-0 top-50 translate-middle-y me-3 rounded-circle">
                        <i class="bi bi-chevron-right text-dark"></i>
                    </button>

                </div>

                {{-- Thumbnails --}}
                <div class="d-flex justify-content-center gap-3">

                    @foreach($images as $index => $img)
                        <div class="border rounded-3 p-2 bg-white shadow-sm d-flex justify-content-center align-items-center thumb-wrapper"
                            style="width: 150px; height: 150px; cursor:pointer;">

                            <img src="{{ asset('storage/' . $img) }}" class="img-fluid thumb-img"
                                data-image="{{ asset('storage/' . $img) }}" data-index="{{ $index }}"
                                style="max-height: 100%; max-width: 100%; object-fit: contain;">
                        </div>
                    @endforeach

                </div>
            </div>

            {{-- KOLOM KANAN: INFORMASI --}}
            <div class="col-lg-6">
                <h1 class="fw-bold fs-2 mb-2">{{ $product->name }}</h1>

                {{-- Rating Dummy --}}
                <div class="d-flex align-items-center mb-3">

                    <div class="text-warning me-2">
                        @for ($i = 1; $i <= 5; $i++)
                            <i class="bi bi-star{{ $i <= round($avgRating) ? '-fill' : '' }}"></i>
                        @endfor
                    </div>
                    <span class="fw-bold me-1">{{ number_format($avgRating, 1) }}</span>
                    <span class="text-muted small">({{ $totalReviews }} Reviews)</span>

                    <span class="badge rounded-pill py-2 px-3 {{ $product->stock > 0 ? '' : 'bg-secondary' }}"
                        style="{{ $product->stock > 0 ? 'background-color: #432356;' : '' }} text-white;">

                        @if($product->stock > 10)
                            <i class="bi bi-check-circle-fill me-1"></i> Tersedia: {{ $product->stock }}
                        @elseif($product->stock > 0)
                            <i class="bi bi-exclamation-triangle-fill me-1"></i> Stok Terbatas: {{ $product->stock }}
                        @else
                            <i class="bi bi-x-circle-fill me-1"></i> Stok Habis
                        @endif

                    </span>
                </div>

                {{-- Harga --}}
                <h2 class="fw-bold mb-3" style="font-size: 2.5rem;">
                    {{-- Tampilkan base_price secara default --}}
                    <span id="display-price">Rp {{ number_format($product->base_price, 0, ',', '.') }}</span>
                </h2>

                {{-- Deskripsi --}}
                <p class="text-secondary mb-4">
                    {{ $product->description }}
                </p>

                {{-- Pilihan Ukuran --}}
                @php
                    $variants = is_array($product->variants)
                        ? $product->variants
                        : json_decode($product->variants ?? '[]', true);
                @endphp

                @if(!empty($variants))
                    <div class="mb-4">
                        <p class="fw-bold small mb-2">Ukuran Botol:</p>
                        <div class="d-flex gap-2">
                            @foreach($variants as $v)
                                {{-- Tambahkan data-price di sini --}}
                                <button type="button" class="btn btn-sm btn-outline-secondary size-btn" data-size="{{ $v['size'] }}"
                                    data-price="{{ $v['price'] }}"> {{-- Pastikan field 'price' ada di array variant Anda --}}
                                    {{ $v['size'] }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Cari baris ini dan tambahkan id --}}
                <form action="{{ route('add.to.cart') }}" method="POST" id="addToCartForm">
                    @csrf

                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <input type="hidden" name="size" id="selected_size" value="">

                    <div class="d-flex align-items-center mb-4">
                        <div class="input-group" style="width: 150px;">
                            <button class="btn border btn-light quantity-btn" type="button" data-action="minus">
                                <i class="bi bi-dash"></i>
                            </button>
                            <input type="text" id="quantity-input" class="form-control text-center border" value="1"
                                name="quantity" readonly>
                            <button class="btn border btn-light quantity-btn" type="button" data-action="plus">
                                <i class="bi bi-plus"></i>
                            </button>
                        </div>

                        <button type="submit" class="btn text-white fw-bold px-4 py-2 ms-3 rounded-pill"
                            style="background-color: #432356;">
                            <i class="bi bi-bag-plus me-2"></i> Add To Cart
                        </button>

                        <button class="btn btn-warning fw-bold px-4 py-2 ms-2 rounded-pill">
                            Buy Now
                        </button>

                        <button class="btn btn-light border ms-2 rounded-pill"><i class="bi bi-heart fs-5"></i></button>

                    </div>
                </form>

                {{-- SKU & Tags --}}
                <p class="small text-secondary mb-1">
                    <span class="fw-bold text-dark me-2">SKU:</span> {{ $product->sku }}
                </p>
                <p class="small text-secondary mb-4">
                    <span class="fw-bold text-dark me-2">Tags:</span> {{ $product->tags }}
                </p>

                {{-- Social Share --}}
                <div class="d-flex align-items-center small">
                    <span class="fw-bold text-dark me-3">Share:</span>
                    <a href="#" class="text-secondary me-2"><i class="bi bi-facebook fs-5"></i></a>
                    <a href="#" class="text-secondary me-2"><i class="bi bi-instagram fs-5"></i></a>
                    <a href="#" class="text-secondary me-2"><i class="bi bi-tiktok fs-5"></i></a>
                    <a href="#" class="text-secondary me-2"><i class="bi bi-whatsapp fs-5"></i></a>
                </div>

            </div>
        </div>

        <hr class="my-5">

        {{-- Tab Section --}}
        <div class="row">
            <div class="col-12">
                <ul class="nav nav-tabs border-0 justify-content-center" id="productTabs" role="tablist">
                    <li class="nav-item">
                        <button class="nav-link active fw-bold text-dark px-5" data-bs-toggle="tab"
                            data-bs-target="#description">Description</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link fw-bold text-dark px-5" data-bs-toggle="tab"
                            data-bs-target="#info">Additional Information</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link fw-bold text-dark px-5" data-bs-toggle="tab"
                            data-bs-target="#review">Review</button>
                    </li>
                </ul>

                <div class="tab-content pt-4 pb-5">

                    <div class="tab-pane fade show active" id="description">
                        <p class="text-secondary">
                            {{ $product->description }}
                        </p>

                        <ul class="list-unstyled text-secondary mt-3">
                            <li><i class="bi bi-check-circle-fill me-2 text-warning"></i>Top Notes:
                                {{ $product->top_notes }}
                            </li>
                            <li><i class="bi bi-check-circle-fill me-2 text-warning"></i>Middle Notes:
                                {{ $product->middle_notes }}
                            </li>
                            <li><i class="bi bi-check-circle-fill me-2 text-warning"></i>Base Notes:
                                {{ $product->base_notes }}
                            </li>
                        </ul>
                    </div>

                    <div class="tab-pane fade" id="info">
                        <table class="table table-striped table-bordered small">
                            <tbody>
                                <tr>
                                    <th>Vendor</th>
                                    <td>{{ $product->vendor }}</td>
                                </tr>
                                <tr>
                                    <th>Category</th>
                                    <td>{{ $product->category }}</td>
                                </tr>
                                <tr>
                                    <th>Collection</th>
                                    <td>{{ $product->collection }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="tab-pane fade" id="review">
                        <div class="p-4 bg-white rounded shadow-sm">

                            <div class="d-flex align-items-center mb-4 border-bottom pb-4">
                                <div class="text-center me-5">
                                    <h1 class="display-4 fw-bold mb-0" style="color: #1a3a2a;">
                                        {{ number_format($avgRating, 1) }}
                                    </h1>
                                    <div class="text-warning mb-1">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <i class="bi bi-star{{ $i <= round($avgRating) ? '-fill' : '' }}"></i>
                                        @endfor
                                    </div>
                                    <p class="text-muted small mb-0">{{ $totalReviews }} Reviews</p>
                                </div>

                                <div class="flex-grow-1 d-none d-md-block">
                                    @foreach(range(5, 1) as $star)
                                        @php
                                            $count = $product->reviews()->published()->where('rating', $star)->count();
                                            $percent = $totalReviews > 0 ? ($count / $totalReviews) * 100 : 0;
                                        @endphp
                                        <div class="d-flex align-items-center mb-1">
                                            <span class="small me-2">{{ $star }}</span>
                                            <div class="progress flex-grow-1" style="height: 6px;">
                                                <div class="progress-bar bg-warning" style="width: {{ $percent }}%"></div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="review-list mb-5">
                                <h5 class="fw-bold mb-4">Latest Reviews</h5>

                                @forelse($reviews as $item)
                                    <div class="mb-4 pb-4 border-bottom">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div class="d-flex align-items-center">
                                                <div class="bg-dark text-white rounded-circle d-flex align-items-center justify-content-center fw-bold me-3"
                                                    style="width: 40px; height: 40px; font-size: 0.8rem;">
                                                    {{ strtoupper(substr($item->user->name ?? 'G', 0, 1)) }}
                                                </div>
                                                <div>
                                                    <h6 class="mb-0 fw-bold" style="font-size: 0.9rem;">
                                                        {{ $item->user->name ?? 'Guest' }}
                                                    </h6>
                                                    <div class="text-warning small" style="font-size: 0.75rem;">
                                                        @for ($i = 1; $i <= 5; $i++)
                                                            <i class="bi bi-star{{ $i <= $item->rating ? '-fill' : '' }}"></i>
                                                        @endfor
                                                    </div>
                                                </div>
                                            </div>
                                            <small class="text-muted"
                                                style="font-size: 0.75rem;">{{ $item->created_at->diffForHumans() }}</small>
                                        </div>

                                        <div class="ms-5">
                                            <p class="fw-bold mb-1" style="font-size: 0.85rem;">{{ $item->title }}</p>
                                            <p class="text-muted mb-3" style="font-size: 0.8rem; line-height: 1.5;">
                                                {{ $item->review }}
                                            </p>

                                            @if($item->media)
                                                <div class="mt-2">
                                                    @php $ext = pathinfo($item->media, PATHINFO_EXTENSION); @endphp
                                                    @if(in_array(strtolower($ext), ['mp4', 'mov', 'webm']))
                                                        <video width="200" controls class="rounded shadow-sm">
                                                            <source src="{{ asset('storage/' . $item->media) }}"
                                                                type="video/{{ $ext }}">
                                                        </video>
                                                    @else
                                                        <img src="{{ asset('storage/' . $item->media) }}" class="rounded border"
                                                            style="width: 100px; height: 100px; object-fit: cover; cursor: pointer;"
                                                            onclick="window.open(this.src)">
                                                    @endif
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-muted text-center py-4 small">No reviews yet. Be the first to review!</p>
                                @endforelse
                            </div>

                            <hr class="my-5">

                            <h5 class="fw-bold mb-1">Add your review</h5>
                            <p class="text-muted small mb-4">Your email address will not be published. Required fields are
                                marked*</p>

                            @if(session('success'))
                                <div class="alert alert-success small py-2">{{ session('success') }}</div>
                            @endif
                            @if(session('error'))
                                <div class="alert alert-danger small py-2">{{ session('error') }}</div>
                            @endif

                            @auth
                                <form action="{{ route('review.store', $product->slug) }}" method="POST"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <div class="row g-4 mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small">Name *</label>
                                            <input type="text" class="form-control py-2 shadow-none bg-light"
                                                value="{{ auth()->user()->name }}" readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small">Email *</label>
                                            <input type="email" class="form-control py-2 shadow-none bg-light"
                                                value="{{ auth()->user()->email }}" readonly>
                                        </div>
                                    </div>

                                    <style>
                                        .star-rating {
                                            display: flex;
                                            flex-direction: row-reverse;
                                            justify-content: flex-end;
                                        }

                                        .star-rating input {
                                            display: none;
                                        }

                                        .star-rating label {
                                            font-size: 1.5rem;
                                            color: #ddd;
                                            cursor: pointer;
                                            transition: color 0.2s ease-in-out;
                                            margin-right: 5px;
                                        }

                                        /* Warna emas saat di-hover dan saat terpilih */
                                        .star-rating input:checked~label,
                                        .star-rating label:hover,
                                        .star-rating label:hover~label {
                                            color: #ffc107;
                                        }
                                    </style>

                                    <div class="mb-3">
                                        <label class="form-label fw-bold small d-block">Your Rating *</label>
                                        <div class="star-rating">
                                            {{-- Urutan terbalik 5 ke 1 karena CSS row-reverse untuk logika hover --}}
                                            <input type="radio" id="star5" name="rating" value="5" required />
                                            <label for="star5" title="5 stars"><i class="bi bi-star-fill"></i></label>

                                            <input type="radio" id="star4" name="rating" value="4" />
                                            <label for="star4" title="4 stars"><i class="bi bi-star-fill"></i></label>

                                            <input type="radio" id="star3" name="rating" value="3" />
                                            <label for="star3" title="3 stars"><i class="bi bi-star-fill"></i></label>

                                            <input type="radio" id="star2" name="rating" value="2" />
                                            <label for="star2" title="2 stars"><i class="bi bi-star-fill"></i></label>

                                            <input type="radio" id="star1" name="rating" value="1" />
                                            <label for="star1" title="1 star"><i class="bi bi-star-fill"></i></label>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-bold small">Add Review Title *</label>
                                        <input type="text" name="title" class="form-control py-2 shadow-none"
                                            placeholder="Write Title here" required>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-bold small">Add Detailed Review *</label>
                                        <textarea name="content" class="form-control shadow-none" rows="4"
                                            placeholder="Write here" required style="resize: none;"></textarea>
                                    </div>

                                    <div class="mb-4">
                                        <label class="form-label fw-bold small">Photo / Video (Optional)</label>
                                        <div class="border rounded-3 p-4 text-center bg-light bg-opacity-10 d-flex flex-column align-items-center justify-content-center"
                                            style="border: 1px dashed #dee2e6 !important;">
                                            <label for="reviewFiles" class="text-success fw-bold small mb-0"
                                                style="cursor: pointer;">
                                                <i class="bi bi-cloud-upload fs-3 d-block mb-1 text-secondary"></i>
                                                Browse Files
                                            </label>
                                            <input type="file" name="photo_video" class="d-none" id="reviewFiles"
                                                onchange="document.getElementById('fileName').innerText = this.files[0].name">
                                            <p id="fileName" class="small text-muted mt-2 mb-0"></p>
                                        </div>
                                    </div>

                                    <button type="submit" class="btn px-4 py-2 rounded-pill fw-semibold text-white"
                                        style="background-color: #1a3a2a; border: none; font-size: 0.9rem;">
                                        Submit Review
                                    </button>
                                </form>
                            @else
                                <div class="text-center py-4 bg-light rounded shadow-sm">
                                    <p class="mb-3 small">You must be logged in to post a review.</p>
                                    <a href="{{ route('login') }}" class="btn btn-dark btn-sm rounded-pill px-4">Login Now</a>
                                </div>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </section>
    <section class="container py-4 border-top">
        @include('partials.service_features')
    </section>
    <script src="{{ asset('js/product-detail.js') }}"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sizeButtons = document.querySelectorAll('.size-btn');
            const displayPrice = document.getElementById('display-price');
            const selectedSizeInput = document.getElementById('selected_size');
            const cartForm = document.getElementById('addToCartForm');

            // 1. Logika Klik Tombol Ukuran (Varian)
            sizeButtons.forEach(button => {
                button.addEventListener('click', function () {
                    // Reset state tombol: hapus kelas aktif dari semua tombol
                    sizeButtons.forEach(btn => {
                        btn.classList.remove('btn-dark', 'text-white');
                        btn.classList.add('btn-outline-secondary');
                    });

                    // Set state tombol yang diklik
                    this.classList.remove('btn-outline-secondary');
                    this.classList.add('btn-dark', 'text-white');

                    // Ambil data harga dan ukuran dari attribute data-
                    const newPrice = this.getAttribute('data-price');
                    const sizeValue = this.getAttribute('data-size');

                    selectedSizeInput.value = sizeValue;

                    // Update Tampilan Harga Utama
                    if (newPrice) {
                        const formattedPrice = new Intl.NumberFormat('id-ID', {
                            style: 'currency',
                            currency: 'IDR',
                            minimumFractionDigits: 0
                        }).format(newPrice);

                        // Intl.NumberFormat secara otomatis memberikan spasi/simbol Rp yang benar
                        displayPrice.innerText = formattedPrice;
                    }
                });
            });

            // 2. Logika Validasi Sebelum Submit
            if (cartForm) { // Tambahkan pengecekan agar tidak error jika form tidak ditemukan
                cartForm.addEventListener('submit', function (e) {
                    if (!selectedSizeInput.value) {
                        e.preventDefault();
                        alert('Silakan pilih ukuran botol terlebih dahulu sebelum melanjutkan!');

                        // Scroll ke tombol ukuran pertama agar user terarah
                        const firstBtn = document.querySelector('.size-btn');
                        if (firstBtn) {
                            firstBtn.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        }
                    }
                });
            }
        });
    </script>
@endsection