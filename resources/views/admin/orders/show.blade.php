@extends('layouts.admin')

@section('content')
    {{-- Header Section --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">Order #{{ $order->order_number }}</h4>
            <p class="text-muted small mb-0">Kelola detail pesanan dan status pengambilan pelanggan.</p>
        </div>
        <div class="d-flex gap-2">
            <span class="badge rounded-pill px-3 py-2 bg-{{ $order->status == 'completed' ? 'success' : ($order->status == 'cancelled' ? 'danger' : 'warning') }}">
                <i class="bi bi-circle-fill me-1" style="font-size: 0.5rem;"></i> {{ strtoupper($order->status) }}
            </span>
            <span class="badge rounded-pill px-3 py-2 bg-info text-white">
                <i class="bi bi-credit-card me-1"></i> {{ strtoupper($order->payment_method) }}
            </span>
        </div>
    </div>

    <div class="row g-4">
        {{-- LEFT COLUMN: Order Details & Activity --}}
        <div class="col-lg-8">
            
            {{-- Order Items Table --}}
            <div class="card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3 text-secondary text-uppercase small">Rincian Produk</h6>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead class="bg-light">
                                <tr class="small text-uppercase text-secondary">
                                    <th class="ps-3">Produk</th>
                                    <th>Varian</th>
                                    <th class="text-center">QTY</th>
                                    <th class="text-end">Harga</th>
                                    <th class="text-end pe-3">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $calculatedSubtotal = 0; @endphp
                                @foreach ($order->items as $item)
                                    @php $calculatedSubtotal += ($item->price * $item->quantity); @endphp
                                    <tr>
                                        <td class="ps-3">
                                            <span class="fw-bold text-dark d-block">{{ $item->product_name }}</span>
                                            <span class="text-muted small">SKU: {{ $item->product->sku ?? '-' }}</span>
                                        </td>
                                        <td><span class="text-end pe-3 fw-bold text-dark">{{ $item->size ?? '-' }} ml</span></td>
                                        <td class="text-center">{{ $item->quantity }}</td>
                                        <td class="text-end">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                        <td class="text-end pe-3 fw-bold text-dark">
                                            Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Payment Summary --}}
                    <div class="row justify-content-end mt-4">
                        <div class="col-md-6 col-lg-5">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-secondary">Subtotal:</span>
                                <span class="fw-semibold">Rp {{ number_format($calculatedSubtotal, 0, ',', '.') }}</span>
                            </div>
                            @if ($order->discount > 0)
                                <div class="d-flex justify-content-between mb-2 text-danger">
                                    <span>Diskon:</span>
                                    <span class="fw-semibold">- Rp {{ number_format($order->discount, 0, ',', '.') }}</span>
                                </div>
                            @endif
                            <hr class="my-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <h6 class="fw-bold mb-0">Total Akhir:</h6>
                                <h5 class="fw-bold text-primary mb-0">Rp {{ number_format($order->total_price, 0, ',', '.') }}</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Pick Up Activity Timeline --}}
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-4 text-secondary text-uppercase small">Riwayat Aktivitas</h6>
                    <div class="timeline-container position-relative ps-2">
                        {{-- Vertical Line --}}
                        <div class="position-absolute h-100" style="left: 7px; width: 2px; background: #f0f0f0; top: 5px;"></div>

                        @forelse($order->activity()->latest()->get() as $activity)
                            <div class="timeline-item position-relative ps-4 mb-4">
                                <div class="position-absolute rounded-circle bg-{{ $activity->color }}"
                                    style="left: -18px; width: 14px; height: 14px; border: 3px solid #fff; box-shadow: 0 0 0 1px #eee; z-index: 1;">
                                </div>
                                <div class="d-flex justify-content-between align-items-start shadow-sm p-3 rounded-3 bg-white border border-light">
                                    <div>
                                        <h6 class="mb-1 fw-bold small text-dark">{{ $activity->title }}</h6>
                                        <p class="text-secondary small mb-0">{{ $activity->desc }}</p>
                                    </div>
                                    <span class="text-muted" style="font-size: 0.7rem;">
                                        <i class="bi bi-clock me-1"></i>{{ $activity->created_at->diffForHumans() }}
                                    </span>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-4">
                                <i class="bi bi-info-circle text-muted d-block mb-2" style="font-size: 1.5rem;"></i>
                                <p class="text-muted small mb-0">Belum ada aktivitas tercatat untuk pesanan ini.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        {{-- RIGHT COLUMN: Admin Action & Customer Info --}}
        <div class="col-lg-4">
            
            {{-- Update Status Card --}}
            <div class="card border-0 shadow-sm rounded-3 mb-4 overflow-hidden">
                <div class="card-header bg-warning border-0 py-3">
                    <h6 class="fw-bold mb-0 text-white text-uppercase small">Update Status</h6>
                </div>
                <div class="card-body p-4 bg-light">
                    <form action="{{ route('admin.orders.update', $order->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="small fw-bold text-secondary mb-2">Pilih Status Baru:</label>
                            <select name="status" class="form-select border-0 shadow-sm">
                                <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Menunggu Pengambilan</option>
                                <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Pembelian Selesai</option>
                                <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                            </select>
                        </div>
                        <button type="submit" style="background-color:#432356; color: white;" class="btn w-100 fw-bold shadow-sm py-2">
                            <i class="bi me-2"></i> Simpan Perubahan
                        </button>
                    </form>
                </div>
            </div>

            {{-- Customer Card --}}
            <div class="card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3 text-secondary text-uppercase small border-bottom pb-2">Data Pelanggan</h6>
                    <div class="d-flex align-items-center mb-3">
                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-3 fw-bold"
                            style="width: 48px; height: 48px; font-size: 1.2rem;">
                            {{ strtoupper(substr($order->first_name, 0, 1)) }}
                        </div>
                        <div>
                            <p class="fw-bold mb-0 text-dark">{{ $order->first_name }} {{ $order->last_name }}</p>
                            <p class="text-muted small mb-0 font-monospace">ID: #{{ $order->user_id ?? 'GUEST' }}</p>
                        </div>
                    </div>
                    <div class="small bg-light p-3 rounded-3">
                        <p class="mb-2"><i class="bi bi-envelope-at me-2 text-primary"></i> {{ $order->email }}</p>
                        <p class="mb-0"><i class="bi bi-whatsapp me-2 text-success"></i> {{ $order->phone }}</p>
                    </div>
                </div>
            </div>

            {{-- Pickup Location Card --}}
            <div class="card border-0 shadow-sm rounded-3 border-start border-4 border-primary">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3 text-primary text-uppercase small">
                        <i class="bi bi-geo-alt-fill me-2"></i>Titik Pengambilan
                    </h6>
                    <div class="bg-light p-3 rounded-3 small border">
                        <p class="fw-bold mb-1 text-dark">IU PARFUME</p>
                        <p class="text-secondary mb-0 line-height-sm">
                            Jl. Bumiayu - Bantarkawung Raya, Kalilangkap, Kec. Bumiayu, Brebes, Jawa Tengah.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection