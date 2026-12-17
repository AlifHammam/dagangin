<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::query()
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('product_code', 'like', "%{$search}%")
                      ->orWhere('product_name', 'like', "%{$search}%");
                });
            })
            ->when($request->status, function ($query, $status) {
                if (in_array($status, ['active', 'inactive'])) {
                    $query->where('status', $status);
                }
            })
            ->when($request->low_stock, function ($query) {
                $query->whereColumn('stock', '<=', 'minimum_stock');
            })
            ->orderBy('product_name')
            ->paginate(10)
            ->withQueryString();

        return view('product.index', compact('products'));
    }

    public function create()
    {
        return view('product.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_code' => 'required|string|max:50|unique:product,product_code',
            'product_name' => 'required|string|max:150',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|numeric|min:0',
            'minimum_stock' => 'required|numeric|min:0',
        ]);

        $validated['status'] = 'active';

        Product::create($validated);

        return redirect()->route('product.index')
            ->with('success', 'Barang berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        return view('product.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'product_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('product', 'product_code')
                    ->ignore($product->product_id, 'product_id'),
            ],
            'product_name' => 'required|string|max:150',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|numeric|min:0',
            'minimum_stock' => 'required|numeric|min:0',
        ]);

        $product->update($validated);

        return redirect()->route('product.index')
            ->with('success', 'Data barang berhasil diperbarui.');
    }

    public function toggleStatus(Product $product)
    {
        $product->status = $product->status === 'active'
            ? 'inactive'
            : 'active';

        $product->save();

        return redirect()->route('product.index')
            ->with('success', 'Status barang berhasil diperbarui.');
    }
}