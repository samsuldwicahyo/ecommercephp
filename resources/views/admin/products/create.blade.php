@extends('layouts.admin')

@section('title', isset($product) ? 'Edit Product' : 'Add New Product')

@section('content')

    <style>
        :root {
            --purple-theme: #432356;
            --purple-hover: #2d173a;
        }

        .card-modern {
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            background: #ffffff;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            margin-bottom: 1.5rem;
        }

        .section-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--purple-theme);
            margin-bottom: 1.25rem;
            border-bottom: 1px solid #f3f4f6;
            padding-bottom: 10px;
        }

        /* Buttons Consistency */
        .btn-purple {
            background-color: var(--purple-theme);
            color: white;
            border-radius: 8px;
            font-weight: 600;
            padding: 8px 20px;
            border: none;
            transition: 0.3s;
        }

        .btn-purple:hover {
            background-color: var(--purple-hover);
            color: white;
            box-shadow: 0 4px 12px rgba(67, 35, 86, 0.2);
        }

        .btn-outline-purple {
            color: var(--purple-theme);
            border: 1.5px solid var(--purple-theme);
            border-radius: 8px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-outline-purple:hover {
            background-color: var(--purple-theme);
            color: white;
        }

        /* Images UI */
        .image-slot {
            border: 2px dashed #d1d5db;
            transition: all 0.3s ease;
            background-color: #f9fafb;
        }

        .image-slot:hover {
            border-color: var(--purple-theme);
            background-color: #f5f3ff;
        }

        .delete-existing {
            background: rgba(220, 38, 38, 0.9);
            border: none;
            color: white;
            transition: 0.2s;
        }

        .delete-existing:hover {
            background: #b91c1c;
            transform: scale(1.1);
        }

        /* Form Controls */
        .form-label {
            color: #374151;
            font-size: 0.9rem;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--purple-theme);
            box-shadow: 0 0 0 0.2rem rgba(67, 35, 86, 0.15);
        }
    </style>

    @if ($errors->any())
        <div class="alert alert-danger border-0 shadow-sm rounded-3">
            <div class="fw-bold"><i class="bi bi-exclamation-triangle-fill me-2"></i>Error! Ada masalah dengan input Anda:</div>
            <ul class="mb-0 mt-2 small">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ isset($product) ? route('admin.products.update', $product->id) : route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if(isset($product))
            @method('PUT')
        @endif

        {{-- HEADER --}}
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
            <div>
                <h2 class="fw-bold text-dark mb-1">{{ isset($product) ? 'Edit Product' : 'Add New Product' }}</h2>
                <div class="text-muted small">Kelola detail produk dan inventaris toko Anda</div>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('admin.products.index') }}" class="btn btn-light border px-3">Discard</a>
                <button type="submit" name="status" value="Draft" class="btn btn-outline-purple">Save Draft</button>
                <button type="submit" class="btn btn-purple shadow-sm">
                    <i class="bi bi-cloud-arrow-up me-2"></i>{{ isset($product) ? 'Update Product' : 'Publish Product' }}
                </button>
            </div>
        </div>

        <div class="row">
            {{-- LEFT CONTENT --}}
            <div class="col-lg-8">

                {{-- Product Images --}}
                <div class="card-modern p-4">
                    <div class="section-title">Media Produk</div>
                    <p class="text-muted small mb-3">Sertakan minimal beberapa gambar dari berbagai sudut agar produk lebih menarik.</p>

                    <div class="row g-3">
                        <div class="col-md-5">
                            <div class="image-slot slot rounded position-relative overflow-hidden d-flex align-items-center justify-content-center" 
                                 data-slot="0" data-type="main" style="height:320px; cursor:pointer;">
                                @if(isset($product) && isset($product->images[0]))
                                    <img src="{{ asset('storage/' . $product->images[0]) }}" class="w-100 h-100 object-fit-cover">
                                    <button type="button" class="delete-existing btn btn-sm rounded-circle position-absolute d-flex align-items-center justify-content-center"
                                            style="top:10px; right:10px; width:28px; height:28px;" data-path="{{ $product->images[0] }}">×</button>
                                @else
                                    <div class="text-center">
                                        <i class="bi bi-image fs-1 text-secondary"></i>
                                        <div class="small text-muted mt-2">Gambar Utama</div>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="col-md-7">
                            <div class="row g-2">
                                @for($i = 1; $i <= 6; $i++)
                                    <div class="col-4">
                                        <div class="image-slot slot rounded position-relative overflow-hidden d-flex align-items-center justify-content-center"
                                             data-slot="{{ $i }}" data-type="small" style="height:100px; cursor:pointer;">
                                            @if(isset($product) && isset($product->images[$i]))
                                                <img src="{{ asset('storage/' . $product->images[$i]) }}" class="w-100 h-100 object-fit-cover">
                                                <button type="button" class="delete-existing btn btn-sm rounded-circle position-absolute d-flex align-items-center justify-content-center"
                                                        style="top:5px; right:5px; width:22px; height:22px;" data-path="{{ $product->images[$i] }}">&times;</button>
                                            @else
                                                <i class="bi bi-plus-lg text-secondary"></i>
                                            @endif
                                        </div>
                                    </div>
                                @endfor
                            </div>
                        </div>
                    </div>
                    <input type="file" id="imageInput" name="images[]" class="d-none" multiple>
                </div>

                {{-- Product Information --}}
                <div class="card-modern p-4">
                    <div class="section-title">Informasi Produk</div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Produk <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="name" value="{{ old('name', $product->name ?? '') }}" placeholder="Masukkan nama parfum...">
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">SKU</label>
                            <input type="text" class="form-control" name="sku" value="{{ old('sku', $product->sku ?? '') }}" placeholder="Contoh: PRF-001">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Tags</label>
                            <input type="text" class="form-control" name="tags" value="{{ old('tags', $product->tags ?? '') }}" placeholder="Scent, Woody, Summer...">
                        </div>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-bold">Deskripsi</label>
                        <textarea class="form-control" rows="5" name="description" placeholder="Ceritakan tentang aroma parfum ini...">{{ old('description', $product->description ?? '') }}</textarea>
                    </div>
                </div>

                {{-- Variants & Price --}}
                <div class="card-modern p-4">
                    <div class="section-title">Varian & Harga Dasar</div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Tipe Konsentrasi</label>
                            <select class="form-select" name="variant">
                                <option value="Eau De Parfume" {{ old('variant', $product->variant ?? '') == 'Eau De Parfume' ? 'selected' : '' }}>Eau De Parfume</option>
                                <option value="Extraite De Parfume" {{ old('variant', $product->variant ?? '') == 'Extraite De Parfume' ? 'selected' : '' }}>Extraite De Parfume</option>
                                <option value="Oil Parfum" {{ old('variant', $product->variant ?? '') == 'Oil Parfum' ? 'selected' : '' }}>Oil Parfum</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Harga Tampilan (Base Price)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0">Rp</span>
                                <input type="text" name="base_price" class="form-control price-input border-start-0" placeholder="100.000"
                                    value="{{ old('base_price', isset($product) ? number_format($product->base_price, 0, ',', '.') : '') }}">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Inventory --}}
                <div class="card-modern p-4">
                    <div class="section-title">Inventaris</div>
                    <div class="mb-0">
                        <label class="form-label fw-bold d-block">Stok Global</label>
                        <input type="number" class="form-control" name="stock" style="max-width:200px;" value="{{ old('stock', $product->stock ?? '0') }}">
                    </div>
                </div>
            </div>

            {{-- RIGHT PANEL --}}
            <div class="col-lg-4">
                {{-- Pricing per Variant --}}
                <div class="card-modern p-4">
                    <div class="section-title">Harga per Ukuran Botol</div>
                    <div id="variant-container">
                        @php $variants = old('variants', $product->variants ?? []); @endphp
                        @foreach ($variants as $i => $variant)
                            <div class="variant-item border rounded p-3 mb-3 bg-light position-relative">
                                <div class="mb-2">
                                    <label class="form-label fw-bold small">Ukuran (ml)</label>
                                    <input type="text" name="variants[{{ $i }}][size]" class="form-control form-control-sm" value="{{ $variant['size'] ?? '' }}" placeholder="30">
                                </div>
                                <div class="mb-0">
                                    <label class="form-label fw-bold small">Harga (Rp)</label>
                                    <input type="text" name="variants[{{ $i }}][price]" class="form-control form-control-sm price-input" value="{{ number_format($variant['price'] ?? 0, 0, ',', '.') }}" placeholder="65.000">
                                </div>
                                <button type="button" class="btn btn-sm btn-danger remove-variant position-absolute" style="top: -10px; right: -10px; border-radius: 50%;">
                                    <i class="bi bi-x"></i>
                                </button>
                            </div>
                        @endforeach
                    </div>
                    <button type="button" id="add-variant" class="btn btn-outline-purple w-100 mt-2">
                        <i class="bi bi-plus-circle me-2"></i>Tambah Varian Ukuran
                    </button>
                </div>

                {{-- Fragrance Notes --}}
                <div class="card-modern p-4">
                    <div class="section-title">Fragrance Notes</div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Top Notes</label>
                        <input type="text" class="form-control" name="top_notes" value="{{ old('top_notes', $product->top_notes ?? '') }}" placeholder="Lemon, Bergamot...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Middle Notes</label>
                        <input type="text" class="form-control" name="middle_notes" value="{{ old('middle_notes', $product->middle_notes ?? '') }}" placeholder="Jasmine, Rose...">
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-bold">Base Notes</label>
                        <input type="text" class="form-control" name="base_notes" value="{{ old('base_notes', $product->base_notes ?? '') }}" placeholder="Vanilla, Musk...">
                    </div>
                </div>

                {{-- Organization --}}
                <div class="card-modern p-4">
                    <div class="section-title">Organisasi & Status</div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Kategori</label>
                        <input type="text" class="form-control" name="category" value="{{ old('category', $product->category ?? '') }}" placeholder="For Women/Man/Unisex">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Status Produk</label>
                        <select class="form-select" name="status">
                            <option value="Published" {{ old('status', $product->status ?? '') == 'Published' ? 'selected' : '' }}>Published</option>
                            <option value="Draft" {{ old('status', $product->status ?? '') == 'Draft' ? 'selected' : '' }}>Draft</option>
                            <option value="Inactive" {{ old('status', $product->status ?? '') == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <script src="{{ asset('js/product-image.js') }}"></script>
    <script src="{{ asset('js/product-variant.js') }}"></script>
@endsection