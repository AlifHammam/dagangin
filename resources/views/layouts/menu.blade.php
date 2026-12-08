<ul class="menu nav nav-pills flex-column gap-1">
    <li><a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">Dashboard</a></li>
    <li><a class="nav-link {{ request()->is('product*') ? 'active' : '' }}" href="{{ url('/product') }}">Data Barang</a></li>
    <li><a class="nav-link {{ request()->is('sale/create') ? 'active' : '' }}" href="{{ url('/sale/create') }}">Transaksi</a></li>
    <li><a class="nav-link {{ request()->is('sale') ? 'active' : '' }}" href="{{ url('/sale') }}">Riwayat Penjualan</a></li>
</ul>

<form method="POST" action="{{ url('/logout') }}" class="mt-4">
    @csrf
    <button type="submit" class="btn btn-outline-light btn-sm w-100">Keluar</button>
</form>