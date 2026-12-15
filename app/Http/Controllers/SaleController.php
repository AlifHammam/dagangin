<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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

        $baseQuery = Sale::query()
            ->when($startDate, fn ($query) => $query->whereDate('created_at', '>=', $startDate))
            ->when($endDate, fn ($query) => $query->whereDate('created_at', '<=', $endDate));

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
     */
    public function create()
    {
        $products = Product::where('status', 'active')
            ->orderBy('product_name', 'asc')
            ->get([
                'product_id',
                'product_name',
                'price',
                'stock',
                'minimum_stock'
            ]);

    return view('sale.create', compact('products'));
    }

    /**
     * Simpan transaksi penjualan, hitung total, dan kurangi stok secara otomatis.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            [
                'items' => ['required', 'array', 'min:1'],
                'items.*.product_id' => ['required', 'integer', 'exists:product,product_id'],
                'items.*.quantity' => ['required', 'integer', 'min:1'],
            ],
            [
                'items.required' => 'Pilih minimal satu barang untuk transaksi.',
                'items.array' => 'Format daftar barang tidak valid.',
                'items.min' => 'Pilih minimal satu barang untuk transaksi.',
                'items.*.product_id.required' => 'Barang pada setiap baris wajib dipilih.',
                'items.*.product_id.integer' => 'Barang yang dipilih tidak valid.',
                'items.*.product_id.exists' => 'Barang yang dipilih tidak ditemukan di database.',
                'items.*.quantity.required' => 'Jumlah barang wajib diisi.',
                'items.*.quantity.integer' => 'Jumlah barang harus berupa bilangan bulat.',
                'items.*.quantity.min' => 'Jumlah barang minimal 1 unit.',
            ]
        );

        // Gabungkan jumlah jika barang yang sama dipilih di lebih dari satu baris
        $aggregatedItems = [];
        foreach ($validated['items'] as $item) {
            $productId = (int) $item['product_id'];
            $quantity = (int) $item['quantity'];
            $aggregatedItems[$productId] = ($aggregatedItems[$productId] ?? 0) + $quantity;
        }

        $sale = DB::transaction(function () use ($aggregatedItems): Sale {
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

                if (! $product) {
                    $stockErrors[] = 'Salah satu barang yang dipilih tidak tersedia.';
                    continue;
                }

                if ($quantity > $product->stock) {
                    $stockErrors[] = sprintf(
                        'Stok barang "%s" tidak mencukupi (tersedia: %d, diminta: %d).',
                        $product->name,
                        $product->stock,
                        $quantity
                    );
                    continue;
                }

                $unitPrice = (float) $product->price;
                $subtotal = round($unitPrice * $quantity, 2);
                $grandTotal = round($grandTotal + $subtotal, 2);

                $lineItems[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'price' => $unitPrice,
                    'subtotal' => $subtotal,
                ];
            }

            if ($stockErrors !== []) {
                throw ValidationException::withMessages([
                    'items' => $stockErrors,
                ]);
            }

            $userId = auth()->id() ?? User::query()->value('user_id');

            $sale = Sale::create([
                'user_id' => $userId,
                'total' => $grandTotal,
            ]);

            foreach ($lineItems as $item) {
                SaleDetail::create([
                    'sale_id' => $sale->sale_id,
                    'product_id' => $item['product']->product_id,
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'subtotal' => $item['subtotal'],
                ]);

                $item['product']->decrement('stock', $item['quantity']);
            }

            return $sale;
        });

        return redirect()
            ->route('sale.show', $sale)
            ->with(
                'success',
                'Transaksi #' . $sale->sale_id . ' berhasil disimpan. Total: Rp ' . number_format((float) $sale->total, 0, ',', '.')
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
}

