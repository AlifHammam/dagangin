@extends('layouts.app')

@section('title', 'Detail Transaksi ' . ($sale->invoice_num ?: '#' . $sale->sale_id))

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <a href="{{ route('sale.index') }}" class="btn btn-outline-secondary btn-sm">
        &larr; Kembali ke Riwayat
    </a>
    <a href="{{ route('sale.create') }}" class="btn text-white btn-sm px-3" style="background: var(--brand);">
        + Transaksi Baru
    </a>
</div>

<div class="card shadow-sm border-0 mb-3">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-6 col-md-3">
                <div class="small text-muted">No. Transaksi</div>
                <div class="fw-bold">{{ $sale->invoice_num ?: '#' . $sale->sale_id }}</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="small text-muted">Tanggal &amp; Waktu</div>
                <div class="fw-semibold">{{ ($sale->sale_date ?? $sale->created_at)?->format('d/m/Y H:i') ?? '-' }}</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="small text-muted">Kasir</div>
                <div class="fw-semibold">{{ $sale->user->name ?? '-' }}</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="small text-muted">Total Transaksi</div>
                <div class="fs-5 fw-bold text-primary">
                    Rp {{ number_format((float) $sale->total_amount, 0, ',', '.') }}
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 fw-semibold">
        Rincian Barang
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>Nama Barang</th>
                        <th>Harga Satuan</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($sale->details as $detail)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $detail->product_name ?: ($detail->product->product_name ?? 'Barang sudah dihapus') }}</td>
                            <td class="text-nowrap">Rp {{ number_format((float) $detail->unit_price, 0, ',', '.') }}</td>
                            <td>{{ rtrim(rtrim(number_format((float) $detail->quantity, 3, ',', '.'), '0'), ',') }} unit</td>
                            <td class="fw-semibold text-nowrap">
                                Rp {{ number_format((float) $detail->total, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                Tidak ada rincian barang pada transaksi ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot class="table-light">
                    <tr>
                        <th colspan="4" class="text-end">Total Transaksi</th>
                        <th class="text-primary text-nowrap">
                            Rp {{ number_format((float) $sale->total_amount, 0, ',', '.') }}
                        </th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection
