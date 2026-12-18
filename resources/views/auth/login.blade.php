<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk | DagangIN</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --brand: #0B4392;
            --brand-dark: #0A2E6E;
            --accent: #FFD014;
            --page-bg: #F3F6FB;
        }

        body {
            font-family: 'Plus Jakarta Sans', 'Segoe UI', system-ui, -apple-system, sans-serif;
            background-color: var(--page-bg);
            color: #1E293B;
            min-height: 100vh;
            margin: 0;
            position: relative;
            overflow-x: hidden;
        }

        .login-stage {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem 1rem;
            position: relative;
            overflow: hidden;
        }

        .bg-wave-top-right {
            position: fixed;
            top: 0;
            right: 0;
            width: 420px;
            height: 150px;
            pointer-events: none;
            z-index: 0;
        }

        .bg-wave-bottom-left {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 520px;
            height: 150px;
            pointer-events: none;
            z-index: 0;
        }

        .login-card {
            max-width: 860px;
            width: 100%;
            border-radius: 22px;
            overflow: hidden;
            background: #FFFFFF;
            box-shadow: 0 14px 40px rgba(11, 67, 146, 0.14);
            position: relative;
            z-index: 2;
        }

        .brand-panel {
            background: linear-gradient(180deg, #0E4FA8 0%, #083B82 100%);
            position: relative;
            overflow: hidden;
            color: #FFFFFF;
        }

        .brand-panel-content {
            position: relative;
            z-index: 2;
        }

        .brand-panel-decor {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 165px;
            pointer-events: none;
            z-index: 1;
        }

        .brand-wordmark {
            font-size: 1.75rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            line-height: 1;
        }

        .login-heading {
            color: #0B3D8C;
            font-size: 1.75rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            margin: 0;
        }

        .login-heading-underline {
            width: 72px;
            height: 5px;
            border-radius: 999px;
            background: var(--accent);
            margin-top: 6px;
        }

        .auth-input-group {
            border: 1px solid #CBD5E1;
            border-radius: 12px;
            overflow: hidden;
            background: #FFFFFF;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .auth-input-group:focus-within {
            border-color: var(--brand);
            box-shadow: 0 0 0 0.22rem rgba(11, 67, 146, 0.15);
        }

        .auth-input-group .input-group-text {
            background: transparent;
            border: 0;
            color: #64748B;
            padding-left: 0.9rem;
            padding-right: 0.45rem;
        }

        .auth-input-group .form-control {
            border: 0;
            box-shadow: none !important;
            padding: 0.72rem 0.75rem 0.72rem 0.35rem;
            font-size: 0.95rem;
        }

        .btn-toggle-pw {
            background: transparent;
            border: 0;
            color: #64748B;
            padding: 0 0.9rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-toggle-pw:hover {
            color: var(--brand);
        }

        .btn-login {
            background: linear-gradient(90deg, #0E4FA8 0%, #083B82 100%);
            border: 0;
            color: #FFFFFF;
            font-weight: 700;
            font-size: 0.98rem;
            border-radius: 12px;
            padding: 0.75rem 1rem;
            box-shadow: 0 6px 18px rgba(11, 67, 146, 0.24);
            transition: opacity 0.15s ease, transform 0.15s ease;
        }

        .btn-login:hover,
        .btn-login:focus {
            color: #FFFFFF;
            opacity: 0.95;
            transform: translateY(-1px);
        }

        .login-footer {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.85rem;
            color: var(--brand-dark);
            font-size: 0.85rem;
            font-weight: 500;
        }

        .login-footer-line {
            flex: 1;
            max-width: 90px;
            height: 1px;
            background: #CBD8EA;
        }

        @media (max-width: 767.98px) {
            .bg-wave-top-right {
                width: 240px;
                height: 95px;
            }
            .bg-wave-bottom-left {
                width: 280px;
                height: 95px;
            }
        }
    </style>
</head>
<body>

{{-- Dekorasi gelombang latar belakang --}}
<svg class="bg-wave-top-right" viewBox="0 0 420 150" preserveAspectRatio="none" aria-hidden="true">
    <path d="M60 0 C120 30, 155 90, 240 84 C320 78, 355 26, 420 42 L420 0 Z" fill="#9CC2F8" opacity="0.55"/>
    <path d="M195 0 C242 52, 298 100, 362 84 C392 77, 408 60, 420 55 L420 0 Z" fill="#FFE066" opacity="0.92"/>
    <path d="M298 0 C335 42, 382 56, 420 38 L420 0 Z" fill="#9CC2F8" opacity="0.65"/>
</svg>

<svg class="bg-wave-bottom-left" viewBox="0 0 520 150" preserveAspectRatio="none" aria-hidden="true">
    <path d="M0 38 C110 28, 175 102, 295 96 C395 91, 455 128, 520 150 L0 150 Z" fill="#D6E6FC" opacity="0.8"/>
    <path d="M0 80 C85 72, 165 124, 275 122 C355 120, 400 105, 465 150 L0 150 Z" fill="#84B3F4" opacity="0.78"/>
</svg>

<div class="login-stage">
    <div class="login-card row g-0">
        {{-- Panel Kiri (Desktop) --}}
        <div class="col-md-5 d-none d-md-flex flex-column justify-content-between brand-panel p-4 p-lg-5">
            <div class="brand-panel-content">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <svg width="46" height="46" viewBox="0 0 48 48" fill="none" aria-hidden="true">
                        <ellipse cx="24" cy="43" rx="16" ry="3" fill="#7AB3F6" opacity="0.55"/>
                        <rect x="10" y="20" width="28" height="21" rx="2.5" fill="#FFFFFF"/>
                        <rect x="14" y="25" width="9" height="16" rx="1.5" fill="#1C64D1"/>
                        <rect x="26" y="25" width="8" height="8" rx="1.5" fill="#7AB3F6"/>
                        <path d="M7 13h34l3 7H4l3-7Z" fill="#FFD014"/>
                        <path d="M13 13h6l-1 7h-6l1-7Zm12 0h6l1 7h-6l-1-7Zm11 0h5l3 7h-6l-2-7Z" fill="#FFFFFF"/>
                        <path d="M4 20a3.3 3.3 0 0 0 6.6 0 3.3 3.3 0 0 0 6.7 0 3.3 3.3 0 0 0 6.7 0 3.3 3.3 0 0 0 6.7 0 3.3 3.3 0 0 0 6.7 0 3.3 3.3 0 0 0 6.6 0H4Z" fill="#F5B800"/>
                    </svg>
                    <span class="brand-wordmark">
                        <span class="text-white">Dagang</span><span style="color: var(--accent);">IN</span>
                    </span>
                </div>

                <div class="fw-bold fs-5 mb-2" style="color: #DBEAFE;">
                    Urus Dagang Jadi Gampang
                </div>
                <p class="small mb-0" style="color: rgba(255, 255, 255, 0.85); line-height: 1.6;">
                    Kelola data barang, pantau stok minimum, catat transaksi, dan lihat laporan penjualan dengan mudah.
                </p>
            </div>

            <div class="brand-panel-content pb-5 mb-4"></div>

            {{-- Dekorasi gelombang & keranjang biru-kuning --}}
            <svg class="brand-panel-decor" viewBox="0 0 340 165" preserveAspectRatio="none" aria-hidden="true">
                <path d="M0 36 C85 28, 145 94, 235 102 C280 106, 315 100, 340 110 L340 165 L0 165 Z" fill="#2C78DC" opacity="0.68"/>
                <path d="M0 68 C72 58, 118 98, 185 122 C230 138, 290 140, 340 156 L340 165 L0 165 Z" fill="#FFE066"/>
                <g transform="translate(36, 80) rotate(-14)">
                    <path d="M4 8 H12 L18 32 H44 L50 15 H15" fill="none" stroke="#083B82" stroke-width="3.6" stroke-linecap="round" stroke-linejoin="round"/>
                    <line x1="23" y1="15" x2="25" y2="32" stroke="#083B82" stroke-width="2.4" stroke-linecap="round"/>
                    <line x1="33" y1="15" x2="33" y2="32" stroke="#083B82" stroke-width="2.4" stroke-linecap="round"/>
                    <line x1="42" y1="15" x2="40" y2="32" stroke="#083B82" stroke-width="2.4" stroke-linecap="round"/>
                    <line x1="16.5" y1="23.5" x2="47" y2="23.5" stroke="#083B82" stroke-width="2.4" stroke-linecap="round"/>
                    <circle cx="22" cy="39" r="3.4" fill="#083B82"/>
                    <circle cx="41" cy="39" r="3.4" fill="#083B82"/>
                </g>
                <g stroke="#FFD014" stroke-width="3.2" stroke-linecap="round">
                    <line x1="100" y1="77" x2="108" y2="66"/>
                    <line x1="109" y1="85" x2="121" y2="79"/>
                    <line x1="113" y1="96" x2="124" y2="97"/>
                </g>
            </svg>
        </div>

        {{-- Panel Form Kanan --}}
        <div class="col-12 col-md-7 p-4 p-sm-5 d-flex flex-column justify-content-center">
            {{-- Header Brand Khusus Tampilan HP --}}
            <div class="d-flex d-md-none flex-column align-items-center text-center mb-4">
                <div class="d-flex align-items-center gap-2 mb-1">
                    <svg width="36" height="36" viewBox="0 0 48 48" fill="none" aria-hidden="true">
                        <ellipse cx="24" cy="43" rx="16" ry="3" fill="#9CC2F8" opacity="0.7"/>
                        <rect x="10" y="20" width="28" height="21" rx="2.5" fill="#0B4392"/>
                        <rect x="14" y="25" width="9" height="16" rx="1.5" fill="#FFFFFF"/>
                        <rect x="26" y="25" width="8" height="8" rx="1.5" fill="#7AB3F6"/>
                        <path d="M7 13h34l3 7H4l3-7Z" fill="#FFD014"/>
                        <path d="M13 13h6l-1 7h-6l1-7Zm12 0h6l1 7h-6l-1-7Zm11 0h5l3 7h-6l-2-7Z" fill="#FFFFFF"/>
                        <path d="M4 20a3.3 3.3 0 0 0 6.6 0 3.3 3.3 0 0 0 6.7 0 3.3 3.3 0 0 0 6.7 0 3.3 3.3 0 0 0 6.7 0 3.3 3.3 0 0 0 6.7 0 3.3 3.3 0 0 0 6.6 0H4Z" fill="#F5B800"/>
                    </svg>
                    <span class="brand-wordmark">
                        <span style="color: #0B3D8C;">Dagang</span><span style="color: var(--accent);">IN</span>
                    </span>
                </div>
                <small class="text-muted">Urus Dagang Jadi Gampang</small>
            </div>

            <div class="mb-4">
                <h1 class="login-heading">Masuk</h1>
                <div class="login-heading-underline"></div>
                <p class="text-muted small mt-2 mb-0">Silakan masuk menggunakan akun Anda.</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger py-2 px-3 small rounded-3 mb-3">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ url('/login') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label small fw-semibold" style="color: var(--brand-dark);" for="username">Username</label>
                    <div class="input-group auth-input-group">
                        <span class="input-group-text">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M20 21a8 8 0 0 0-16 0"/>
                                <circle cx="12" cy="8" r="4"/>
                            </svg>
                        </span>
                        <input type="text"
                               id="username"
                               name="username"
                               class="form-control"
                               value="{{ old('username') }}"
                               placeholder="Masukkan username"
                               autofocus
                               required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-semibold" style="color: var(--brand-dark);" for="password">Password</label>
                    <div class="input-group auth-input-group">
                        <span class="input-group-text">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="11" width="18" height="11" rx="2"/>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                            </svg>
                        </span>
                        <input type="password"
                               id="password"
                               name="password"
                               class="form-control"
                               placeholder="Masukkan password"
                               required>
                        <button type="button"
                                class="btn-toggle-pw"
                                id="toggle-password"
                                aria-label="Tampilkan atau sembunyikan password">
                            <svg id="eye-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-login w-100 d-inline-flex align-items-center justify-content-center gap-2">
                    <span>Masuk</span>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
                        <polyline points="10 17 15 12 10 7"/>
                        <line x1="15" y1="12" x2="3" y2="12"/>
                    </svg>
                </button>
            </form>

            <div class="login-footer mt-4 pt-3">
                <span class="login-footer-line"></span>
                <span>&copy; 2026 DagangIN - Kelompok 11</span>
                <span class="login-footer-line"></span>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const toggleBtn = document.getElementById('toggle-password');
    const pwInput = document.getElementById('password');
    if (!toggleBtn || !pwInput) return;

    toggleBtn.addEventListener('click', function () {
        const isHidden = pwInput.getAttribute('type') === 'password';
        pwInput.setAttribute('type', isHidden ? 'text' : 'password');
    });
});
</script>
</body>
</html>
