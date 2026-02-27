@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                {{-- Card Header --}}
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="mb-0 fw-bold text-dark">
                        <i class="bi bi-ticket-perforated-fill text-primary me-2"></i> Pengaturan Kupon Diskon
                    </h5>
                </div>
                
                <div class="card-body p-4">
                    {{-- Alert Success --}}
                    @if(session('success'))
                        <div class="alert alert-success border-0 shadow-sm mb-4">
                            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('admin.coupons.update') }}" method="POST">
                        @csrf 
                        @method('PUT')
                        
                        {{-- Hidden ID --}}
                        <input type="hidden" name="id" value="{{ $coupon->id ?? '' }}">

                        <div class="row g-4">
                            {{-- Row 1: Kode & Waktu --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-secondary small text-uppercase">Kode Kupon</label>
                                <input type="text" name="code" class="form-control fw-bold text-uppercase @error('code') is-invalid @enderror" 
                                       value="{{ old('code', $coupon->code ?? '') }}" placeholder="CONTOH: HEMAT20" required>
                                @error('code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-secondary small text-uppercase">Waktu Berakhir</label>
                                <input type="datetime-local" name="expiry_date" class="form-control @error('expiry_date') is-invalid @enderror" 
                                       value="{{ isset($coupon->expiry_date) ? \Carbon\Carbon::parse($coupon->expiry_date)->format('Y-m-d\TH:i') : '' }}" required>
                                @error('expiry_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            {{-- Row 2: Tipe, Nilai, & Limit --}}
                            <div class="col-md-4">
                                <label class="form-label fw-semibold text-secondary small text-uppercase">Tipe Potongan</label>
                                <select name="type" class="form-select shadow-sm">
                                    <option value="percent" {{ old('type', $coupon->type ?? '') == 'percent' ? 'selected' : '' }}>Persentase (%)</option>
                                    <option value="fixed" {{ old('type', $coupon->type ?? '') == 'fixed' ? 'selected' : '' }}>Nominal Tetap (Rp)</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold text-secondary small text-uppercase">Nilai Potongan</label>
                                <div class="input-group">
                                    <input type="number" name="value" class="form-control @error('value') is-invalid @enderror" 
                                           value="{{ old('value', $coupon->value ?? 0) }}" required>
                                </div>
                                @error('value') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold text-secondary small text-uppercase">Limit Pemakaian</label>
                                <input type="number" name="limit" class="form-control" 
                                       value="{{ old('limit', $coupon->limit ?? 100) }}" placeholder="Contoh: 100">
                            </div>

                            {{-- Row 3: Status --}}
                            <div class="col-12">
                                <div class="bg-light p-3 rounded-3 border">
                                    <label class="form-label fw-semibold text-secondary small text-uppercase d-block">Status Kupon</label>
                                    <div class="form-check form-switch mt-1">
                                        <input class="form-check-input" type="checkbox" name="is_active" value="1" 
                                               {{ ($coupon->is_active ?? true) ? 'checked' : '' }} id="statusSwitch">
                                        <label class="form-check-label fw-medium" for="statusSwitch text-dark">
                                            Aktifkan kupon agar dapat digunakan oleh pelanggan
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4 opacity-25">

                        {{-- Action Buttons --}}
                        <div class="d-flex justify-content-end gap-2">
                            <button type="submit" class="btn btn-primary px-5 py-2 fw-bold shadow-sm border-0" style="background-color:#432356;">
                                <i class="bi bi-save2 me-2"></i> Simpan pengaturan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection