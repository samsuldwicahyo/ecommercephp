{{--
Partial View: Sidebar Navigasi Akun Pengguna
Variabel yang mungkin dibutuhkan: $active_tab (untuk menandai item yang aktif)
--}}

<div class="list-group shadow-sm rounded-3">

    {{-- Personal Information (Active/Default Tab) --}}
    <a href="{{ route('account.index') }}" class="list-group-item list-group-item-action py-3 fw-bold 
              @if(Route::currentRouteName() == 'account.index') text-white @else text-secondary @endif 
              d-flex align-items-center" style="background-color: {{ Route::currentRouteName() == 'account.index' ? '#F8B400' : 'white' }}; 
              border-color: {{ Route::currentRouteName() == 'account.index' ? '#F8B400' : '#e9ecef' }};">
        <i class="bi bi-person-fill me-2 fs-5"></i> Informasi Pribadi
    </a>

    {{-- My Orders --}}
    <a href="{{ route('account.orders') }}" class="list-group-item list-group-item-action py-3 fw-bold text-secondary">
        <i class="bi bi-bag-fill me-2 fs-5"></i> Pesanan Saya
    </a>

    {{-- Manage Address --}}
    <!-- <a href="{{ route('account.address') }}" class="list-group-item list-group-item-action py-3 fw-bold text-secondary">
        <i class="bi bi-geo-alt-fill me-2 fs-5"></i> Manage Address
    </a> -->

    {{-- Payment Method --}}
    <!-- <a href="{{ route('account.payment') }}" class="list-group-item list-group-item-action py-3 fw-bold text-secondary">
        <i class="bi bi-credit-card-fill me-2 fs-5"></i> Payment Method
    </a> -->

    {{-- Password Manager --}}
    <a href="{{ route('account.password') }}"
        class="list-group-item list-group-item-action py-3 fw-bold text-secondary">
        <i class="bi bi-key-fill me-2 fs-5"></i> Pengelola Kata Sandi
    </a>

    {{-- Logout --}}
    <a href="{{ route('account.logout.confirm') }}" class="list-group-item list-group-item-action py-3 fw-bold 
          @if(Route::currentRouteName() == 'account.logout.confirm') text-white @else text-secondary @endif 
          d-flex align-items-center" style="background-color: {{ Route::currentRouteName() == 'account.logout.confirm' ? '#F8B400' : 'white' }}; 
          border-color: {{ Route::currentRouteName() == 'account.logout.confirm' ? '#F8B400' : '#e9ecef' }};">
        <i class="bi bi-box-arrow-right me-2 fs-5"></i> Keluar
    </a>
</div>