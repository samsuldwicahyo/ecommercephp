@extends('layouts.admin')

@section('title', 'User Management')

@section('content')
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        
        {{-- Toolbar: Search, Dropdown, Export --}}
        <div class="mb-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
            {{-- Search Bar --}}
            <div class="input-group shadow-sm" style="max-width: 350px;">
                <span class="input-group-text bg-white border-end-0 text-muted">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text" class="form-control border-start-0 ps-0" placeholder="Cari nama atau email user...">
            </div>

            {{-- Controls --}}
            <div class="d-flex align-items-center gap-2">
                <select class="form-select shadow-sm" style="width: 80px;">
                    <option value="10">10</option>
                    <option value="20">20</option>
                    <option value="50">50</option>
                </select>

                <a href="#" class="btn btn-outline-custom fw-bold px-3 shadow-sm">
                    <i class="bi bi-box-arrow-up me-1"></i> Export
                </a>
            </div>
        </div>

        {{-- Table --}}
        <div class="table-responsive">
            <table class="table align-middle table-hover border-top">
                <thead class="bg-light">
                    <tr class="small text-uppercase text-secondary">
                        <th class="py-3 px-3" style="width: 40px;">
                            <input type="checkbox" class="form-check-input custom-check">
                        </th>
                        <th class="py-3">Customer</th>
                        <th class="py-3 d-none d-sm-table-cell text-center">ID</th>
                        <th class="py-3 d-none d-md-table-cell text-center">Orders</th>
                        <th class="py-3 d-none d-md-table-cell">Total Spent</th>
                        <th class="py-3 d-none d-sm-table-cell text-center">Role</th>
                        <th class="py-3 d-none d-lg-table-cell">Joined Date</th>
                        <th class="py-3 text-center" style="width: 80px;">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($users as $user)
                        <tr class="small border-bottom">
                            <td class="px-3">
                                <input type="checkbox" class="form-check-input custom-check">
                            </td>

                            {{-- Customer Profile --}}
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-circle me-3 text-white fw-bold d-flex align-items-center justify-content-center shadow-sm"
                                         style="width: 42px; height: 42px; background-color: #432356; border-radius: 50%;">
                                        {{ substr($user->name, 0, 1) }}
                                    </div>
                                    <div class="d-flex flex-column">
                                        <span class="fw-bold text-dark">{{ $user->name }}</span>
                                        <span class="text-muted small">{{ $user->email }}</span>
                                    </div>
                                </div>
                            </td>

                            {{-- ID --}}
                            <td class="text-center text-muted d-none d-sm-table-cell">#{{ $user->id }}</td>

                            {{-- Orders --}}
                            <td class="text-center d-none d-md-table-cell">
                                <span class="badge bg-light text-dark border px-3 rounded-pill">{{ $user->orders_count ?? 0 }}</span>
                            </td>

                            {{-- Total Spent --}}
                            <td class="fw-bold text-dark d-none d-md-table-cell">
                                @if($user->total_spent > 0)
                                    Rp {{ number_format($user->total_spent, 0, ',', '.') }}
                                @else
                                    <span class="text-muted fw-normal">Rp 0</span>
                                @endif
                            </td>

                            {{-- Role --}}
                            <td class="text-center d-none d-sm-table-cell">
                                @if ($user->role == 1)
                                    <span class="badge rounded-pill px-3" style="background-color: #432356;">Admin</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary rounded-pill px-3">User</span>
                                @endif
                            </td>

                            {{-- Date Joined --}}
                            <td class="text-muted d-none d-lg-table-cell">{{ $user->created_at->format('M d, Y') }}</td>

                            {{-- Actions --}}
                            <td class="text-center">
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-light rounded-circle shadow-sm" type="button" data-bs-toggle="dropdown">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 p-2">
                                        <li>
                                            <a class="dropdown-item rounded-2 py-2" href="{{ route('admin.users.show', $user->id) }}">
                                                <i class="bi bi-eye text-primary me-2"></i> View Details
                                            </a>
                                        </li>
                                        <li>
                                            <hr class="dropdown-divider opacity-50">
                                        </li>
                                        <li>
                                            <button type="button" class="dropdown-item rounded-2 py-2 text-danger"
                                                data-bs-toggle="modal" data-bs-target="#deleteUserModal{{ $user->id }}">
                                                <i class="bi bi-trash me-2"></i> Delete User
                                            </button>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center mt-4 px-2">
            <p class="small text-secondary mb-0">
                Showing <b>{{ $users->firstItem() }}</b> to <b>{{ $users->lastItem() }}</b> of <b>{{ $users->total() }}</b> entries
            </p>
            <div>
                {{ $users->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>

<style>
    /* Custom Styling for Theme Alignment */
    .btn-outline-custom {
        border-color: #432356;
        color: #432356;
    }
    .btn-outline-custom:hover {
        background-color: #432356;
        color: white;
    }
    .page-item.active .page-link {
        background-color: #432356 !important;
        border-color: #432356 !important;
    }
    .page-link {
        color: #432356;
    }
    .custom-check:checked {
        background-color: #432356;
        border-color: #432356;
    }
    /* Menghapus navigasi manual ul/li yang Anda tulis karena sudah ada di $users->links() */
</style>

@foreach($users as $user)
    @include('admin.users.partials.delete-modal', ['user' => $user])
@endforeach

@endsection