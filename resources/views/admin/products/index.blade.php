@extends('layouts.admin')

@section('title', 'Product Management')

@section('content')

<style>
    body {
        background-color: #f4f7fe;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    /* Theme Consistency */
    :root {
        --purple-theme: #432356;
        --purple-light: rgba(67, 35, 86, 0.1);
    }

    .card-glass {
        border: none;
        border-radius: 20px;
        background: #ffffff;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.02);
        transition: all 0.3s ease;
    }

    .card-glass:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(67, 35, 86, 0.08);
    }

    .icon-shape {
        width: 54px;
        height: 54px;
        background-color: var(--purple-light);
        color: var(--purple-theme);
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 15px;
    }

    /* Consistently Purple Button */
    .btn-purple {
        background-color: var(--purple-theme);
        color: white;
        border-radius: 10px;
        font-weight: 600;
        padding: 8px 20px;
        transition: 0.3s;
    }

    .btn-purple:hover {
        background-color: #2d173a;
        color: white;
        box-shadow: 0 4px 15px rgba(67, 35, 86, 0.3);
    }

    .text-label {
        font-size: 0.85rem;
        color: #8392ab;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .table thead th {
        background-color: #f8f9fa;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 1px;
        font-weight: 700;
        color: #8392ab;
        border-bottom: none;
    }

    .avatar-img {
        width: 36px; 
        height: 36px; 
        border-radius: 10px;
        object-fit: cover;
    }

    .badge-status {
        font-weight: 600;
        padding: 6px 12px;
        border-radius: 8px;
    }
