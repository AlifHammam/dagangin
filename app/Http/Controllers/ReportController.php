<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleDetail;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    /**
     * Tampilkan laporan penjualan per periode beserta rekap produk terlaris.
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

        $todayStr = Carbon::today()->toDateString();
        $sevenDaysStr = Carbon::today()->subDays(6)->toDateString();
        $monthStartStr = Carbon::now()->startOfMonth()->toDateString();

        $rawStart = $validated['start_date'] ?? null;
        $rawEnd = $validated['end_date'] ?? null;

        if ($rawStart && ! $rawEnd) {
            $startDate = Carbon::parse($rawStart)->toDateString();
            $endDate = $startDate > $todayStr ? $startDate : $todayStr;
        } elseif (! $rawStart && $rawEnd) {
            $endDate = Carbon::parse($rawEnd)->toDateString();
            $startDate = Carbon::parse($endDate)->startOfMonth()->toDateString();
        } else {
            $startDate = $rawStart ? Carbon::parse($rawStart)->toDateString() : $monthStartStr;
            $endDate = $rawEnd ? Carbon::parse($rawEnd)->toDateString() : $todayStr;
        }

        $rangeStart = Carbon::parse($startDate)->startOfDay();
        $rangeEnd = Carbon::parse($endDate)->endOfDay();

        $totalTransactions = Sale::whereBetween('sale_date', [$rangeStart, $rangeEnd])->count();
        $totalRevenue = (float) Sale::whereBetween('sale_date', [$rangeStart, $rangeEnd])->sum('total_amount');
        $totalItemsSold = (float) SaleDetail::query()
            ->join('sale', 'sale.sale_id', '=', 'sale_detail.sale_id')
            ->whereBetween('sale.sale_date', [$rangeStart, $rangeEnd])
            ->sum('sale_detail.quantity');

        // Rekap penjualan per produk (aman untuk MySQL ONLY_FULL_GROUP_BY).
        $productSummary = SaleDetail::query()
            ->join('sale', 'sale.sale_id', '=', 'sale_detail.sale_id')
            ->whereBetween('sale.sale_date', [$rangeStart, $rangeEnd])
            ->select([
                'sale_detail.product_id',
                'sale_detail.product_name',
                DB::raw('SUM(sale_detail.quantity) as total_qty'),
                DB::raw('SUM(sale_detail.total) as total_revenue'),
            ])
            ->groupBy('sale_detail.product_id', 'sale_detail.product_name')
            ->orderByDesc('total_revenue')
            ->orderByDesc('total_qty')
            ->get();

        $sales = Sale::with('user')
            ->withSum('details as total_items', 'quantity')
            ->whereBetween('sale_date', [$rangeStart, $rangeEnd])
            ->orderByDesc('sale_date')
            ->orderByDesc('sale_id')
            ->get();

        return view('report.index', compact(
            'startDate',
            'endDate',
            'todayStr',
            'sevenDaysStr',
            'monthStartStr',
            'totalTransactions',
            'totalRevenue',
            'totalItemsSold',
            'productSummary',
            'sales'
        ));
    }
}
