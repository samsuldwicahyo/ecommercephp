@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h3 class="fw-bold text-dark mb-0">Pesan Masuk</h3>
        <span class="badge rounded-pill px-3 py-2" style="background-color: rgba(67, 35, 86, 0.1); color: #432356;">
            Total {{ $messages->total() }} Pesan
        </span>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0"> {{-- Padding 0 agar header tabel menempel ke sudut card --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead style="background-color: #f8f9fa;">
                        <tr class="text-uppercase text-secondary small fw-bolder border-bottom">
                            <th class="ps-4 py-3" style="width: 120px;">Status</th>
                            <th class="py-3">Pengirim</th>
                            <th class="py-3">Subjek & Pesan</th>
                            <th class="py-3">Tanggal</th>
                            <th class="pe-4 py-3 text-end" style="width: 150px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($messages as $msg)
                        <tr class="border-bottom {{ $msg->status == 'unread' ? 'bg-light-subtle' : '' }}">
                            <td class="ps-4">
                                @if($msg->status == 'unread')
                                    <span class="badge rounded-pill px-3 py-2" style="background-color: #432356;">Baru</span>
                                @else
                                    <span class="badge rounded-pill px-3 py-2 text-secondary bg-light border">Dibaca</span>
                                @endif
                            </td>
                            <td>
                                <div class="fw-bold text-dark small">{{ $msg->name }}</div>
                                <div class="text-muted small" style="font-size: 0.75rem;">{{ $msg->email }}</div>
                            </td>
                            <td>
                                <div class="small fw-bold text-dark mb-0">{{ Str::limit($msg->subject, 50) }}</div>
                                <div class="text-muted small text-truncate" style="max-width: 300px;">
                                    {{ Str::limit(strip_tags($msg->message ?? ''), 60) }}
                                </div>
                            </td>
                            <td class="text-muted small">
                                <i class="bi bi-clock me-1"></i> {{ $msg->created_at->format('d M Y') }}
                                <div style="font-size: 0.7rem;">{{ $msg->created_at->format('H:i') }} WIB</div>
                            </td>
                            <td class="pe-4">
                                <div class="d-flex gap-2 justify-content-end">
                                    {{-- Tombol View Ungu --}}
                                    <a href="{{ route('admin.contacts.show', $msg->id) }}" 
                                       class="btn btn-sm shadow-sm text-white" 
                                       style="background-color: #432356; border-radius: 8px;"
                                       title="Lihat Detail">
                                        <i class="bi bi-eye-fill"></i>
                                    </a>

                                    {{-- Tombol Delete Outline Ungu --}}
                                    <form action="{{ route('admin.contacts.destroy', $msg->id) }}" method="POST" onsubmit="return confirm('Hapus pesan ini?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-custom shadow-sm" 
                                                style="border-radius: 8px;"
                                                title="Hapus Pesan">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="bi bi-envelope-open fs-1 opacity-25 d-block mb-3"></i>
                                Tidak ada pesan masuk saat ini.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination Section --}}
            <div class="d-flex justify-content-between align-items-center p-4">
                <div class="small text-muted fw-medium">
                    Menampilkan {{ $messages->firstItem() }} - {{ $messages->lastItem() }} dari {{ $messages->total() }} pesan
                </div>
                <div class="custom-pagination">
                    {{ $messages->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Tambahkan Style CSS untuk konsistensi --}}
<style>
    /* Warna Custom Ungu */
    .btn-outline-custom {
        color: #432356;
        border-color: #432356;
    }
    .btn-outline-custom:hover {
        background-color: #432356;
        color: white;
    }

    /* Override Pagination */
    .custom-pagination .page-link {
        color: #432356;
        border: none;
        border-radius: 8px;
        margin: 0 2px;
    }
    .custom-pagination .page-item.active .page-link {
        background-color: #432356 !important;
        border-color: #432356 !important;
        color: white !important;
    }
    
    /* Baris yang belum dibaca sedikit lebih tebal */
    tr.bg-light-subtle td {
        font-weight: 500;
    }

    .table-hover tbody tr:hover {
        background-color: rgba(67, 35, 86, 0.03);
        transition: 0.2s;
    }
</style>
@endsection