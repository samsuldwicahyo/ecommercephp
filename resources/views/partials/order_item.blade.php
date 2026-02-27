{{-- partials/order_item.blade.php --}}
{{-- Digunakan untuk menampilkan baris produk dalam detail pesanan --}}

<div class="list-group-item d-flex justify-content-between align-items-center px-0">
    <div class="d-flex align-items-center">
        {{-- Image Placeholder --}}
        <div style="width: 50px; height: 50px; background-color: #e9ecef; border-radius: 4px;" class="me-3">
             
        </div>
        <div>
            <span class="fw-bold text-dark">{{ $name }}</span><br>
            <span class="text-secondary small">{{ $color }} | {{ $qty }} Qty.</span>
        </div>
    </div>
    <span class="fw-bold">${{ number_format($price, 2) }}</span>
</div>