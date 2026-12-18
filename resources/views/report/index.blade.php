@extends('layouts.app')

@section('title', 'Laporan Penjualan')

@push('styles')
<style>
@media print {
    .sidebar,
    .mobile-topbar,
    .top-corner-waves,
    .card-bottom-waves,
    .user-pill,
    .dropdown,
    .no-print {
        display: none !important;
    }

    body,
    .app-shell {
        background: #FFFFFF !important;
    }

    .app-header {
        padding: 0 0 0.75rem 0 !important;
    }

    .content-card {
        margin: 0 !important;
        box-shadow: none !important;
        border: 0 !important;
    }

    .content-card-inner {
        padding: 0 !important;
    }

    .card {
        box-shadow: none !important;
        break-inside: avoid;
    }
}
</style>
@endpush

@section('content')
@php
    $fmtQty = fn ($v) => rtrim(rtrim(number_format((float) $v, 3, ',', '.'), '0'), ',') ?: '0';
    $isTodayActive = $startDate === $todayStr && $endDate === $todayStr;
    $isSevenDaysActive = $startDate === $sevenDaysStr && $endDate === $todayStr;
    $isMonthActive = $startDate === $monthStartStr && $endDate === $todayStr;
    $totalProductQty = (float) $productSummary->sum('total_qty');
    $totalProductRevenue = (float) $productSummary->sum('total_revenue');
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 no-print">
    <p class="text-muted mb-0">Rekap dan ringkasan transaksi penjualan berdasarkan periode tanggal.</p>
    <button type="button" onclick="window.print()" class="btn btn-sm fw-semibold px-3 d-inline-flex align-items-center gap-2"
            style="background: var(--accent); color: var(--brand-dark); border-radius: 10px;">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <polyline points="6 9 6 2 18 2 18 9"/>
            <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
            <rect x="6" y="14" width="12" height="8"/>
        </svg>
        <span>Cetak Laporan</span>
    </button>
</div>

<div class="d-none d-print-block mb-3">
    <h5 class="fw-bold mb-1">Laporan Penjualan &mdash; DagangIN</h5>
    <div class="small text-muted">
        Periode: {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} &ndash; {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}
    </div>
</div>

{{-- Filter Periode & Pintasan Cepat --}}
<div class="card border mb-4 no-print" style="border-color: #E2E8F0 !important; border-radius: 14px;">
    <div class="card-body">
        <form method="GET" action="{{ route('report.index') }}" class="row g-3 align-items-end">
            <div class="col-12 col-sm-4 col-md-3">
                <label for="start_date" class="form-label small text-muted mb-1">Dari Tanggal</label>
                <input type="date" id="start_date" name="start_date" class="form-control form-control-sm" value="{{ $startDate }}">
            </div>
            <div class="col-12 col-sm-4 col-md-3">
                <label for="end_date" class="form-label small text-muted mb-1">Sampai Tanggal</label>
                <input type="date" id="end_date" name="end_date" class="form-control form-control-sm" value="{{ $endDate }}">
            </div>
            <div class="col-12 col-sm-4 col-md-auto d-flex gap-2">
                <button type="submit" class="btn btn-sm text-white px-3" style="background: var(--brand); border-radius: 8px;">
                    Tampilkan
                </button>
                <a href="{{ route('report.index') }}" class="btn btn-sm btn-outline-secondary" style="border-radius: 8px;">
                    Reset
                </a>
            </div>
            <div class="col-12 col-lg d-flex flex-wrap justify-content-lg-end gap-2">
                <a href="{{ route('report.index', ['start_date' => $todayStr, 'end_date' => $todayStr]) }}"
                   class="btn btn-sm {{ $isTodayActive ? 'fw-bold' : 'btn-outline-secondary' }}"
                   style="{{ $isTodayActive ? 'background: var(--accent); color: var(--brand-dark); border-color: var(--accent);' : '' }} border-radius: 999px;">
                    Hari Ini
                </a>
                <a href="{{ route('report.index', ['start_date' => $sevenDaysStr, 'end_date' => $todayStr]) }}"
                   class="btn btn-sm {{ $isSevenDaysActive ? 'fw-bold' : 'btn-outline-secondary' }}"
                   style="{{ $isSevenDaysActive ? 'background: var(--accent); color: var(--brand-dark); border-color: var(--accent);' : '' }} border-radius: 999px;">
                    7 Hari Terakhir
                </a>
                <a href="{{ route('report.index', ['start_date' => $monthStartStr, 'end_date' => $todayStr]) }}"
                   class="btn btn-sm {{ $isMonthActive ? 'fw-bold' : 'btn-outline-secondary' }}"
                   style="{{ $isMonthActive ? 'background: var(--accent); color: var(--brand-dark); border-color: var(--accent);' : '' }} border-radius: 999px;">
                    Bulan Ini
                </a>
            </div>
        </form>
    </div>
