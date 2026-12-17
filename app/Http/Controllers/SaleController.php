<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\StockHistory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SaleController extends Controller
{
    /**
     * Tampilkan riwayat transaksi penjualan dengan filter tanggal opsional.
     */
    public function index(Request $request): View
    {
        $validated = $request->validate(
            [
                'start_date' => ['nullable', 'date'],
                'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            ],
            [
                'start_date.date' => 'Format tanggal awal tidak valid.',
                'end_date.date' => 'Format tanggal akhir tidak valid.',
                'end_date.after_or_equal' => 'Tanggal akhir harus sama dengan atau setelah tanggal awal.',
            ]
        );

        $startDate = $validated['start_date'] ?? null;
        $endDate = $validated['end_date'] ?? null;

        // Filter memakai sale_date (tanggal transaksi), bukan created_at.
        $baseQuery = Sale::query()
            ->when($startDate, fn ($query) => $query->whereDate('sale_date', '>=', $startDate))
            ->when($endDate, fn ($query) => $query->whereDate('sale_date', '<=', $endDate));

        $totalTransactions = (clone $baseQuery)->count();
        $totalRevenue = (float) (clone $baseQuery)->sum('total_amount');

        $sales = $baseQuery
            ->with(['user', 'details.product'])
            ->withSum('details as total_items', 'quantity')
            ->latest('sale_id')
            ->paginate(15)
            ->withQueryString();

        return view('sale.index', compact(
            'sales',
            'totalTransactions',
            'totalRevenue',
            'startDate',
            'endDate'
        ));
    }

    /**
     * Tampilkan form pencatatan transaksi penjualan baru.
     * Hanya barang aktif yang bisa dijual.
     */
    public function create(): View
    {
        $products = Product::query()
            ->where('status', 'active')
            ->orderBy('product_name')
            ->get(['product_id', 'product_code', 'product_name', 'price', 'stock', 'minimum_stock']);

        return view('sale.create', compact('products'));
    }

    /**
     * Simpan transaksi penjualan, hitung total, kurangi stok, dan catat riwayat stok.
     * Semuanya dalam satu database transaction: jika ada yang gagal, tidak ada yang tersimpan.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            [
                'items' => ['required', 'array', 'min:1'],
                'items.*.product_id' => [
                    'required',
                    'integer',
                    Rule::exists('product', 'product_id')->where('status', 'active'),
                ],
                // Stok disimpan desimal (misalnya barang per kg), jadi jumlah boleh desimal.
                'items.*.quantity' => ['required', 'numeric', 'min:0.001'],
            ],
            [
                'items.required' => 'Pilih minimal satu barang untuk transaksi.',
                'items.array' => 'Format daftar barang tidak valid.',
                'items.min' => 'Pilih minimal satu barang untuk transaksi.',
                'items.*.product_id.required' => 'Barang pada setiap baris wajib dipilih.',
                'items.*.product_id.integer' => 'Barang yang dipilih tidak valid.',
                'items.*.product_id.exists' => 'Barang yang dipilih tidak ditemukan atau sudah nonaktif.',
                'items.*.quantity.required' => 'Jumlah barang wajib diisi.',
                'items.*.quantity.numeric' => 'Jumlah barang harus berupa angka.',
                'items.*.quantity.min' => 'Jumlah barang harus lebih dari 0.',
            ]
        );

        // Gabungkan jumlah jika barang yang sama dipilih di lebih dari satu baris
        $aggregatedItems = [];
        foreach ($validated['items'] as $item) {
            $productId = (int) $item['product_id'];
            $quantity = round((float) $item['quantity'], 3);
            $aggregatedItems[$productId] = round(($aggregatedItems[$productId] ?? 0) + $quantity, 3);
        }

        $userId = auth()->id();

        $sale = DB::transaction(function () use ($aggregatedItems, $userId): Sale {
            $productIds = array_keys($aggregatedItems);
            sort($productIds);

            // Kunci baris produk untuk mencegah race condition saat stok diperiksa dan dikurangi
            $products = Product::query()
                ->whereIn('product_id', $productIds)
                ->orderBy('product_id')
                ->lockForUpdate()
                ->get()
                ->keyBy('product_id');

            $stockErrors = [];
            $lineItems = [];
            $grandTotal = 0.0;

            foreach ($aggregatedItems as $productId => $quantity) {
                $product = $products->get($productId);

                if (! $product || $product->status !== 'active') {
                    $stockErrors[] = 'Salah satu barang yang dipilih tidak tersedia.';
                    continue;
                }

                $stockBefore = round((float) $product->stock, 3);

                if ($quantity > $stockBefore) {
                    $stockErrors[] = sprintf(
                        'Stok barang "%s" tidak mencukupi (tersedia: %s, diminta: %s).',
                        $product->product_name,
                        $this->formatQuantity($stockBefore),
                        $this->formatQuantity($quantity)
                    );
                    continue;
                }

                $unitPrice = round((float) $product->price, 2);
                $lineTotal = round($unitPrice * $quantity, 2);
                $grandTotal = round($grandTotal + $lineTotal, 2);

                $lineItems[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'total' => $lineTotal,
                    'stock_before' => $stockBefore,
                ];
            }

            if ($stockErrors !== []) {
                throw ValidationException::withMessages([
                    'items' => $stockErrors,
                ]);
            }

            $sale = Sale::create([
                'invoice_num' => $this->generateInvoiceNumber(),
                'user_id' => $userId,
                'sale_date' => now(),
                'total_amount' => $grandTotal,
            ]);

            foreach ($lineItems as $item) {
                $product = $item['product'];

                // Nama dan harga disalin ke detail sebagai catatan saat transaksi terjadi.
                $detail = SaleDetail::create([
                    'sale_id' => $sale->sale_id,
                    'product_id' => $product->product_id,
                    'product_name' => $product->product_name,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'total' => $item['total'],
                ]);

                $stockAfter = round($item['stock_before'] - $item['quantity'], 3);

                $product->stock = $stockAfter;
                $product->save();

                StockHistory::create([
                    'product_id' => $product->product_id,
                    'user_id' => $userId,
                    'sale_detail_id' => $detail->sale_detail_id,
                    'movement_type' => 'sale',
                    'quantity_before' => $item['stock_before'],
                    'quantity_change' => -$item['quantity'],
                    'quantity_after' => $stockAfter,
                    'notes' => $sale->invoice_num,
                ]);
            }

            return $sale;
        });

        return redirect()
            ->route('sale.show', $sale)
            ->with(
                'success',
                'Transaksi ' . $sale->invoice_num . ' berhasil disimpan. Total: Rp ' . number_format((float) $sale->total_amount, 0, ',', '.')
            );
    }

    /**
     * Tampilkan detail satu transaksi penjualan.
     */
    public function show(Sale $sale): View
    {
        $sale->load(['user', 'details.product']);

        return view('sale.show', compact('sale'));
    }

    /**
     * Nomor invoice berformat INV-YYYYMMDD-0001, urut per hari.
     * Dipanggil di dalam database transaction.
     */
    private function generateInvoiceNumber(): string
    {
        $prefix = 'INV-' . now()->format('Ymd') . '-';

        $last = Sale::query()
            ->where('invoice_num', 'like', $prefix . '%')
            ->lockForUpdate()
            ->orderByDesc('invoice_num')
            ->value('invoice_num');

        $next = $last ? ((int) substr($last, -4)) + 1 : 1;

        return $prefix . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Tampilkan jumlah tanpa nol di belakang koma: 3.000 menjadi "3", 1.500 menjadi "1,5".
     */
    private function formatQuantity(float $value): string
    {
        return rtrim(rtrim(number_format($value, 3, ',', '.'), '0'), ',');
    }
}
