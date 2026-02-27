@extends('layouts.admin')

@section('content')

    {{-- Stats Cards --}}
    <div class="row g-4 mb-4">
        {{-- LEFT CARD: Rating & Star Distribution --}}
        <div class="col-md-5">
            <div class="card border-0 shadow-sm h-100 rounded-4">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <h1 class="fw-bolder mb-0 me-3" style="font-size: 3.5rem; color: #432356;">
                            {{ number_format($stats['average_rating'], 1) }}
                        </h1>
                        <div>
                            <div class="text-warning fs-5">
                                @for ($i = 1; $i <= 5; $i++)
                                    <i class="bi bi-star{{ $i <= round($stats['average_rating']) ? '-fill' : '' }}"></i>
                                @endfor
                            </div>
                            <p class="mb-0 text-muted small fw-medium">Total {{ $stats['total_reviews'] }} ulasan</p>
                        </div>
                    </div>

                    <p class="small text-muted mb-4 border-start border-3 ps-2" style="border-color: #432356 !important;">
                        Semua ulasan berasal dari pelanggan terverifikasi.
                    </p>

                    {{-- Star Distribution Bars --}}
                    @foreach (array_reverse($stats['star_distribution'], true) as $star => $count)
                        @php
                            $percentage = $stats['total_reviews'] > 0 ? ($count / $stats['total_reviews']) * 100 : 0;
                        @endphp
                        <div class="d-flex align-items-center mb-2 small">
                            <span class="me-2 text-muted fw-bold" style="width: 50px;">{{ $star }} Bintang</span>
                            <div class="progress me-3 flex-grow-1" style="height: 10px; border-radius: 10px;">
                                <div class="progress-bar" role="progressbar" 
                                     style="width: {{ $percentage }}%; background-color: #432356;"
                                     aria-valuenow="{{ $percentage }}" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <span class="text-muted fw-bold" style="width: 30px;">{{ $count }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- RIGHT CARD: New Reviews & Weekly Report --}}
        <div class="col-md-7">
            <div class="card border-0 shadow-sm h-100 rounded-4">
                <div class="card-body p-4">
                    <h6 class="card-title fw-bold text-dark mb-4">Statistik Ulasan Mingguan</h6>

                    <div class="row mb-4">
                        <div class="col-6 border-end">
                            <p class="text-muted small mb-1">Ulasan Baru</p>
                            <h3 class="fw-bold mb-0" style="color: #432356;">{{ $stats['new_reviews_count'] }} 
                                <span class="badge bg-custom-light text-custom small ms-2">+8.4%</span>
                            </h3>
                        </div>
                        <div class="col-6 ps-4">
                            <p class="text-muted small mb-1">Tingkat Kepuasan</p>
                            <h3 class="fw-bold mb-0 text-dark">{{ $stats['positive_rate'] }}% 
                                <span class="small text-success ms-2 fs-6"><i class="bi bi-graph-up"></i></span>
                            </h3>
                        </div>
                    </div>

                    <div class="chart-container bg-light rounded-3 d-flex align-items-center justify-content-center" style="height: 150px;">
                        <img src="https://placehold.co/600x150/f8f9fa/432356?text=Weekly+Review+Trend+Chart"
                             class="img-fluid rounded" alt="Weekly Report Chart">
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Review Table --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <div class="row align-items-center mb-4">
                <div class="col-md-4">
                    <h5 class="fw-bold mb-0 text-dark">Daftar Ulasan Produk</h5>
                </div>
                <div class="col-md-8">
                    <div class="d-flex justify-content-md-end gap-2 flex-wrap">
                        <select class="form-select shadow-none border-gray" style="width: 80px;">
                            <option selected>ID</option>
                            <option>EN</option>
                        </select>
                        <select class="form-select shadow-none border-gray" style="width: 130px;">
                            <option selected>Semua Status</option>
                            <option>Published</option>
                            <option>Pending</option>
                        </select>
                        <a href="#" class="btn btn-outline-custom fw-bold px-3">
                            <i class="bi bi-box-arrow-up me-1"></i> Export
                        </a>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table align-middle table-hover">
                    <thead class="bg-light">
                        <tr class="text-uppercase text-secondary small fw-bolder border-bottom">
                            <th class="ps-3 py-3" style="width: 40px;"><input type="checkbox" class="form-check-input custom-check"></th>
                            <th class="py-3">Produk</th>
                            <th class="py-3">Reviewer</th>
                            <th class="py-3">Ulasan</th>
                            <th class="py-3 text-center">Tanggal</th>
                            <th class="py-3 text-center">Status</th>
                            <th class="py-3 text-center" style="width: 80px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($reviews as $review)
                            <tr class="border-bottom">
                                <td class="ps-3"><input type="checkbox" class="form-check-input custom-check"></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-light rounded-3 d-flex align-items-center justify-content-center me-3 shadow-sm overflow-hidden"
                                             style="width: 50px; height: 50px; border: 1px solid #eee;">
                                            @if($review->product && !empty($review->product->images))
                                                <img src="{{ asset('storage/' . $review->product->images[0]) }}" class="w-100 h-100 object-fit-cover">
                                            @else
                                                <span class="fw-bold text-custom">{{ substr($review->product->name ?? 'P', 0, 1) }}</span>
                                            @endif
                                        </div>
                                        <div>
                                            <span class="fw-bold text-dark d-block small mb-0">{{ $review->product->name ?? 'Produk Terhapus' }}</span>
                                            <code class="text-muted" style="font-size: 0.7rem;">{{ $review->product->sku ?? '-' }}</code>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="rounded-circle me-3 d-flex align-items-center justify-content-center fw-bold text-white shadow-sm"
                                             style="width: 35px; height: 35px; background-color: #432356; font-size: 0.8rem;">
                                            {{ substr($review->user->name ?? 'U', 0, 1) }}
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark small">{{ $review->user->name ?? 'Unknown' }}</div>
                                            <div class="text-muted" style="font-size: 0.7rem;">{{ $review->user->email ?? '-' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="text-warning mb-1" style="font-size: 0.75rem;">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <i class="bi bi-star{{ $i <= $review->rating ? '-fill' : '' }}"></i>
                                        @endfor
                                    </div>
                                    <div class="text-muted text-truncate small" style="max-width: 180px;" title="{{ $review->review }}">
                                        {{ $review->review }}
                                    </div>
                                </td>
                                <td class="text-center text-secondary small">
                                    {{ $review->created_at->format('d M Y') }}
                                </td>
                                <td class="text-center">
                                    @php
                                        $statusClass = [
                                            'Published' => 'bg-success',
                                            'Pending' => 'bg-warning',
                                            'Rejected' => 'bg-danger'
                                        ][$review->status] ?? 'bg-secondary';
                                    @endphp
                                    <span class="badge rounded-pill {{ $statusClass }} bg-opacity-10 text-{{ str_replace('bg-', '', $statusClass) }} px-3 py-2" style="font-size: 0.7rem;">
                                        {{ $review->status }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-light rounded-circle shadow-sm" type="button" data-bs-toggle="dropdown">
                                            <i class="bi bi-three-dots-vertical"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg">
                                            <li>
                                                <button class="dropdown-item py-2 small" data-bs-toggle="modal" data-bs-target="#modalReview{{ $review->id }}">
                                                    <i class="bi bi-shield-check me-2 text-custom"></i> Moderasi Ulasan
                                                </button>
                                            </li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <form action="{{ route('admin.reviews.destroy', $review->id) }}" method="POST" onsubmit="return confirm('Hapus permanen?')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="dropdown-item py-2 small text-danger">
                                                        <i class="bi bi-trash me-2"></i> Hapus
                                                    </button>
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">Belum ada data ulasan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="d-flex justify-content-between align-items-center py-4 px-2">
                <div class="small text-muted fw-medium">
                    Menampilkan {{ $reviews->firstItem() }} - {{ $reviews->lastItem() }} dari {{ $reviews->total() }} data
                </div>
                <div class="custom-pagination">
                    {{ $reviews->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>

    {{-- CSS Custom for Consistency --}}
    <style>
        .text-custom { color: #432356 !important; }
        .bg-custom { background-color: #432356 !important; }
        .bg-custom-light { background-color: rgba(67, 35, 86, 0.1); }
        .btn-custom { background-color: #432356; color: white; border: none; }
        .btn-custom:hover { background-color: #2d173a; color: white; }
        .btn-outline-custom { border-color: #432356; color: #432356; }
        .btn-outline-custom:hover { background-color: #432356; color: white; }
        .custom-check:checked { background-color: #432356; border-color: #432356; }
        
        /* Pagination Override */
        .custom-pagination .page-link { color: #432356; border: none; margin: 0 2px; border-radius: 8px; }
        .custom-pagination .page-item.active .page-link { background-color: #432356 !important; color: white !important; }
        .form-select:focus { border-color: #432356; box-shadow: 0 0 0 0.25rem rgba(67, 35, 86, 0.1); }
    </style>

    {{-- Modals --}}
    @foreach($reviews as $review)
        <div class="modal fade" id="modalReview{{ $review->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content border-0 shadow-lg rounded-4">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">Detail Moderasi Ulasan</h5>
                        <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="{{ route('admin.reviews.update_status', $review->id) }}" method="POST">
                        @csrf @method('PUT')
                        <div class="modal-body p-4">
                            <div class="row g-4">
                                <div class="col-md-5">
                                    <div class="bg-light rounded-4 d-flex align-items-center justify-content-center overflow-hidden border" style="min-height: 250px;">
                                        @if($review->media)
                                            {{-- Handle Media (Video/Image) --}}
                                            <img src="{{ asset('storage/' . $review->media) }}" class="w-100 h-100 object-fit-cover">
                                        @else
                                            <div class="text-center text-muted p-4">
                                                <i class="bi bi-image fs-1 opacity-25"></i>
                                                <p class="small mb-0">Tidak ada foto/video</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-7">
                                    <div class="mb-3">
                                        <label class="text-muted small d-block mb-1">Pelanggan</label>
                                        <span class="fw-bold text-dark">{{ $review->user->name ?? 'N/A' }}</span>
                                    </div>
                                    <div class="mb-3">
                                        <label class="text-muted small d-block mb-1">Bintang</label>
                                        <div class="text-warning">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="bi bi-star{{ $i <= $review->rating ? '-fill' : '' }}"></i>
                                            @endfor
                                        </div>
                                    </div>
                                    <div class="mb-4">
                                        <label class="text-muted small d-block mb-1">Isi Ulasan</label>
                                        <div class="p-3 bg-light rounded-3 small text-dark border">{{ $review->review }}</div>
                                    </div>
                                    
                                    <div class="p-3 rounded-3" style="background-color: #f4f1f7;">
                                        <label class="form-label fw-bold small text-custom">Status Publikasi</label>
                                        <div class="d-flex gap-2">
                                            <select name="status" class="form-select shadow-none border-0">
                                                <option value="Pending" {{ $review->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                                                <option value="Published" {{ $review->status == 'Published' ? 'selected' : '' }}>Publish</option>
                                                <option value="Rejected" {{ $review->status == 'Rejected' ? 'selected' : '' }}>Reject</option>
                                            </select>
                                            <button type="submit" class="btn btn-custom px-4">Simpan</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach

@endsection