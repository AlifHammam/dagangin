@extends('layouts.app')

@section('title', 'Riwayat Penjualan')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h6 class="mb-0 text-muted">Daftar transaksi penjualan yang telah tercatat.</h6>
    <a href="{{ route('sale.create') }}" class="btn text-white btn-sm px-3" style="background: var(--brand);">
        + Transaksi Baru
    </a>
</div>

<div class="card shadow-sm border-0 mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('sale.index') }}" class="row g-3 align-items-end">
            <div class="col-12 col-sm-4 col-md-3">
                <label for="start_date" class="form-label small text-muted mb-1">Dari Tanggal</label>
                <input type="date"
                       id="start_date"
                       name="start_date"
                       class="form-control form-control-sm"
                       value="{{ $startDate }}">
            </div>
            <div class="col-12 col-sm-4 col-md-3">
                <label for="end_date" class="form-label small text-muted mb-1">Sampai Tanggal</label>
                <input type="date"
                       id="end_date"
                       name="end_date"
                       class="form-control form-control-sm"
                       value="{{ $endDate }}">
            </div>
            <div class="col-12 col-sm-4 col-md-auto d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm">Filter</button>
                <a href="{{ route('sale.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-12 col-md-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <div class="small text-muted">Total Transaksi</div>
                <div class="fs-4 fw-bold mb-0">{{ number_format($totalTransactions, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <div class="small text-muted">Total Penjualan</div>
                <div class="fs-4 fw-bold text-primary mb-0">
                    Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No. Transaksi</th>
                        <th>Tanggal &amp; Waktu</th>
                        <th>Kasir</th>
                        <th>Total Item</th>
                        <th>Total</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($sales as $sale)
                        <tr>
                            <td class="fw-semibold">{{ $sale->invoice_num ?: '#' . $sale->sale_id }}</td>
                            <td class="text-nowrap">{{ ($sale->sale_date ?? $sale->created_at)?->format('d/m/Y H:i') ?? '-' }}</td>
                            <td>{{ $sale->user->name ?? '-' }}</td>
                            <td>{{ rtrim(rtrim(number_format((float) ($sale->total_items ?? 0), 3, ',', '.'), '0'), ',') }} unit</td>
                            <td class="fw-semibold text-nowrap">
                                Rp {{ number_format((float) $sale->total_amount, 0, ',', '.') }}
                            </td>
                            <td class="text-center">
                                <a href="{{ route('sale.show', $sale) }}" class="btn btn-outline-primary btn-sm">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Belum ada transaksi penjualan yang tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($sales->hasPages())
        <div class="card-footer bg-white">
            {{ $sales->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
