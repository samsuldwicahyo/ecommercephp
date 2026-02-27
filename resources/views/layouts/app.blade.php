<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>

    {{-- 1. Link Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    {{-- Link Bootstrap Icons (Opsional, tapi disarankan untuk ikon) --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    {{-- Di sini Anda bisa menambahkan CSS kustom Anda: asset('css/app.css') --}}
    {{-- TAMBAHKAN CSS AOS DI SINI --}}
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @stack('scripts')
</head>

{{-- Letakkan sebelum </body> --}}
@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: "{{ session('success') }}",
        showConfirmButton: false,
        timer: 1500,
        borderRadius: '15px'
    });
</script>
@endif

@if(session('error'))
<script>
    Swal.fire({
        icon: 'error',
        title: 'Oops...',
        text: "{{ session('error') }}",
        confirmButtonColor: '#432356'
    });
</script>
@endif

<body>

    {{-- Bagian Navigasi/Header (Jika ingin diletakkan di layout) --}}
    @include('components.site-header')

    {{-- AREA KONTEN UTAMA --}}
    <main class="py-4">
        @yield('content')
    </main>

    @include('components.whatsapp-button')

    {{-- Bagian Footer (Jika ingin diletakkan di layout) --}}
    @include('components.site-footer')

    {{-- 2. Link Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>

    {{-- TAMBAHKAN JS AOS DI SINI --}}
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1000,
            once: true
        });
    </script>

    {{-- KODE JAVASCRIPT TAMBAHAN DIMULAI DI SINI --}}
    <script>
        document.querySelectorAll('.stop-link-propagation').forEach(button => {
            button.addEventListener('click', function (e) {
                // Menghentikan event klik agar tidak menjalar ke tag <a> parent
                e.stopPropagation();
                e.preventDefault();

                // Logika aksi (Add to Cart/Wishlist) akan ditulis di sini
                console.log('Aksi Ikon Berhasil Dipicu!');
            });
        });
    </script>

    <script>
        // 1. Logika Kuantitas +/-
        document.querySelectorAll('.quantity-btn').forEach(button => {
            button.addEventListener('click', function () {
                const action = this.getAttribute('data-action');
                const input = document.getElementById('quantity-input');
                let quantity = parseInt(input.value);

                if (action === 'plus') {
                    quantity = quantity < 99 ? quantity + 1 : 99;
                } else if (action === 'minus') {
                    quantity = quantity > 1 ? quantity - 1 : 1;
                }
                input.value = quantity;
            });
        });

        // 2. Logika Pemilihan Ukuran Botol
        document.querySelectorAll('.size-btn').forEach(button => {
            button.addEventListener('click', function () {
                // Hapus kelas 'active' dari semua tombol ukuran
                document.querySelectorAll('.size-btn').forEach(btn => {
                    btn.classList.remove('active');
                });

                // Tambahkan kelas 'active' ke tombol yang diklik
                this.classList.add('active');

                // Set nilai input hidden untuk submit form
                const selectedSize = this.getAttribute('data-size');
                document.getElementById('selected_size').value = selectedSize;
            });
        });
    </script>
    {{-- KODE JAVASCRIPT TAMBAHAN BERAKHIR DI SINI --}}

</body>

</html>