</style>

    {{-- ===== TOP STAT CARDS ===== --}}
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-sm-6">
            <div class="card card-glass p-3">
                <div class="icon-shape"><i class="bi bi-box-seam"></i></div>
                <p class="text-label mb-1">Total Products</p>
                <h4 class="fw-bold text-dark mb-0">{{ number_format($totalProducts) }}</h4>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="card card-glass p-3">
                <div class="icon-shape"><i class="bi bi-wallet2"></i></div>
                <p class="text-label mb-1">Total Revenue</p>
                <h4 class="fw-bold text-dark mb-0">Rp {{ number_format($totalSales, 0, ',', '.') }}</h4>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="card card-glass p-3">
                <div class="icon-shape"><i class="bi bi-people-fill"></i></div>
                <p class="text-label mb-1">Total Customers</p>
                <h4 class="fw-bold text-dark mb-0">{{ number_format($totalUsers) }}</h4>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="card card-glass p-3">
                <div class="icon-shape"><i class="bi bi-cart-check"></i></div>
                <p class="text-label mb-1">Total Orders</p>
                <h4 class="fw-bold text-dark mb-0">{{ number_format($totalOrders) }}</h4>
            </div>
        </div>
    </div>


    {{-- ===== SUCCESS ALERT ===== --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-pill shadow-sm" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- ===== PRODUCT TABLE ===== --}}
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-body p-0">
        
        {{-- ===== FILTER BAR ===== --}}
        <div class="p-4 border-bottom bg-light-subtle">
            <form method="GET" action="{{ route('admin.products.index') }}">
                <div class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="small fw-bold text-secondary mb-2">STATUS</label>
                        <select name="status" class="form-select border-0 shadow-sm rounded-3" onchange="this.form.submit()">
                            <option value="">All Status</option>
                            <option value="Published" {{ request('status') == 'Published' ? 'selected' : '' }}>Published</option>
                            <option value="Draft" {{ request('status') == 'Draft' ? 'selected' : '' }}>Draft</option>
                            <option value="Inactive" {{ request('status') == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="small fw-bold text-secondary mb-2">CATEGORY</label>
                        <select name="category" class="form-select border-0 shadow-sm rounded-3" onchange="this.form.submit()">
                            <option value="">All Categories</option>
                            <option value="For Women" {{ request('category') == 'For Women' ? 'selected' : '' }}>For Women</option>
                            <option value="For Man" {{ request('category') == 'For Man' ? 'selected' : '' }}>For Man</option>
                            <option value="Unisex" {{ request('category') == 'Unisex' ? 'selected' : '' }}>Unisex</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="small fw-bold text-secondary mb-2">STOCK LEVEL</label>
                        <select name="stock" class="form-select border-0 shadow-sm rounded-3" onchange="this.form.submit()">
                            <option value="">All Stock</option>
                            <option value="available" {{ request('stock') == 'available' ? 'selected' : '' }}>Available</option>
                            <option value="low" {{ request('stock') == 'low' ? 'selected' : '' }}>Low Stock</option>
                            <option value="out" {{ request('stock') == 'out' ? 'selected' : '' }}>Out of Stock</option>
                        </select>
                    </div>
                    <div class="col-md-3 text-end">
                        <button type="button" class="btn btn-light rounded-3 shadow-sm text-custom fw-bold w-100" onclick="window.location='{{ route('admin.products.index') }}'">
                            <i class="bi bi-arrow-clockwise me-1"></i> Reset Filter
                        </button>
                    </div>
                </div>
            </form>
        </div>

        {{-- ===== TOOLBAR ===== --}}
        <div class="px-4 py-3 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 bg-white">
            <div class="d-flex align-items-center gap-3">
                <form action="{{ route('admin.products.index') }}" method="GET" style="min-width: 300px;">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0 ps-3">
                            <i class="bi bi-search text-muted"></i>
                        </span>
                        <input type="text" name="search" class="form-control bg-light border-0 py-2" placeholder="Cari nama produk atau SKU..." value="{{ request('search') }}">
                    </div>
                </form>
                <select class="form-select border-light-subtle w-auto">
                    <option value="10">10</option>
                    <option value="20">20</option>
                </select>
            </div>

            <div class="d-flex gap-2">
                <a href="#" class="btn btn-outline-custom fw-semibold">
                    <i class="bi bi-box-arrow-up me-2"></i> Export
                </a>
                <a href="{{ route('admin.products.create') }}" class="btn btn-custom fw-semibold">
                    <i class="bi bi-plus-lg me-1"></i> Add Product
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table align-middle table-hover mb-0">
                <thead class="bg-light">
                    <tr class="small text-uppercase text-secondary fw-bold">
                        <th class="ps-4 py-3" style="width: 40px;"><input type="checkbox" class="form-check-input custom-check"></th>
                        <th class="py-3">Product</th>
                        <th class="py-3">Category</th>
                        <th class="py-3">Stock Switch</th>
                        <th class="py-3">SKU</th>
                        <th class="py-3">Price</th>
                        <th class="py-3">Qty</th>
                        <th class="py-3">Status</th>
                        <th class="py-3 text-center pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $item)
                        <tr>
                            <td class="ps-4 text-center"><input type="checkbox" class="form-check-input custom-check"></td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-3 shadow-sm border overflow-hidden" style="width:50px; height:50px; flex-shrink:0;">
                                        @php
                                            $images = is_string($item->images) ? json_decode($item->images, true) : $item->images;
                                        @endphp
                                        @if(!empty($images) && isset($images[0]))
                                            <img src="{{ asset('storage/' . $images[0]) }}" class="w-100 h-100 object-fit-cover">
                                        @else
                                            <div class="w-100 h-100 bg-light d-flex align-items-center justify-content-center text-muted small">N/A</div>
                                        @endif
                                    </div>
                                    <div class="lh-1">
                                        <div class="fw-bold text-dark small">{{ $item->name }}</div>
                                        <div class="text-muted mt-1" style="font-size: 0.75rem;">{{ Str::limit($item->description, 35) }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge rounded-pill fw-medium px-3 py-2" style="background-color: #e0f4ff; color: #055160;">
                                    {{ $item->category ?? 'Uncategorized' }}
                                </span>
                            </td>
                            <td>
                                <div class="form-check form-switch custom-switch">
                                    <input class="form-check-input shadow-none" type="checkbox" role="switch" {{ $item->stock > 0 ? 'checked' : '' }}>
                                </div>
                            </td>
                            <td class="text-muted small fw-medium">{{ $item->sku ?? '—' }}</td>
                            <td class="fw-bold text-custom">Rp {{ number_format($item->base_price, 0, ',', '.') }}</td>
                            <td class="fw-medium">{{ $item->stock }}</td>
                            <td>
                                @php
                                    $statusClass = match($item->status) {
                                        'Published' => 'bg-success',
                                        'Draft' => 'bg-warning',
                                        default => 'bg-danger'
                                    };
                                @endphp
                                <span class="badge {{ $statusClass }} rounded-pill px-3 py-2 fw-medium text-white">{{ $item->status }}</span>
                            </td>
                            <td class="text-center pe-4">
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-light p-2 rounded-3 border-0" type="button" data-bs-toggle="dropdown">
                                        <i class="bi bi-three-dots-vertical text-custom"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 p-2 rounded-3">
                                        <li><a class="dropdown-item rounded-2 py-2" href="#"><i class="bi bi-eye me-2"></i> View Details</a></li>
                                        <li><a class="dropdown-item rounded-2 py-2" href="{{ route('admin.products.edit', $item->id) }}"><i class="bi bi-pencil me-2"></i> Edit Product</a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form action="{{ route('admin.products.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus produk ini?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="dropdown-item rounded-2 py-2 text-danger"><i class="bi bi-trash me-2"></i> Delete</button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-5 text-muted">No products found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- ===== FOOTER PAGINATION ===== --}}
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center p-4">
            <p class="small text-muted mb-3 mb-md-0 fw-medium">
                Showing {{ $products->firstItem() ?? 0 }} to {{ $products->lastItem() ?? 0 }} of {{ $products->total() }} products
            </p>
            <div class="custom-pagination">
                {{ $products->links('pagination::bootstrap-5') }}
            </div>
        </div>

    </div>
</div>

<style>
    /* Global Custom Theme */
    :root { --purple-custom: #432356; }
    .text-custom { color: var(--purple-custom) !important; }
    .bg-light-subtle { background-color: #fcfaff !important; }

    /* Buttons */
    .btn-custom {
        background-color: var(--purple-custom);
        color: white;
        border-radius: 8px;
        transition: 0.3s;
    }
    .btn-custom:hover { background-color: #2d173a; color: white; transform: translateY(-1px); }
    
    .btn-outline-custom {
        color: var(--purple-custom);
        border: 1.5px solid var(--purple-custom);
        border-radius: 8px;
    }
    .btn-outline-custom:hover { background-color: var(--purple-custom); color: white; }

    /* Switches & Checks */
    .custom-switch .form-check-input:checked {
        background-color: var(--purple-custom);
        border-color: var(--purple-custom);
    }
    .custom-check:checked {
        background-color: var(--purple-custom) !important;
        border-color: var(--purple-custom) !important;
    }

    /* Table & Pagination */
    .table-hover tbody tr:hover { background-color: rgba(67, 35, 86, 0.02); }
    
    .custom-pagination .page-link {
        color: var(--purple-custom);
        border: none;
        margin: 0 2px;
        border-radius: 6px !important;
    }
    .custom-pagination .page-item.active .page-link {
        background-color: var(--purple-custom) !important;
        color: white !important;
    }
</style>

@endsection