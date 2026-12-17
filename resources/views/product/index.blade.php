@extends('layouts.app')

@section('title', 'Data Barang')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1">Data Barang</h4>
        <p class="text-muted mb-0">Kelola persediaan barang DagangIN.</p>
    </div>
    <a href="{{ route('product.create') }}" class="btn btn-primary">
        + Tambah Barang
    </a>
</div>

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('product.index') }}" class="row g-2">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control"
                       placeholder="Cari kode atau nama barang..."
                       value="{{ request('search') }}">
            </div>

            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
            </div>

            <div class="col-md-2">
                <select name="low_stock" class="form-select">
                    <option value="">Semua Stok</option>
                    <option value="1" {{ request('low_stock') ? 'selected' : '' }}>Stok Menipis</option>
                </select>
            </div>

            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100">Cari</button>
                <a href="{{ route('product.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No.</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Stok Minimum</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td>{{ $products->firstItem() + $loop->index }}</td>
                            <td>{{ $product->product_code }}</td>
                            <td>{{ $product->product_name }}</td>
                            <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                            <td>
                                {{ rtrim(rtrim(number_format($product->stock, 3, ',', '.'), '0'), ',') }}
                                @if ($product->stock <= $product->minimum_stock)
                                    <span class="badge bg-warning text-dark">Menipis</span>
                                @endif
                            </td>
                            <td>{{ rtrim(rtrim(number_format($product->minimum_stock, 3, ',', '.'), '0'), ',') }}</td>
                            <td>
                                @if ($product->status == 'active')
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-secondary">Tidak Aktif</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('product.edit', $product->product_id) }}"
                                       class="btn btn-sm btn-warning">Edit</a>

                                    <form action="{{ route('product.status', $product->product_id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin mengubah status barang ini?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="btn btn-sm {{ $product->status == 'active' ? 'btn-danger' : 'btn-success' }}">
                                            {{ $product->status == 'active' ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                Data barang tidak ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $products->links() }}
        </div>
    </div>
</div>
@endsection