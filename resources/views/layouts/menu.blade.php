<ul class="menu nav nav-pills flex-column gap-2">
    <li>
        <a class="nav-link d-flex align-items-center gap-3 {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">
            @if (request()->is('/'))
                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M11.47 3.84a.75.75 0 0 1 1.06 0l8.69 8.69a.75.75 0 1 0 1.06-1.06l-8.689-8.69a2.25 2.25 0 0 0-3.182 0l-8.69 8.69a.75.75 0 0 0 1.061 1.06l8.69-8.69Z"/>
                    <path d="M12 5.432 20.159 13.59c.03.03.058.06.085.091v6.069A2.25 2.25 0 0 1 18 22H6a2.25 2.25 0 0 1-2.25-2.25v-6.069c.027-.03.056-.061.085-.09L12 5.432Z"/>
                </svg>
            @else
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 10.5 12 3l9 7.5"/>
                    <path d="M5 9.5V20a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V9.5"/>
                </svg>
            @endif
            <span>Dashboard</span>
        </a>
    </li>
    <li>
        <a class="nav-link d-flex align-items-center gap-3 {{ request()->is('product*') ? 'active' : '' }}" href="{{ url('/product') }}">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="m21 16-9 5-9-5V8l9-5 9 5v8Z"/>
                <path d="M3.27 6.96 12 12.01l8.73-5.05"/>
                <path d="M12 22.08V12"/>
            </svg>
            <span>Data Barang</span>
        </a>
    </li>
    <li>
        <a class="nav-link d-flex align-items-center gap-3 {{ request()->is('sale/create') ? 'active' : '' }}" href="{{ url('/sale/create') }}">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="9" cy="20" r="1.4"/>
                <circle cx="18" cy="20" r="1.4"/>
                <path d="M2.5 3.5h2.7l2.4 11.2a1.5 1.5 0 0 0 1.47 1.18h8.9a1.5 1.5 0 0 0 1.46-1.15L21 7.5H6"/>
            </svg>
            <span>Transaksi</span>
        </a>
    </li>
    <li>
        <a class="nav-link d-flex align-items-center gap-3 {{ request()->is('sale') ? 'active' : '' }}" href="{{ url('/sale') }}">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M3 12a9 9 0 1 0 3-6.7L3 8"/>
                <path d="M3 3v5h5"/>
                <path d="M12 7v5l3.5 2"/>
            </svg>
            <span>Riwayat Penjualan</span>
        </a>
    </li>
    <li>
        <a class="nav-link d-flex align-items-center gap-3 {{ request()->is('report*') ? 'active' : '' }}" href="{{ route('report.index') }}">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M3 3v18h18"/>
                <path d="M18 17V9"/>
                <path d="M13 17V5"/>
                <path d="M8 17v-3"/>
            </svg>
            <span>Laporan Penjualan</span>
        </a>
    </li>
</ul>

<hr class="sidebar-divider my-4">

<form method="POST" action="{{ url('/logout') }}">
    @csrf
    <button type="submit" class="btn btn-logout w-100 d-flex align-items-center justify-content-center gap-2">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
            <polyline points="16 17 21 12 16 7"/>
            <line x1="21" y1="12" x2="9" y2="12"/>
        </svg>
        <span>Keluar</span>
    </button>
</form>
