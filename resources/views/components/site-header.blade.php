<header class="sticky-top shadow-sm">

    {{-- ================= TOP BAR ================= --}}
    <div class="bg-dark text-white small py-1" style="background-color:#432356 !important;">
        <div class="container">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center">

                <div class="d-none d-sm-block">
                    <span>Call Us: +62 823-2828-5787</span>
                </div>

                <div class="text-center py-1 py-sm-0">
                    <span style="font-size: 0.85rem;">
                        @guest
                            Sign up and GET 25% OFF for your first order.
                            <a href="{{ route('login') }}" class="text-warning text-decoration-none fw-bold ms-1">
                                Sign In
                            </a>
                        @endguest

                        @auth
                            Welcome back,
                            <span class="fw-bold text-warning">{{ Auth::user()->name }}</span>!
                        @endauth
                    </span>
                </div>

                <div class="d-flex gap-3 align-items-center mt-1 mt-sm-0">
                    <a href="#" class="text-white hover-opacity"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="text-white hover-opacity"><i class="bi bi-tiktok"></i></a>
                    <a href="#" class="text-white hover-opacity"><i class="bi bi-facebook"></i></a>
                    <a href="tel:+6282328285787" class="text-white d-sm-none">
                        <i class="bi bi-telephone-fill"></i>
                    </a>
                </div>

            </div>
        </div>
    </div>

    {{-- ================= NAVBAR ================= --}}
    <nav class="navbar navbar-expand-lg navbar-light bg-white">
        <div class="container">

            {{-- Logo --}}
            <a class="navbar-brand fw-bold fs-4" href="{{ url('/') }}">
                IU PARFUME
            </a>

            {{-- Mobile Toggle --}}
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            {{-- Menu --}}
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link active" href="{{ route('home') }}">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('shop.index') }}">Katalog</a></li>
                    <!--<li class="nav-item"><a class="nav-link" href="#">Kategori</a></li>-->
                    <li class="nav-item"><a class="nav-link" href="{{ route('about.us') }}">Tentang Kami</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('contact.us') }}">Hubungi Kami</a></li>
                </ul>

                {{-- ================= RIGHT ICONS ================= --}}
                <div class="d-flex align-items-center">

                    {{-- SEARCH --}}
                    <div class="d-flex align-items-center justify-content-end">
                        <div class="search-wrapper position-relative me-0">

                            <input type="text" id="search-input" class="search-input form-control rounded-pill"
                                placeholder="Cari parfum..." autocomplete="off">

                            <label for="search-input" class="search-icon-label mb-0">
                                <i class="bi bi-search fs-4"></i>
                            </label>

                            <div id="search-result" class="search-dropdown shadow rounded d-none">
                            </div>

                        </div>
                    </div>

                    {{-- CART --}}
                    @php
                        $cartCount = Auth::check()
                            ? \App\Models\CartItem::where('user_id', Auth::id())->sum('quantity')
                            : 0;
                    @endphp

                    <a href="{{ route('cart.index') }}" class="nav-link me-3 text-dark position-relative">
                        <i class="bi bi-cart3 fs-4"></i>

                        @if($cartCount > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                                style="font-size:0.65rem; padding:0.25em 0.45em;">
                                {{ $cartCount > 99 ? '99+' : $cartCount }}
                            </span>
                        @endif
                    </a>

                    {{-- ACCOUNT --}}
                    <a href="{{ route('account.index') }}" class="nav-link text-dark" title="My Account">
                        <i class="bi bi-person-circle fs-4"></i>
                    </a>

                </div>
            </div>
        </div>
    </nav>

</header>

<script>
    const input = document.getElementById('search-input');
    const resultBox = document.getElementById('search-result');
    let debounceTimer;

    input.addEventListener('input', function () {
        clearTimeout(debounceTimer);
        const keyword = this.value.trim();

        if (keyword.length < 2) {
            resultBox.classList.add('d-none');
            return;
        }

        debounceTimer = setTimeout(() => {
            fetch(`/shop/search?keyword=${encodeURIComponent(keyword)}`)
                .then(res => res.json())
                .then(data => {
                    let html = '';
                    if (data.length === 0) {
                        html = `<div class="p-3 text-muted text-center small">Produk tidak ditemukan</div>`;
                    } else {
                        data.forEach(item => {
                            html += `
                            <a href="${item.url}" class="d-flex align-items-center p-2 border-bottom text-decoration-none text-dark search-item">
                                <img src="${item.image}" alt="${item.name}" class="rounded me-2" style="width: 40px; height: 40px; object-fit: cover;">
                                <div class="overflow-hidden">
                                    <div class="fw-semibold small text-truncate">${item.name}</div>
                                    <div class="text-primary small" style="font-size: 0.75rem;">${item.price}</div>
                                </div>
                            </a>`;
                        });
                    }
                    resultBox.innerHTML = html;
                    resultBox.classList.remove('d-none');
                })
                .catch(err => console.error("Search error:", err));
        }, 300);
    });

    // Menutup box jika klik di luar
    document.addEventListener('click', function (e) {
        if (!input.contains(e.target) && !resultBox.contains(e.target)) {
            resultBox.classList.add('d-none');
        }
    });

    // Munculkan kembali hasil jika input difokuskan dan sudah ada isinya
    input.addEventListener('focus', () => {
        if (input.value.trim().length >= 2) {
            resultBox.classList.remove('d-none');
        }
    });

    // Pastikan dropdown tidak tertutup saat item di dalamnya diklik
    resultBox.addEventListener('mousedown', (e) => {
        e.preventDefault();
    });
</script>

<style>
    /* Kontainer utama */
    .search-wrapper {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        width: 40px; 
        transition: width 0.4s ease;
    }

    .search-wrapper:focus-within {
        width: 280px; /* Lebar saat terbuka */
    }

    .search-input {
        width: 100%;
        padding-right: 40px !important;
        opacity: 0;
        cursor: pointer;
        transition: opacity 0.2s;
        border: 1px solid #432356;
    }

    .search-wrapper:focus-within .search-input {
        opacity: 1;
        cursor: text;
    }

    .search-icon-label {
        position: absolute;
        right: 12px;
        color: #432356;
        pointer-events: none;
    }

    /* DROPDOWN HASIL PENCARIAN */
    .search-dropdown {
        position: absolute;
        top: calc(100% + 10px); /* Muncul tepat di bawah input */
        left: 0;
        right: 0; /* Menyesuaikan lebar input saat melebar */
        background: white;
        max-height: 320px;
        overflow-y: auto;
        z-index: 9999;
        border: 1px solid #eee;
    }

    .search-item:hover {
        background-color: #f8f1ff;
    }
</style>