@php
    // Mengambil data flash sale yang aktif
    $sale = \App\Models\FlashSale::where('is_active', true)->first();
@endphp

@if($sale)
<section class="container my-5">
    <div class="row g-4">
        
        {{-- Kiri: Flash Sale Banner (Dinamis) --}}
        <div class="col-lg-6">
            <div class="card p-5 shadow-sm border-0 rounded-4 h-100 d-flex flex-column" style="background-color: #f7f7f7;">
                <div class="card-body text-center d-flex flex-column justify-content-center align-items-center h-100">
                    
                    {{-- Judul dan Subjudul dari Database --}}
                    <h2 class="display-4 fw-bold mb-3" style="color: #432356;">
                        {{ $sale->title }}
                    </h2>
                    <p class="lead fw-bold mb-5">
                        {{ $sale->discount_text }}
                    </p>
                    
                    {{-- Countdown Timer (Dinamis via JS) --}}
                    <div class="d-flex justify-content-center gap-4 align-items-center mb-5" 
                         id="flash-sale-timer" 
                         data-endtime="{{ $sale->end_time->format('Y/m/d H:i:s') }}">
                        
                        <div class="text-center">
                            <h3 class="display-6 fw-bold mb-0" id="t-days">00</h3>
                            <small class="text-secondary">Days</small>
                        </div>
                        <span class="fs-1 fw-light text-secondary">:</span>
                        
                        <div class="text-center">
                            <h3 class="display-6 fw-bold mb-0" id="t-hours">00</h3>
                            <small class="text-secondary">Hours</small>
                        </div>
                        <span class="fs-1 fw-light text-secondary">:</span>

                        <div class="text-center">
                            <h3 class="display-6 fw-bold mb-0" id="t-mins">00</h3>
                            <small class="text-secondary">Mins</small>
                        </div>
                        <span class="fs-1 fw-light text-secondary">:</span>

                        <div class="text-center">
                            <h3 class="display-6 fw-bold mb-0" id="t-secs">00</h3>
                            <small class="text-secondary">Sec</small>
                        </div>
                    </div>
                    
                    {{-- Tombol Shop Now --}}
                    <a href="{{ $sale->button_link }}" class="btn btn-lg text-white fw-bold rounded-pill px-5 py-3" style="background-color: #432356; border: none;">
                        Shop Now
                    </a>
                </div>
            </div>
        </div>
        
        {{-- Kanan: Gambar Produk 1 (Dinamis) --}}
        <div class="col-lg-3 col-md-6 d-none d-lg-block">
            <div class="card bg-secondary-subtle border-0 rounded-4 overflow-hidden p-0 h-100">
                <img src="{{ $sale->image_1 ? asset('storage/' . $sale->image_1) : asset('img/EMII.png') }}" 
                     alt="Flash Sale Product 1" 
                     class="img-fluid w-100 h-100" 
                     style="object-fit: cover;">
            </div>
        </div>
        
        {{-- Kanan: Gambar Produk 2 (Dinamis) --}}
        <div class="col-lg-3 col-md-6 d-none d-lg-block">
            <div class="card bg-secondary-subtle border-0 rounded-4 overflow-hidden p-0 h-100">
                <img src="{{ $sale->image_2 ? asset('storage/' . $sale->image_2) : asset('img/EMII.png') }}" 
                     alt="Flash Sale Product 2" 
                     class="img-fluid w-100 h-100" 
                     style="object-fit: cover;">
            </div>
        </div>

    </div>
</section>

{{-- Script Countdown --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const timerContainer = document.getElementById('flash-sale-timer');
        const endTimeStr = timerContainer.getAttribute('data-endtime');
        const countdownDate = new Date(endTimeStr).getTime();

        const x = setInterval(function() {
            const now = new Date().getTime();
            const distance = countdownDate - now;

            // Hitung Waktu
            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            // Tampilkan ke Elemen (dengan padStart agar selalu 2 digit, misal: 05)
            document.getElementById("t-days").innerHTML = days.toString().padStart(2, '0');
            document.getElementById("t-hours").innerHTML = hours.toString().padStart(2, '0');
            document.getElementById("t-mins").innerHTML = minutes.toString().padStart(2, '0');
            document.getElementById("t-secs").innerHTML = seconds.toString().padStart(2, '0');

            // Jika waktu habis
            if (distance < 0) {
                clearInterval(x);
                timerContainer.innerHTML = "<h4 class='text-danger fw-bold'>EXPIRED</h4>";
            }
        }, 1000);
    });
</script>
@endif