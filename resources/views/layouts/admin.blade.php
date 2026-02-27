<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard')</title>

    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons (cukup satu saja, pilih ini yang versi terbaru) --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    {{-- Custom Admin CSS --}}
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">

    {{-- Custom Timeline CSS --}}
    <style>
        .timeline {
            border-left: 2px solid #e9ecef;
            padding-left: 1.5rem;
        }
        .timeline-item {
            padding-bottom: 2rem;
        }
        .timeline-dot {
            left: -6px !important;
        }
        .timeline-item:last-child {
            padding-bottom: 0;
        }
    </style>
</head>

<body style="background:#f5f7fb">

    {{-- Sidebar --}}
    @include('admin.partials.sidebar')

    <div class="main-content" style="margin-left:250px;">
        @include('admin.partials.navbar-admin')

        <div class="container-fluid py-4">
            @yield('content')
        </div>
    </div>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Extra Script --}}
    @yield('scripts')
</body>
</html>
