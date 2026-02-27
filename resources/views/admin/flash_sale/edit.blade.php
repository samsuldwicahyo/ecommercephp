@extends('layouts.admin')

@section('content')

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="mb-0 fw-bold text-dark">
                        <i class="bi bi-lightning-charge-fill text-warning me-2"></i> Pengaturan Flash Sale
                    </h5>
                    <p class="text-muted small mb-0">Kelola banner promosi dan waktu hitung mundur di halaman utama.</p>
                </div>
                
                <div class="card-body p-4">
                    {{-- Alert Success --}}
                    @if(session('success'))
                        <div class="alert alert-success border-0 shadow-sm mb-4">
                            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('admin.flash-sale.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf @method('PUT')
                        
                        <div class="row g-4">
                            {{-- Baris 1: Judul & Waktu --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-secondary">Judul Flash Sale</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-fonts"></i></span>
                                    <input type="text" name="title" class="form-control border-start-0" placeholder="Contoh: Flash Sale!" value="{{ $flashSale->title }}">
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-secondary">Waktu Berakhir (Countdown)</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-calendar-event"></i></span>
                                    <input type="datetime-local" name="end_time" class="form-control border-start-0" 
                                           value="{{ $flashSale->end_time ? $flashSale->end_time->format('Y-m-d\TH:i') : '' }}">
                                </div>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold text-secondary">Teks Diskon</label>
                                <input type="text" name="discount_text" class="form-control" placeholder="Contoh: Get 25% OFF - Limited Time" value="{{ $flashSale->discount_text }}">
                            </div>

                            {{-- Baris 2: Upload Gambar --}}
                            <div class="col-md-6">
                                <div class="p-3 border rounded-3 bg-light-subtle">
                                    <label class="form-label fw-semibold text-secondary d-block">Gambar Produk 1</label>
                                    @if($flashSale->image_1)
                                        <div class="mb-3">
                                            <img src="{{ asset('storage/' . $flashSale->image_1) }}" class="img-thumbnail rounded-3 shadow-sm" style="height: 150px; width: 100%; object-fit: cover;">
                                        </div>
                                    @endif
                                    <input type="file" name="image_1" class="form-control form-control-sm">
                                    <div class="form-text small text-muted mt-2">Format: JPG, PNG (Max 2MB). Rekomendasi 500x700px.</div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="p-3 border rounded-3 bg-light-subtle">
                                    <label class="form-label fw-semibold text-secondary d-block">Gambar Produk 2</label>
                                    @if($flashSale->image_2)
                                        <div class="mb-3">
                                            <img src="{{ asset('storage/' . $flashSale->image_2) }}" class="img-thumbnail rounded-3 shadow-sm" style="height: 150px; width: 100%; object-fit: cover;">
                                        </div>
                                    @endif
                                    <input type="file" name="image_2" class="form-control form-control-sm">
                                    <div class="form-text small text-muted mt-2">Format: JPG, PNG (Max 2MB). Rekomendasi 500x700px.</div>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4 opacity-25">

                        <div class="d-flex justify-content-end gap-2">
                            <button type="reset" class="btn btn-light px-4 fw-semibold border">Reset</button>
                            <button type="submit" class="btn btn-primary px-4 fw-semibold shadow-sm">
                                <i class="bi bi-save2 me-2"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Styling tambahan untuk mempercantik */
    .form-control:focus {
        box-shadow: none;
        border-color: #6610f2;
    }
    .input-group-text {
        color: #6c757d;
    }
    .card {
        border-radius: 1rem;
    }
    .btn-primary {
        background-color: #6610f2;
        border-color: #6610f2;
    }
    .btn-primary:hover {
        background-color: #520dc2;
        border-color: #520dc2;
    }
</style>

@endsection