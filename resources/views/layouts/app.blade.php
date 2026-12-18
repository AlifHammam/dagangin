<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Beranda') | DagangIN</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --brand: #0B4392;
            --brand-dark: #0A2E6E;
            --accent: #FFD014;
            --accent-hover: #F5C200;
            --page-bg: #F3F6FB;
            --info-soft: #E2EEFE;
        }

        body {
            font-family: 'Plus Jakarta Sans', 'Segoe UI', system-ui, -apple-system, sans-serif;
            background-color: var(--page-bg);
            color: #1E293B;
        }

        .app-shell {
            min-height: 100vh;
            background: var(--page-bg);
            position: relative;
            overflow-x: hidden;
        }

        /* Sidebar */
        .sidebar {
            width: 248px;
            flex-shrink: 0;
            background: linear-gradient(180deg, #0E4FA8 0%, #083B82 100%);
            border-radius: 0 0 20px 0;
            margin-bottom: 14px;
            position: relative;
            overflow: hidden;
            box-shadow: 4px 0 20px rgba(11, 67, 146, 0.12);
        }

        .sidebar-inner {
            position: relative;
            z-index: 2;
        }

        .brand-logo {
            display: flex;
            align-items: center;
            gap: 0.7rem;
            text-decoration: none;
            margin-bottom: 1.75rem;
            padding: 0.25rem 0.25rem 0;
        }

        .brand-text {
            font-size: 1.4rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            line-height: 1;
        }

        .brand-text-white { color: #FFFFFF; }
        .brand-text-accent { color: var(--accent); }

        .menu .nav-link {
            color: #FFFFFF;
            font-size: 0.94rem;
            font-weight: 500;
            padding: 0.72rem 1rem;
            border-radius: 14px;
            transition: background-color 0.15s ease, color 0.15s ease, transform 0.15s ease;
        }

        .menu .nav-link:hover {
            background: rgba(255, 255, 255, 0.12);
            color: #FFFFFF;
        }

        .menu .nav-link.active {
            background: var(--accent);
            color: var(--brand-dark);
            font-weight: 700;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.16);
        }

        .sidebar-divider {
            border: 0;
            border-top: 1px solid rgba(255, 255, 255, 0.25);
            opacity: 1;
        }

        .btn-logout {
            color: #FFFFFF;
            background: transparent;
            border: 1.5px solid rgba(255, 255, 255, 0.8);
            border-radius: 12px;
            padding: 0.62rem 1rem;
            font-size: 0.94rem;
            font-weight: 600;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .btn-logout:hover,
        .btn-logout:focus {
            background: rgba(255, 255, 255, 0.15);
            border-color: #FFFFFF;
            color: #FFFFFF;
        }

        .sidebar-decor {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 155px;
            pointer-events: none;
            z-index: 1;
        }

        /* Main Area */
        .app-main-wrap {
            flex: 1 1 auto;
            min-width: 0;
            display: flex;
            flex-direction: column;
            position: relative;
        }

        .top-corner-waves {
            position: absolute;
            top: 0;
            right: 0;
            width: 390px;
            height: 130px;
            pointer-events: none;
            z-index: 0;
        }

        .app-header {
            position: relative;
            z-index: 2;
            padding: 1.25rem 1.75rem 0.9rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
        }

        .page-title {
            color: #0B3D8C;
            font-size: 1.65rem;
            font-weight: 800;
            margin: 0;
            letter-spacing: -0.02em;
            line-height: 1.2;
        }

        .page-title-underline {
            width: 88px;
            height: 5px;
            border-radius: 999px;
            background: var(--accent);
            margin-top: 6px;
        }

        .user-pill {
            background: #EEF4FD;
            border: 1px solid #D8E6FB;
            border-radius: 999px;
            padding: 0.4rem 0.95rem 0.4rem 0.55rem;
            color: var(--brand-dark);
            font-weight: 600;
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
            gap: 0.55rem;
            box-shadow: 0 2px 8px rgba(11, 67, 146, 0.08);
            text-decoration: none;
        }

        .user-pill:hover,
        .user-pill:focus {
            background: #E2EEFE;
            color: var(--brand-dark);
        }

        .user-pill-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #D0E3FD;
            color: var(--brand);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        /* Content Card */
        .content-card {
            margin: 0 1.75rem 1.25rem;
            flex: 1 1 auto;
            background: #FFFFFF;
            border-radius: 18px;
            box-shadow: 0 6px 24px rgba(11, 67, 146, 0.07);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            z-index: 1;
        }

        .content-card-inner {
            position: relative;
            z-index: 2;
            padding: 1.5rem 1.75rem 3.5rem;
            flex: 1 1 auto;
            display: flex;
            flex-direction: column;
        }

        .card-bottom-waves {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 120px;
            pointer-events: none;
            z-index: 1;
        }

        /* Footer */
        .app-footer {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
            color: var(--brand-dark);
            font-weight: 500;
            font-size: 0.92rem;
            margin-top: auto;
            padding-top: 1.75rem;
        }

        .app-footer-line {
            flex: 1;
            max-width: 150px;
            height: 1px;
            background: #CBD8EA;
        }

        /* Mobile Navbar & Offcanvas */
        .mobile-topbar {
            background: linear-gradient(90deg, #0E4FA8 0%, #083B82 100%);
        }

        .mobile-offcanvas {
            background: linear-gradient(180deg, #0E4FA8 0%, #083B82 100%);
            width: 260px !important;
            overflow: hidden;
        }

        @media (max-width: 767.98px) {
            .app-header {
                padding: 1rem 0.95rem 0.75rem;
            }
            .page-title {
                font-size: 1.35rem;
            }
            .content-card {
                margin: 0 0.85rem 0.95rem;
                border-radius: 14px;
            }
            .content-card-inner {
                padding: 1.15rem 1rem 2.75rem;
            }
            .top-corner-waves {
                width: 240px;
                height: 90px;
            }
            .card-bottom-waves {
                height: 85px;
            }
        }
    </style>
    @stack('styles')
</head>
<body>

{{-- Bar atas khusus tampilan HP --}}
<nav class="navbar navbar-dark mobile-topbar d-md-none sticky-top shadow-sm">
    <div class="container-fluid px-3">
        <a href="{{ url('/') }}" class="d-flex align-items-center gap-2 text-decoration-none">
            <svg width="30" height="30" viewBox="0 0 48 48" fill="none" aria-hidden="true">
                <ellipse cx="24" cy="43" rx="16" ry="3" fill="#7AB3F6" opacity="0.5"/>
                <rect x="10" y="20" width="28" height="21" rx="2.5" fill="#FFFFFF"/>
                <rect x="14" y="25" width="9" height="16" rx="1.5" fill="#1C64D1"/>
                <rect x="26" y="25" width="8" height="8" rx="1.5" fill="#7AB3F6"/>
                <path d="M7 13h34l3 7H4l3-7Z" fill="#FFD014"/>
                <path d="M13 13h6l-1 7h-6l1-7Zm12 0h6l1 7h-6l-1-7Zm11 0h5l3 7h-6l-2-7Z" fill="#FFFFFF"/>
                <path d="M4 20a3.3 3.3 0 0 0 6.6 0 3.3 3.3 0 0 0 6.7 0 3.3 3.3 0 0 0 6.7 0 3.3 3.3 0 0 0 6.7 0 3.3 3.3 0 0 0 6.7 0 3.3 3.3 0 0 0 6.6 0H4Z" fill="#F5B800"/>
            </svg>
            <span class="brand-text fs-5">
                <span class="brand-text-white">Dagang</span><span class="brand-text-accent">IN</span>
            </span>
        </a>
        <button class="navbar-toggler border-white/50" type="button"
                data-bs-toggle="offcanvas" data-bs-target="#menuMobile" aria-label="Buka Menu">
            <span class="navbar-toggler-icon"></span>
        </button>
    </div>
</nav>

<div class="app-shell d-flex">
    {{-- Menu samping (laptop) --}}
    <aside class="sidebar d-none d-md-flex flex-column p-3">
        <div class="sidebar-inner">
            <a href="{{ url('/') }}" class="brand-logo">
                <svg width="40" height="40" viewBox="0 0 48 48" fill="none" aria-hidden="true">
                    <ellipse cx="24" cy="43" rx="16" ry="3" fill="#7AB3F6" opacity="0.55"/>
                    <rect x="10" y="20" width="28" height="21" rx="2.5" fill="#FFFFFF"/>
                    <rect x="14" y="25" width="9" height="16" rx="1.5" fill="#1C64D1"/>
                    <rect x="26" y="25" width="8" height="8" rx="1.5" fill="#7AB3F6"/>
                    <path d="M7 13h34l3 7H4l3-7Z" fill="#FFD014"/>
                    <path d="M13 13h6l-1 7h-6l1-7Zm12 0h6l1 7h-6l-1-7Zm11 0h5l3 7h-6l-2-7Z" fill="#FFFFFF"/>
                    <path d="M4 20a3.3 3.3 0 0 0 6.6 0 3.3 3.3 0 0 0 6.7 0 3.3 3.3 0 0 0 6.7 0 3.3 3.3 0 0 0 6.7 0 3.3 3.3 0 0 0 6.7 0 3.3 3.3 0 0 0 6.6 0H4Z" fill="#F5B800"/>
                </svg>
                <span class="brand-text">
                    <span class="brand-text-white">Dagang</span><span class="brand-text-accent">IN</span>
                </span>
            </a>

            @include('layouts.menu')
        </div>

        {{-- Dekorasi gelombang & keranjang di bagian bawah sidebar --}}
        <svg class="sidebar-decor" viewBox="0 0 248 155" preserveAspectRatio="none" aria-hidden="true">
            <path d="M0 32 C65 25, 115 88, 178 96 C210 100, 232 95, 248 104 L248 155 L0 155 Z" fill="#2C78DC" opacity="0.68"/>
            <path d="M0 64 C54 55, 86 92, 134 114 C168 129, 212 132, 248 148 L248 155 L0 155 Z" fill="#FFE066"/>
            <g transform="translate(26, 76) rotate(-14)">
                <path d="M4 8 H12 L18 32 H44 L50 15 H15" fill="none" stroke="#083B82" stroke-width="3.6" stroke-linecap="round" stroke-linejoin="round"/>
                <line x1="23" y1="15" x2="25" y2="32" stroke="#083B82" stroke-width="2.4" stroke-linecap="round"/>
                <line x1="33" y1="15" x2="33" y2="32" stroke="#083B82" stroke-width="2.4" stroke-linecap="round"/>
                <line x1="42" y1="15" x2="40" y2="32" stroke="#083B82" stroke-width="2.4" stroke-linecap="round"/>
                <line x1="16.5" y1="23.5" x2="47" y2="23.5" stroke="#083B82" stroke-width="2.4" stroke-linecap="round"/>
                <circle cx="22" cy="39" r="3.4" fill="#083B82"/>
                <circle cx="41" cy="39" r="3.4" fill="#083B82"/>
            </g>
            <g stroke="#FFD014" stroke-width="3.2" stroke-linecap="round">
                <line x1="88" y1="73" x2="96" y2="62"/>
                <line x1="97" y1="81" x2="109" y2="75"/>
                <line x1="101" y1="92" x2="112" y2="93"/>
            </g>
        </svg>
    </aside>

    <div class="app-main-wrap">
        {{-- Dekorasi gelombang sudut kanan atas --}}
        <svg class="top-corner-waves" viewBox="0 0 390 130" preserveAspectRatio="none" aria-hidden="true">
            <path d="M55 0 C110 26, 145 78, 222 72 C295 66, 330 22, 390 36 L390 0 Z" fill="#9CC2F8" opacity="0.55"/>
            <path d="M180 0 C225 46, 275 88, 336 74 C364 68, 378 52, 390 48 L390 0 Z" fill="#FFE066" opacity="0.92"/>
            <path d="M275 0 C310 38, 355 50, 390 34 L390 0 Z" fill="#9CC2F8" opacity="0.65"/>
        </svg>

        <header class="app-header">
            <div>
                <h1 class="page-title">@yield('title')</h1>
                <div class="page-title-underline"></div>
            </div>

            <div class="dropdown">
                <button class="user-pill dropdown-toggle border-0" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="user-pill-avatar">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M12 12a4.5 4.5 0 1 0-4.5-4.5A4.5 4.5 0 0 0 12 12Zm0 2.25c-3.9 0-7.5 2-7.5 4.5V20h15v-1.25c0-2.5-3.6-4.5-7.5-4.5Z"/>
                        </svg>
                    </span>
                    <span class="d-none d-sm-inline">{{ auth()->user()->name ?? 'Pengguna' }}</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2">
                    <li class="px-3 py-1 text-muted small d-sm-none">{{ auth()->user()->name ?? 'Pengguna' }}</li>
                    <li>
                        <form method="POST" action="{{ url('/logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger fw-medium">Keluar</button>
                        </form>
                    </li>
                </ul>
            </div>
        </header>

        <div class="content-card">
            <div class="content-card-inner">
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

                <main class="flex-grow-1 d-flex flex-column">
                    @yield('content')
                </main>

                <footer class="app-footer">
                    <span class="app-footer-line"></span>
                    <span>&copy; 2026 DagangIN - Kelompok 11</span>
                    <span class="app-footer-line"></span>
                </footer>
            </div>

            {{-- Dekorasi gelombang bawah kartu konten --}}
            <svg class="card-bottom-waves" viewBox="0 0 1200 120" preserveAspectRatio="none" aria-hidden="true">
                <path d="M0 34 C115 24, 185 88, 315 84 C430 80, 480 62, 575 88 C660 110, 740 120, 820 120 L0 120 Z" fill="#D6E6FC" opacity="0.72"/>
                <path d="M0 68 C95 60, 175 104, 295 102 C385 100, 430 86, 515 112 L515 120 L0 120 Z" fill="#84B3F4" opacity="0.78"/>
                <path d="M650 120 C770 110, 845 58, 975 56 C1085 54, 1140 18, 1200 10 L1200 120 Z" fill="#C8DDFB" opacity="0.78"/>
                <path d="M770 120 C885 115, 955 56, 1085 48 C1140 44, 1175 34, 1200 28 L1200 120 Z" fill="#FFD014"/>
            </svg>
        </div>
    </div>
</div>

{{-- Menu geser (HP) --}}
<div class="offcanvas offcanvas-start mobile-offcanvas" tabindex="-1" id="menuMobile">
    <div class="offcanvas-header position-relative" style="z-index: 2;">
        <div class="d-flex align-items-center gap-2">
            <svg width="32" height="32" viewBox="0 0 48 48" fill="none" aria-hidden="true">
                <rect x="10" y="20" width="28" height="21" rx="2.5" fill="#FFFFFF"/>
                <rect x="14" y="25" width="9" height="16" rx="1.5" fill="#1C64D1"/>
                <rect x="26" y="25" width="8" height="8" rx="1.5" fill="#7AB3F6"/>
                <path d="M7 13h34l3 7H4l3-7Z" fill="#FFD014"/>
                <path d="M13 13h6l-1 7h-6l1-7Zm12 0h6l1 7h-6l-1-7Zm11 0h5l3 7h-6l-2-7Z" fill="#FFFFFF"/>
                <path d="M4 20a3.3 3.3 0 0 0 6.6 0 3.3 3.3 0 0 0 6.7 0 3.3 3.3 0 0 0 6.7 0 3.3 3.3 0 0 0 6.7 0 3.3 3.3 0 0 0 6.7 0 3.3 3.3 0 0 0 6.6 0H4Z" fill="#F5B800"/>
            </svg>
            <h5 class="brand-text mb-0">
                <span class="brand-text-white">Dagang</span><span class="brand-text-accent">IN</span>
            </h5>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
    </div>
    <div class="offcanvas-body position-relative" style="z-index: 2;">
        @include('layouts.menu')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
