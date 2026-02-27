@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    {{-- Back Button --}}
    <div class="mb-4">
        <a href="{{ route('admin.contacts.index') }}" class="btn btn-link text-decoration-none p-0 fw-bold" style="color: #432356;">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Pesan
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                {{-- Header Card --}}
                <div class="card-header bg-white border-bottom p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="badge rounded-pill mb-2" style="background-color: rgba(67, 35, 86, 0.1); color: #432356;">
                                Subjek Pesan
                            </div>
                            <h4 class="fw-bold text-dark mb-1">{{ $message->subject }}</h4>
                            <p class="text-muted small mb-0">
                                <i class="bi bi-calendar3 me-1"></i> {{ $message->created_at->format('d F Y, H:i') }} WIB 
                                <span class="mx-2">•</span> 
                                <span class="text-custom fw-medium">{{ $message->created_at->diffForHumans() }}</span>
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Sender Profile Section --}}
                <div class="card-body bg-light-subtle border-bottom px-4 py-3">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle me-3 d-flex align-items-center justify-content-center fw-bold text-white shadow-sm"
                             style="width: 45px; height: 45px; background-color: #432356;">
                            {{ substr($message->name ?? 'U', 0, 1) }}
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0 text-dark">{{ $message->name }}</h6>
                            <p class="text-muted small mb-0">{{ $message->email }}</p>
                        </div>
                    </div>
                </div>

                {{-- Message Content --}}
                <div class="card-body p-4">
                    <label class="text-muted small text-uppercase fw-bold mb-3" style="letter-spacing: 1px;">Isi Pesan:</label>
                    <div class="message-text p-4 rounded-4 bg-light border" style="white-space: pre-wrap; line-height: 1.6; color: #333;">{{ $message->message }}</div>
                </div>

                {{-- Action Footer --}}
                <div class="card-footer bg-white border-top-0 p-4 pt-0">
                    <div class="d-flex gap-2">
                        <a href="mailto:{{ $message->email }}" class="btn btn-custom px-4 py-2 rounded-3 shadow-sm">
                            <i class="bi bi-reply-fill me-2"></i> Balas Pesan Sekarang
                        </a>
                        
                        <form action="{{ route('admin.contacts.destroy', $message->id) }}" method="POST" onsubmit="return confirm('Hapus pesan ini secara permanen?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger px-3 py-2 rounded-3">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        {{-- Sidebar Info (Optional) --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 text-center">
                <i class="bi bi-shield-check fs-1 text-custom mb-3"></i>
                <h6 class="fw-bold">Tips Keamanan</h6>
                <p class="small text-muted">Selalu pastikan untuk membalas pesan pelanggan menggunakan bahasa yang sopan dan profesional melalui email resmi perusahaan.</p>
                <hr>
                <div class="text-start">
                    <p class="small mb-1"><strong>Status Moderasi:</strong></p>
                    <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 w-100">
                        <i class="bi bi-check-circle me-1"></i> Pesan Terverifikasi
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .text-custom { color: #432356 !important; }
    .btn-custom { 
        background-color: #432356; 
        color: white; 
        border: none;
        transition: 0.3s;
    }
    .btn-custom:hover { 
        background-color: #2d173a; 
        color: white;
        transform: translateY(-2px);
    }
    .message-text {
        font-size: 0.95rem;
        min-height: 200px;
    }
    .bg-light-subtle {
        background-color: #fcfaff !important;
    }
</style>
@endsection