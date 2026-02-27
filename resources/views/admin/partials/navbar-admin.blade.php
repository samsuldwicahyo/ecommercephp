<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm px-4 py-3">
    <div class="container-fluid d-flex justify-content-between align-items-center p-0">

        {{-- Sisi Kiri: Greeting --}}
        <div class="header-left">
            <h4 class="fw-bold m-0 text-dark">Hello, {{ Auth::user()->name }}</h4>
        </div>

        {{-- Sisi Kanan: Search & Icons --}}
        <div class="header-right d-flex align-items-center gap-3">

            {{-- Search Bar --}}
            <div class="position-relative d-none d-md-block">
                <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                <input type="text" class="form-control ps-5 border-0 bg-light rounded-pill"
                    placeholder="Search your products" style="width: 280px; height: 45px;">
            </div>

            {{-- Notification Bell --}}
            <div class="dropdown mx-2">
                <button class="btn border-0 position-relative p-2" type="button" data-bs-toggle="dropdown">
                    <i class="bi bi-bell fs-5 text-muted"></i>
                    @if($unreadCount > 0)
                        <span
                            class="position-absolute top-0 start-100 translate-middle mt-2 me-2 p-1 bg-danger border border-light rounded-circle"></span>
                    @endif
                </button>

                <ul class="dropdown-menu dropdown-menu-end shadow border-0 py-2"
                    style="width: 320px; border-radius: 12px;">
                    <li class="px-3 py-2">
                        <h6 class="mb-0 fw-bold text-dark">Aktivitas Terbaru</h6>
                    </li>

                    <div style="max-height: 350px; overflow-y: auto;">
                        @forelse($notifications as $notif)
                            <li>
                                <a class="dropdown-item px-3 py-2 d-flex align-items-center gap-3"
                                    href="{{ $notif->order_id ? route('admin.orders.show', $notif->order_id) : '#' }}"
                                    style="white-space: normal;">

                                    {{-- Dot Indicator --}}
                                    <div class="bg-{{ $notif->color ?? 'primary' }} rounded-circle"
                                        style="width: 10px; height: 10px; flex-shrink: 0;"></div>

                                    <div class="w-100">
                                        {{-- Baris 1: Judul/ID Pesanan --}}
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="fw-bold small text-dark">{{ $notif->title }}</span>
                                            <small class="text-muted" style="font-size: 0.65rem;">
                                                {{ $notif->created_at->diffForHumans() }}
                                            </small>
                                        </div>

                                        {{-- Baris 2: Deskripsi/Nama Pemesan --}}
                                        <p class="mb-0 text-muted small mt-1" style="font-size: 0.75rem; line-height: 1.2;">
                                            {{ $notif->desc }}
                                        </p>
                                    </div>
                                </a>
                            </li>
                        @empty
                            <li class="p-4 text-center">
                                <p class="text-muted small m-0">Belum ada aktivitas baru</p>
                            </li>
                        @endforelse
                    </div>

                    <li class="mt-2 px-3 text-center">
                        <a href="#"
                            class="text-decoration-none small fw-bold text-primary d-block py-2 bg-light rounded-3">
                            Lihat Semua Aktivitas
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Profile --}}
            <div class="d-flex align-items-center gap-3 ps-2 border-start">
                <div class="text-end d-none d-lg-block">
                    <p class="small fw-bold m-0 leading-tight">{{ Auth::user()->name }}</p>
                    <p class="text-muted m-0" style="font-size: 0.75rem;">Admin</p>
                </div>
                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=432356&color=fff"
                    class="rounded-circle shadow-sm" width="40" height="40" alt="Profile Avatar">
            </div>

        </div>
    </div>
</nav>