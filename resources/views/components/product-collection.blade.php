<section class="container my-5 py-5">
    {{-- Header Section --}}
    <div class="text-center mb-5">
        <p class="text-dark fw-bold mb-1 small d-flex align-items-center justify-content-center text-uppercase"
            style="letter-spacing: 2px;">
            <span class="d-inline-block me-2" style="width: 20px; height: 2px; background-color: #ffc107;"></span>
            Koleksi Kami
        </p>
        <h2 class="fw-bold display-5">Produk Terbaru</h2>
    </div>

    {{-- Filter Navigation --}}
    <div class="d-flex justify-content-center mb-5 flex-wrap gap-3">
        <button class="filter-btn btn btn-dark rounded-pill px-4 py-2 active" data-filter="all">Semua Produk</button>
        <button class="filter-btn btn btn-outline-dark rounded-pill px-4 py-2" data-filter="terbaru">Produk
            Terbaru</button>
        <button class="filter-btn btn btn-outline-dark rounded-pill px-4 py-2" data-filter="best_seller">Best
            Sellers</button>
        <button class="filter-btn btn btn-outline-dark rounded-pill px-4 py-2" data-filter="unggulan">Produk
            Unggulan</button>
    </div>

    {{-- Container Produk (Berikan ID) --}}
    <div id="product-container" class="d-flex overflow-auto gap-4 pb-4 custom-scroll" style="scroll-behavior: smooth;">
        @include('components.product_list') {{-- Kita pindahkan list produk ke file terpisah --}}
    </div>
</section>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).on('click', '.filter-btn', function (e) {
        e.preventDefault();

        let filter = $(this).data('filter');
        let btn = $(this);

        // Ubah tampilan tombol aktif
        $('.filter-btn').removeClass('btn-dark text-white active').addClass('btn-outline-dark');
        btn.removeClass('btn-outline-dark').addClass('btn-dark text-white active');

        // Berikan efek loading transparan pada container
        $('#product-container').css('opacity', '0.5');

        $.ajax({
            url: "{{ route('home') }}",
            type: "GET",
            data: { filter: filter },
            success: function (response) {
                // Ganti isi container dengan HTML baru dari partial
                $('#product-container').html(response);
                $('#product-container').css('opacity', '1');
            },
            error: function () {
                alert('Gagal memuat produk.');
                $('#product-container').css('opacity', '1');
            }
        });
    });
</script>

<style>
    /* Menghilangkan scrollbar tapi tetap bisa di-scroll */
    .custom-scroll::-webkit-scrollbar {
        height: 6px;
    }

    .custom-scroll::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }

    .custom-scroll::-webkit-scrollbar-thumb {
        background: #432356;
        border-radius: 10px;
    }

    .card:hover img {
        transform: scale(1.05);
    }
</style>