</div>

{{-- 3 Kartu Ringkasan Periode --}}
<div class="row g-3 mb-4">
    <div class="col-12 col-md-4">
        <div class="card h-100 border" style="border-color: #E2E8F0 !important; border-radius: 14px; background: #F8FBFF;">
            <div class="card-body">
                <div class="small text-muted fw-medium mb-1">Total Transaksi</div>
                <div class="fs-4 fw-bold" style="color: var(--brand-dark);">
                    {{ number_format($totalTransactions, 0, ',', '.') }}
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card h-100 border" style="border-color: #E2E8F0 !important; border-radius: 14px; background: #F8FBFF;">
            <div class="card-body">
                <div class="small text-muted fw-medium mb-1">Total Item Terjual</div>
                <div class="fs-4 fw-bold" style="color: var(--brand-dark);">
                    {{ $fmtQty($totalItemsSold) }} unit
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card h-100 border" style="border-color: #E2E8F0 !important; border-radius: 14px; background: #F8FBFF;">
            <div class="card-body">
                <div class="small text-muted fw-medium mb-1">Total Pendapatan</div>
                <div class="fs-4 fw-bold" style="color: var(--brand);">
                    Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Ringkasan Penjualan per Produk (Terlaris) --}}
<div class="card border mb-4" style="border-color: #E2E8F0 !important; border-radius: 14px;">
    <div class="card-header bg-white border-bottom py-3" style="border-radius: 14px 14px 0 0;">
        <h6 class="fw-bold mb-0" style="color: var(--brand-dark);">Ringkasan Penjualan per Produk (Terlaris)</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3" style="width: 60px;">No.</th>
                        <th>Nama Barang</th>
                        <th class="text-end">Qty Terjual</th>
                        <th class="text-end pe-3">Total Penjualan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($productSummary as $row)
                        <tr>
                            <td class="ps-3">{{ $loop->iteration }}</td>
                            <td class="fw-medium">{{ $row->product_name }}</td>
                            <td class="text-end text-nowrap">{{ $fmtQty($row->total_qty) }} unit</td>
                            <td class="text-end fw-semibold text-nowrap pe-3">
                                Rp {{ number_format((float) $row->total_revenue, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                Belum ada produk terjual pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                @if ($productSummary->isNotEmpty())
                    <tfoot class="table-light fw-bold">
                        <tr>
                            <td colspan="2" class="ps-3">Total</td>
                            <td class="text-end text-nowrap">{{ $fmtQty($totalProductQty) }} unit</td>
                            <td class="text-end text-nowrap pe-3">
                                Rp {{ number_format($totalProductRevenue, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>
</div>

{{-- Daftar Transaksi pada Periode --}}
<div class="card border" style="border-color: #E2E8F0 !important; border-radius: 14px;">
    <div class="card-header bg-white border-bottom py-3" style="border-radius: 14px 14px 0 0;">
        <h6 class="fw-bold mb-0" style="color: var(--brand-dark);">
            Daftar Transaksi ({{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} &ndash; {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }})
        </h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3" style="width: 60px;">No.</th>
                        <th>No. Invoice</th>
                        <th>Tanggal &amp; Waktu</th>
                        <th>Kasir</th>
                        <th class="text-end">Total Item</th>
                        <th class="text-end">Total</th>
                        <th class="text-center pe-3 no-print">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($sales as $sale)
                        <tr>
                            <td class="ps-3">{{ $loop->iteration }}</td>
                            <td class="fw-semibold" style="color: var(--brand-dark);">{{ $sale->invoice_num }}</td>
                            <td class="text-nowrap">{{ $sale->sale_date?->format('d/m/Y H:i') ?? '-' }}</td>
                            <td>{{ $sale->user->name ?? '-' }}</td>
                            <td class="text-end text-nowrap">{{ $fmtQty($sale->total_items ?? 0) }} unit</td>
                            <td class="text-end fw-semibold text-nowrap">
                                Rp {{ number_format((float) $sale->total_amount, 0, ',', '.') }}
                            </td>
                            <td class="text-center pe-3 no-print">
                                <a href="{{ route('sale.show', $sale) }}" class="btn btn-sm btn-outline-primary" style="border-radius: 8px;">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                Tidak ada transaksi penjualan pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                @if ($sales->isNotEmpty())
                    <tfoot class="table-light fw-bold">
                        <tr>
                            <td colspan="5" class="ps-3 text-end">Grand Total</td>
                            <td class="text-end text-nowrap">
                                Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                            </td>
                            <td class="no-print"></td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>
</div>
@endsection
