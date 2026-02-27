<div class="sidebar d-flex flex-column bg-white shadow-sm border-end"
    style="width: 250px; min-height: 100vh; position: fixed; top: 0; left: 0; z-index: 1000;">
    
    <div class="p-4 border-bottom">
        <h4 class="fw-bold text-dark mb-0">
            <i class="bi bi-gear-fill me-2 text-primary"></i>
            Admin Panel
        </h4>
    </div>

    <ul class="nav flex-column p-3 flex-grow-1">
        {{-- Dashboard --}}
        <li class="nav-item mb-1">
            <a href="{{ route('admin.dashboard') }}" class="nav-link text-dark py-2 rounded-3 small 
               {{ Request::routeIs('admin.dashboard') ? 'active-menu' : 'hover-bg-light' }}">
                <i class="bi bi-grid-fill me-3"></i> Dashboard
            </a>
        </li>

        {{-- Products --}}
        <li class="nav-item mb-1">
            <a href="{{ route('admin.products.index') }}" class="nav-link text-dark py-2 rounded-3 small 
               {{ Request::routeIs('admin.products.*') ? 'active-menu' : 'hover-bg-light' }}">
                <i class="bi bi-box-seam-fill me-3"></i> Products
            </a>
        </li>

        {{-- Orders --}}
        <li class="nav-item mb-1">
            <a href="{{ route('admin.orders.index') }}" class="nav-link text-dark py-2 rounded-3 small 
               {{ Request::routeIs('admin.orders.*') ? 'active-menu' : 'hover-bg-light' }}">
                <i class="bi bi-bag-check-fill me-3"></i> Orders
            </a>
        </li>

        {{-- Reviews --}}
        <li class="nav-item mb-1">
            <a href="{{ route('admin.reviews.index') }}" class="nav-link text-dark py-2 rounded-3 small 
               {{ Request::routeIs('admin.reviews.*') ? 'active-menu' : 'hover-bg-light' }}">
                <i class="bi bi-star-half me-3"></i> Reviews
            </a>
        </li>

        <li class="nav-item mb-1">
            <a href="{{ route('admin.flash-sale.edit') }}" class="nav-link text-dark py-2 rounded-3 small 
               {{ Request::routeIs('admin.flash-sale.*') ? 'active-menu' : 'hover-bg-light' }}">
                <i class="bi bi-lightning-charge-fill me-3 text-warning"></i> Flash Sale
            </a>
        </li>

        <li class="nav-item mb-1">
            <a href="{{ route('admin.coupons.edit') }}" class="nav-link text-dark py-2 rounded-3 small 
               {{ Request::routeIs('admin.coupons*') ? 'active-menu' : 'hover-bg-light' }}">
                <i class="bi bi-ticket-perforated-fill me-3 text-primary"></i> Kupon Diskon
            </a>
        </li>

        {{-- Users --}}
        <li class="nav-item mb-1">
            <a href="{{ route('admin.users.index') }}" class="nav-link text-dark py-2 rounded-3 small 
               {{ Request::routeIs('admin.users.*') ? 'active-menu' : 'hover-bg-light' }}">
                <i class="bi bi-people-fill me-3"></i> Users
            </a>
        </li>

        {{-- Messages --}}
        <li class="nav-item mb-1">
            <a href="{{ route('admin.contacts.index') }}" class="nav-link text-dark py-2 rounded-3 small 
               {{ Request::routeIs('admin.contacts.*') ? 'active-menu' : 'hover-bg-light' }}">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <i class="bi bi-envelope-fill me-3"></i> Messages
                    </div>
                    @php $unreadCount = \App\Models\Contact::where('status', 'unread')->count(); @endphp
                    @if($unreadCount > 0)
                        <span class="badge rounded-pill bg-danger" style="font-size: 0.7rem;">{{ $unreadCount }}</span>
                    @endif
                </div>
            </a>
        </li>
    </ul>

    <div class="p-3 border-top mt-auto">
        <div class="dropdown">
            <a href="#" class="nav-link text-dark py-2 rounded-3 small d-flex align-items-center justify-content-between dropdown-toggle no-caret hover-bg-light" 
               id="settingsDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                <div>
                    <i class="bi bi-gear-fill me-3"></i> Settings
                </div>
                <i class="bi bi-chevron-up small"></i>
            </a>
            <ul class="dropdown-menu shadow border-0 p-2 mb-2 w-100" aria-labelledby="settingsDropdown">
                <li>
                    <a class="dropdown-item rounded-2 py-2 small" href="#">
                        <i class="bi bi-person me-2"></i> Profile
                    </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item rounded-2 py-2 small text-danger">
                            <i class="bi bi-box-arrow-right me-2"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</div>

<div class="sidebar-padding" style="width: 250px; height: 1px;"></div>

<style>
    :root {
        --primary-color: #432356;
        --active-bg: #f3efff;
    }

    /* Menghilangkan panah default dropdown bootstrap jika ingin tampilan bersih */
    .no-caret::after {
        display: none;
    }

    .text-primary { color: var(--primary-color) !important; }

    .active-menu {
        background-color: var(--active-bg) !important;
        color: var(--primary-color) !important;
        font-weight: 600;
    }

    .hover-bg-light:hover {
        background-color: #f8f9fa;
    }

    .nav-link {
        transition: all 0.25s ease;
        display: block;
    }

    /* Animasi sederhana untuk dropdown */
    .dropdown-menu {
        animation: slideUp 0.3s ease-out;
    }

    @keyframes slideUp {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>