<section class="container my-5 py-5">
    <div class="row mb-4">
        
        {{-- Kolom Kiri: Header Deals --}}
        <div class="col-lg-6 mb-4 mb-lg-0">
            <p class="text-dark fw-bold mb-1 d-flex align-items-center">
                <span class="d-inline-block me-2" style="width: 20px; height: 2px; background-color: #ffc107;"></span> 
                Penawaran Hari Ini
            </p>
            <h2 class="display-5 fw-bold">Penawaran Hari Ini</h2>
        </div>

        {{-- Kolom Kanan: Deskripsi Merek --}}
        <div class="col-lg-6 d-flex align-items-end">
            <p class="text-secondary">
                IU PARFUME adalah brand parfum lokal yang menghadirkan aroma eksklusif dengan kualitas premium, dikemas elegan.
            </p>
        </div>
    </div>

  
            @include('components.deal-card')
        
</section>