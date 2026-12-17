@extends('layouts.app')

@section('title', 'Transaksi Penjualan')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h6 class="mb-0 text-muted">Catat transaksi penjualan baru dan perbarui stok otomatis.</h6>
    </div>
    <a href="{{ route('sale.index') }}" class="btn btn-outline-secondary btn-sm">
        Riwayat Penjualan
    </a>
</div>

@if ($products->isEmpty())
    <div class="alert alert-info mb-0">
        Belum ada data barang di database. Silakan tambahkan data barang terlebih dahulu sebelum mencatat transaksi.
    </div>
@else
    @php
        $oldItems = array_values(old('items', [['product_id' => '', 'quantity' => 1]]));
    @endphp

    <form method="POST" action="{{ route('sale.store') }}" id="sale-form">
        @csrf

        <div class="card shadow-sm border-0 mb-3">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <span class="fw-semibold">Daftar Barang Dibeli</span>
                <button type="button" class="btn btn-outline-primary btn-sm" id="add-row-btn">
                    + Tambah Barang
                </button>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="min-width: 240px;">Barang</th>
                                <th style="min-width: 130px;">Harga Satuan</th>
                                <th style="min-width: 120px;">Stok Tersedia</th>
                                <th style="width: 150px;">Jumlah</th>
                                <th style="min-width: 140px;">Subtotal</th>
                                <th style="width: 90px;" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="sale-items-body">
                            @foreach ($oldItems as $index => $oldItem)
                                <tr class="sale-item-row">
                                    <td>
                                        {{-- Wajib: name memakai $index, dan class product-select (dipakai JavaScript) --}}
                                        <select name="items[{{ $index }}][product_id]"
                                                class="form-select product-select"
                                                required>
                                            <option value="">-- Pilih Barang --</option>
                                            @foreach ($products as $product)
                                                <option value="{{ $product->product_id }}"
                                                        data-price="{{ (float) $product->price }}"
                                                        data-stock="{{ (float) $product->stock }}"
                                                        data-min-stock="{{ (float) $product->minimum_stock }}"
                                                        {{ (string) ($oldItem['product_id'] ?? '') === (string) $product->product_id ? 'selected' : '' }}
                                                        {{ $product->stock <= 0 ? 'disabled' : '' }}>
                                                    {{ $product->product_name }}{{ $product->stock <= 0 ? ' (Stok Habis)' : '' }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td class="unit-price text-nowrap">Rp 0</td>
                                    <td class="stock-cell text-nowrap">
                                        <span class="badge bg-secondary-subtle text-secondary stock-badge">-</span>
                                    </td>
                                    <td>
                                        <input type="number"
                                               name="items[{{ $index }}][quantity]"
                                               class="form-control quantity-input"
                                               min="0.001"
                                               step="0.001"
                                               value="{{ $oldItem['quantity'] ?? 1 }}"
                                               required>
                                        <div class="text-danger small stock-warning d-none mt-1">
                                            Jumlah melebihi stok tersedia!
                                        </div>
                                    </td>
                                    <td class="row-subtotal fw-semibold text-nowrap">Rp 0</td>
                                    <td class="text-center">
                                        <button type="button"
                                                class="btn btn-outline-danger btn-sm remove-row-btn"
                                                {{ count($oldItems) <= 1 ? 'disabled' : '' }}>
                                            Hapus
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div class="d-flex flex-wrap gap-4">
                    <div>
                        <div class="small text-muted">Total Item</div>
                        <div class="fs-5 fw-semibold" id="summary-total-items">0 unit</div>
                    </div>
                    <div>
                        <div class="small text-muted">Total Transaksi</div>
                        <div class="fs-4 fw-bold text-primary" id="summary-grand-total">Rp 0</div>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <a href="{{ route('sale.index') }}" class="btn btn-light border">Batal</a>
                    <button type="submit" class="btn text-white px-4" style="background: var(--brand);">
                        Simpan Transaksi
                    </button>
                </div>
            </div>
        </div>
    </form>

    {{-- Template baris baru (dipakai tombol "+ Tambah Barang"). Isi opsi harus sama dengan baris pertama. --}}
    <template id="sale-row-template">
        <tr class="sale-item-row">
            <td>
                <select name="items[__INDEX__][product_id]"
                        class="form-select product-select"
                        required>
                    <option value="">-- Pilih Barang --</option>
                    @foreach ($products as $product)
                        <option value="{{ $product->product_id }}"
                                data-price="{{ (float) $product->price }}"
                                data-stock="{{ (float) $product->stock }}"
                                data-min-stock="{{ (float) $product->minimum_stock }}"
                                {{ $product->stock <= 0 ? 'disabled' : '' }}>
                            {{ $product->product_name }}{{ $product->stock <= 0 ? ' (Stok Habis)' : '' }}
                        </option>
                    @endforeach
                </select>
            </td>
            <td class="unit-price text-nowrap">Rp 0</td>
            <td class="stock-cell text-nowrap">
                <span class="badge bg-secondary-subtle text-secondary stock-badge">-</span>
            </td>
            <td>
                <input type="number"
                       name="items[__INDEX__][quantity]"
                       class="form-control quantity-input"
                       min="0.001"
                       step="0.001"
                       value="1"
                       required>
                <div class="text-danger small stock-warning d-none mt-1">
                    Jumlah melebihi stok tersedia!
                </div>
            </td>
            <td class="row-subtotal fw-semibold text-nowrap">Rp 0</td>
            <td class="text-center">
                <button type="button" class="btn btn-outline-danger btn-sm remove-row-btn">
                    Hapus
                </button>
            </td>
        </tr>
    </template>
@endif
@endsection

@push('scripts')
@if ($products->isNotEmpty())
<script>
document.addEventListener('DOMContentLoaded', () => {
    const tbody = document.getElementById('sale-items-body');
    const addRowBtn = document.getElementById('add-row-btn');
    const rowTemplate = document.getElementById('sale-row-template');
    const totalItemsEl = document.getElementById('summary-total-items');
    const grandTotalEl = document.getElementById('summary-grand-total');

    let nextIndex = tbody.querySelectorAll('.sale-item-row').length;

    const formatRupiah = (amount) => {
        return 'Rp ' + Math.round(amount).toLocaleString('id-ID');
    };

    // Jumlah boleh desimal (misalnya barang per kg); tampilkan tanpa nol di belakang koma
    const formatQty = (value) => {
        return (Math.round(value * 1000) / 1000).toLocaleString('id-ID');
    };

    const parseQty = (value) => Math.max(0, parseFloat(value) || 0);

    const updateRemoveButtons = () => {
        const buttons = tbody.querySelectorAll('.remove-row-btn');
        const disableDelete = buttons.length <= 1;
        buttons.forEach((btn) => {
            btn.disabled = disableDelete;
        });
    };

    const recalculate = () => {
        const rows = Array.from(tbody.querySelectorAll('.sale-item-row'));
        const requestedByProduct = {};

        // Hitung total jumlah per product_id di seluruh baris
        rows.forEach((row) => {
            const select = row.querySelector('.product-select');
            const qtyInput = row.querySelector('.quantity-input');
            const productId = select.value;
            const qty = parseQty(qtyInput.value);

            if (productId) {
                requestedByProduct[productId] = (requestedByProduct[productId] || 0) + qty;
            }
        });

        let totalItems = 0;
        let grandTotal = 0;

        rows.forEach((row) => {
            const select = row.querySelector('.product-select');
            const qtyInput = row.querySelector('.quantity-input');
            const priceCell = row.querySelector('.unit-price');
            const stockBadge = row.querySelector('.stock-badge');
            const subtotalCell = row.querySelector('.row-subtotal');
            const stockWarning = row.querySelector('.stock-warning');

            const selectedOption = select.options[select.selectedIndex];
            const productId = select.value;
            const qty = parseQty(qtyInput.value);

            if (!productId || !selectedOption) {
                priceCell.textContent = 'Rp 0';
                stockBadge.textContent = '-';
                stockBadge.className = 'badge bg-secondary-subtle text-secondary stock-badge';
                subtotalCell.textContent = 'Rp 0';
                stockWarning.classList.add('d-none');
                return;
            }

            const price = parseFloat(selectedOption.dataset.price || '0');
            const stock = parseFloat(selectedOption.dataset.stock || '0');
            const minStock = parseFloat(selectedOption.dataset.minStock || '0');
            const subtotal = price * qty;

            priceCell.textContent = formatRupiah(price);
            subtotalCell.textContent = formatRupiah(subtotal);

            stockBadge.textContent = formatQty(stock) + ' unit';
            if (stock <= 0) {
                stockBadge.className = 'badge bg-danger-subtle text-danger stock-badge';
            } else if (stock <= minStock) {
                stockBadge.className = 'badge bg-warning-subtle text-warning-emphasis stock-badge';
            } else {
                stockBadge.className = 'badge bg-success-subtle text-success stock-badge';
            }

            const combinedQty = requestedByProduct[productId] || 0;
            if (qty > 0 && combinedQty > stock + 0.0005) {
                stockWarning.classList.remove('d-none');
            } else {
                stockWarning.classList.add('d-none');
            }

            totalItems += qty;
            grandTotal += subtotal;
        });

        totalItemsEl.textContent = formatQty(totalItems) + ' unit';
        grandTotalEl.textContent = formatRupiah(grandTotal);
        updateRemoveButtons();
    };

    addRowBtn.addEventListener('click', () => {
        const html = rowTemplate.innerHTML.replaceAll('__INDEX__', String(nextIndex++));
        const wrapper = document.createElement('tbody');
        wrapper.innerHTML = html.trim();
        const newRow = wrapper.firstElementChild;
        tbody.appendChild(newRow);
        recalculate();
    });

    tbody.addEventListener('change', (event) => {
        if (event.target.classList.contains('product-select')) {
            recalculate();
        }
    });

    tbody.addEventListener('input', (event) => {
        if (event.target.classList.contains('quantity-input')) {
            recalculate();
        }
    });

    tbody.addEventListener('click', (event) => {
        const removeBtn = event.target.closest('.remove-row-btn');
        if (!removeBtn) {
            return;
        }
        const rows = tbody.querySelectorAll('.sale-item-row');
        if (rows.length <= 1) {
            return;
        }
        removeBtn.closest('.sale-item-row').remove();
        recalculate();
    });

    recalculate();
});
</script>
@endif
@endpush
