@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
@php
    $fmtQty = fn ($v) => rtrim(rtrim(number_format((float) $v, 3, ',', '.'), '0'), ',') ?: '0';
@endphp

{{-- Banner Peringatan Stok Minimum --}}
@if ($lowStockCount > 0)
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 px-4 py-3 mb-4"
         style="background: #FFF8DB; border: 1px solid #FFE066; border-radius: 12px; color: var(--brand-dark);">
        <div class="d-flex align-items-center gap-3">
            <span class="d-inline-flex align-items-center justify-content-center flex-shrink-0 rounded-circle"
                  style="width: 38px; height: 38px; background: var(--accent); color: var(--brand-dark);">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/>
                    <path d="M12 9v4"/>
                    <path d="M12 17h.01"/>
                </svg>
            </span>
            <div>
                <div class="fw-bold">Peringatan Stok Minimum</div>
                <div class="small">
                    Ada <strong>{{ $lowStockCount }} barang aktif</strong> dengan stok mencapai atau di bawah batas minimum
                    @if ($outOfStockCount > 0)
                        (<span class="text-danger fw-semibold">{{ $outOfStockCount }} di antaranya habis</span>).
                    @else
                        .
                    @endif
                </div>
            </div>
        </div>
        <a href="{{ route('product.index', ['low_stock' => 1]) }}"
           class="btn btn-sm fw-semibold px-3"
           style="background: var(--brand); color: #FFFFFF; border-radius: 10px;">
            Lihat Barang Menipis
        </a>
    </div>
@else
    <div class="d-flex align-items-center gap-3 px-4 py-3 mb-4"
         style="background: var(--info-soft); border: 1px solid #CFE2FC; border-radius: 12px; color: var(--brand-dark);">
        <span class="d-inline-flex align-items-center justify-content-center flex-shrink-0 rounded-circle"
              style="width: 36px; height: 36px; background: #D1E7DD; color: #0F5132;">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <polyline points="20 6 9 17 4 12"/>
            </svg>
        </span>
        <span class="fw-medium">Semua stok barang aktif dalam kondisi aman.</span>
    </div>
@endif

{{-- 4 Kartu Ringkasan (KPI) --}}
<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card h-100 border" style="border-color: #E2E8F0 !important; border-radius: 14px; background: #F8FBFF;">
            <div class="card-body d-flex justify-content-between align-items-start gap-2">
                <div>
                    <div class="text-muted small fw-medium mb-1">Penjualan Hari Ini</div>
                    <div class="fs-5 fw-bold mb-1" style="color: var(--brand-dark);">
                        Rp {{ number_format($todaySales, 0, ',', '.') }}
                    </div>
                    <div class="small text-muted">
                        Bulan ini: Rp {{ number_format($monthSales, 0, ',', '.') }}
                    </div>
                </div>
                <span class="d-inline-flex align-items-center justify-content-center rounded-3 flex-shrink-0"
                      style="width: 40px; height: 40px; background: #DCEAFE; color: var(--brand);">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="2" y="6" width="20" height="12" rx="2"/>
                        <circle cx="12" cy="12" r="2.5"/>
                        <path d="M6 12h.01M18 12h.01"/>
                    </svg>
                </span>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card h-100 border" style="border-color: #E2E8F0 !important; border-radius: 14px; background: #F8FBFF;">
            <div class="card-body d-flex justify-content-between align-items-start gap-2">
                <div>
                    <div class="text-muted small fw-medium mb-1">Transaksi Hari Ini</div>
                    <div class="fs-5 fw-bold mb-1" style="color: var(--brand-dark);">
                        {{ number_format($todayTransactions, 0, ',', '.') }} transaksi
                    </div>
                    <div class="small text-muted">
                        Bulan ini: {{ number_format($monthTransactions, 0, ',', '.') }} transaksi
                    </div>
                </div>
                <span class="d-inline-flex align-items-center justify-content-center rounded-3 flex-shrink-0"
                      style="width: 40px; height: 40px; background: #E0F2FE; color: #0369A1;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M4 2v20l3-2 3 2 2-2 2 2 3-2 3 2V2H4Z"/>
                        <path d="M8 7h8M8 11h8M8 15h5"/>
                    </svg>
                </span>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card h-100 border" style="border-color: #E2E8F0 !important; border-radius: 14px; background: #F8FBFF;">
            <div class="card-body d-flex justify-content-between align-items-start gap-2">
                <div>
                    <div class="text-muted small fw-medium mb-1">Total Barang Aktif</div>
                    <div class="fs-5 fw-bold mb-1" style="color: var(--brand-dark);">
                        {{ number_format($activeProductsCount, 0, ',', '.') }} barang
                    </div>
                    <div class="small text-muted">
                        Nonaktif: {{ number_format($inactiveProductsCount, 0, ',', '.') }} barang
                    </div>
                </div>
                <span class="d-inline-flex align-items-center justify-content-center rounded-3 flex-shrink-0"
                      style="width: 40px; height: 40px; background: #E2E8F0; color: var(--brand-dark);">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m21 16-9 5-9-5V8l9-5 9 5v8Z"/>
                        <path d="M3.27 6.96 12 12.01l8.73-5.05"/>
                        <path d="M12 22.08V12"/>
                    </svg>
                </span>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card h-100 border"
             style="border-color: {{ $lowStockCount > 0 ? '#FFE066' : '#E2E8F0' }} !important; border-radius: 14px; background: {{ $lowStockCount > 0 ? '#FFFDF2' : '#F8FBFF' }};">
            <div class="card-body d-flex justify-content-between align-items-start gap-2">
                <div>
                    <div class="text-muted small fw-medium mb-1">Stok Menipis</div>
                    <div class="fs-5 fw-bold mb-1 {{ $lowStockCount > 0 ? 'text-danger' : 'text-success' }}">
                        {{ number_format($lowStockCount, 0, ',', '.') }} barang
                    </div>
                    <a href="{{ route('product.index', ['low_stock' => 1]) }}" class="small fw-semibold text-decoration-none" style="color: var(--brand);">
                        Cek daftar &rarr;
                    </a>
                </div>
                <span class="d-inline-flex align-items-center justify-content-center rounded-3 flex-shrink-0"
                      style="width: 40px; height: 40px; background: {{ $lowStockCount > 0 ? '#FFF0B3' : '#D1E7DD' }}; color: {{ $lowStockCount > 0 ? '#9A6700' : '#0F5132' }};">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/>
                        <path d="M12 9v4"/>
                        <path d="M12 17h.01"/>
                    </svg>
                </span>
            </div>
        </div>
    </div>
</div>

{{-- Baris Tengah: Grafik Penjualan 7 Hari + Peringatan Stok Minimum --}}
<div class="row g-4 mb-4">
    <div class="col-12 col-lg-7">
        <div class="card h-100 border" style="border-color: #E2E8F0 !important; border-radius: 14px;">
            <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center" style="border-radius: 14px 14px 0 0;">
                <div>
                    <h6 class="fw-bold mb-0" style="color: var(--brand-dark);">Penjualan 7 Hari Terakhir</h6>
                    @if (! $chartHasData)
                        <small class="text-muted">Belum ada transaksi dalam 7 hari terakhir.</small>
                    @endif
                </div>
                <a href="{{ route('report.index') }}" class="btn btn-sm btn-outline-primary" style="border-radius: 8px;">
                    Lihat Laporan
                </a>
            </div>
            <div class="card-body">
                <div style="position: relative; height: 260px;">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-5">
        <div class="card h-100 border" style="border-color: #E2E8F0 !important; border-radius: 14px;">
            <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center" style="border-radius: 14px 14px 0 0;">
                <h6 class="fw-bold mb-0" style="color: var(--brand-dark);">Peringatan Stok Minimum</h6>
                <a href="{{ route('product.index', ['low_stock' => 1]) }}" class="small fw-semibold text-decoration-none" style="color: var(--brand);">
                    Lihat Semua
                </a>
            </div>
            <div class="card-body p-0">
                @if ($lowStockProducts->isEmpty())
                    <div class="p-4 text-center text-muted small">
                        Tidak ada barang yang stoknya menipis.
                    </div>
                @else
                    <div class="list-group list-group-flush">
                        @foreach ($lowStockProducts as $product)
                            <div class="list-group-item d-flex justify-content-between align-items-center gap-2 px-3 py-3">
                                <div class="min-w-0">
                                    <div class="fw-semibold text-truncate" style="color: var(--brand-dark);">
                                        {{ $product->product_name }}
                                    </div>
                                    <div class="small text-muted">
                                        {{ $product->product_code }} &middot; Stok:
                                        <strong>{{ $fmtQty($product->stock) }}</strong> / Min {{ $fmtQty($product->minimum_stock) }}
                                    </div>
                                </div>
                                <div class="d-flex align-items-center gap-2 flex-shrink-0">
                                    @if ($product->stock <= 0)
                                        <span class="badge bg-danger">Habis</span>
                                    @else
                                        <span class="badge" style="background: var(--accent); color: var(--brand-dark);">Menipis</span>
                                    @endif
                                    <a href="{{ route('product.edit', $product->product_id) }}"
                                       class="btn btn-sm btn-outline-secondary"
                                       style="border-radius: 8px;">
                                        Update
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Baris Bawah: Transaksi Terbaru --}}
<div class="card border" style="border-color: #E2E8F0 !important; border-radius: 14px;">
    <div class="card-header bg-white border-bottom py-3 d-flex flex-wrap justify-content-between align-items-center gap-2" style="border-radius: 14px 14px 0 0;">
        <h6 class="fw-bold mb-0" style="color: var(--brand-dark);">Transaksi Terbaru</h6>
        <div class="d-flex gap-2">
            <a href="{{ route('sale.index') }}" class="btn btn-sm btn-outline-secondary" style="border-radius: 8px;">
                Lihat Semua
            </a>
            <a href="{{ route('sale.create') }}" class="btn btn-sm text-white px-3" style="background: var(--brand); border-radius: 8px;">
                + Transaksi Baru
            </a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">No. Invoice</th>
                        <th>Tanggal &amp; Waktu</th>
                        <th>Kasir</th>
                        <th>Total Item</th>
                        <th>Total</th>
                        <th class="text-center pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentSales as $sale)
                        <tr>
                            <td class="ps-3 fw-semibold" style="color: var(--brand-dark);">{{ $sale->invoice_num }}</td>
                            <td class="text-nowrap">{{ $sale->sale_date?->format('d/m/Y H:i') ?? '-' }}</td>
                            <td>{{ $sale->user->name ?? '-' }}</td>
                            <td>{{ $fmtQty($sale->total_items ?? 0) }} unit</td>
                            <td class="fw-semibold text-nowrap">
                                Rp {{ number_format((float) $sale->total_amount, 0, ',', '.') }}
                            </td>
                            <td class="text-center pe-3">
                                <a href="{{ route('sale.show', $sale) }}" class="btn btn-sm btn-outline-primary" style="border-radius: 8px;">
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
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const canvas = document.getElementById('salesChart');
    if (!canvas || typeof Chart === 'undefined') {
        return;
    }

    const labels = @json($chartLabels);
    const values = @json($chartValues);

    new Chart(canvas, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Penjualan (Rp)',
                data: values,
                backgroundColor: '#0B4392',
                hoverBackgroundColor: '#FFD014',
                borderRadius: 8,
                maxBarThickness: 42
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function (ctx) {
                            const val = Number(ctx.parsed.y || 0);
                            return 'Rp ' + val.toLocaleString('id-ID');
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function (value) {
                            if (value >= 1000000) {
                                return 'Rp ' + (value / 1000000).toLocaleString('id-ID') + ' jt';
                            }
                            if (value >= 1000) {
                                return 'Rp ' + (value / 1000).toLocaleString('id-ID') + ' rb';
                            }
                            return 'Rp ' + value;
                        }
                    },
                    grid: { color: '#EEF2F7' }
                },
                x: {
                    grid: { display: false }
                }
            }
        }
    });
});
</script>
@endpush
