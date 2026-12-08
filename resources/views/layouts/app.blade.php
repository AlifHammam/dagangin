<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Beranda') | DagangIN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --brand: #1F3A5F; }
        .sidebar { background: var(--brand); width: 240px; min-height: 100vh; }
        .menu .nav-link { color: #cfd8e6; }
        .menu .nav-link:hover,
        .menu .nav-link.active { background: rgba(255, 255, 255, .15); color: #fff; }
    </style>
    @stack('styles')
</head>
<body class="bg-light">

{{-- Bar atas khusus tampilan HP --}}
<nav class="navbar navbar-dark d-md-none" style="background: var(--brand)">
    <div class="container-fluid">
        <span class="navbar-brand">DagangIN</span>
        <button class="navbar-toggler" type="button"
                data-bs-toggle="offcanvas" data-bs-target="#menuMobile">
            <span class="navbar-toggler-icon"></span>
        </button>
    </div>
</nav>

<div class="d-flex">
    {{-- Menu samping (laptop) --}}
    <aside class="sidebar d-none d-md-flex flex-column p-3">
        <h5 class="text-white mb-4">DagangIN</h5>
        @include('layouts.menu')
    </aside>

    <div class="flex-grow-1">
        <header class="bg-white border-bottom px-4 py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0">@yield('title')</h5>
            <span class="text-muted">{{ auth()->user()->name ?? 'Pengguna' }}</span>
        </header>

        <main class="p-4">
            {{-- Pesan standar untuk semua halaman --}}
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="text-center text-muted small py-3">
            &copy; 2026 DagangIN - Kelompok 11
        </footer>
    </div>
</div>

{{-- Menu geser (HP) --}}
<div class="offcanvas offcanvas-start" tabindex="-1" id="menuMobile"
     style="background: var(--brand); width: 240px">
    <div class="offcanvas-header">
        <h5 class="text-white mb-0">DagangIN</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
        @include('layouts.menu')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>