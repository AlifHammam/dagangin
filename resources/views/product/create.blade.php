@extends('layouts.app')

@section('title', 'Tambah Barang')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0">Tambah Barang Baru</h5>
    </div>

    <div class="card-body">
        <form action="{{ route('product.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Kode Barang</label>
                <input type="text" name="product_code" class="form-control"
                       value="{{ old('product_code') }}" maxlength="50" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Barang</label>
                <input type="text" name="product_name" class="form-control"
                       value="{{ old('product_name') }}" maxlength="150" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Harga (Rp)</label>
                <input type="number" name="price" class="form-control"
                       value="{{ old('price') }}" min="0" step="0.01" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Stok</label>
                <input type="number" name="stock" class="form-control"
                       value="{{ old('stock', 0) }}" min="0" step="0.001" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Stok Minimum</label>
                <input type="number" name="minimum_stock" class="form-control"
                       value="{{ old('minimum_stock', 5) }}" min="0" step="0.001" required>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan Barang</button>
                <a href="{{ route('product.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection