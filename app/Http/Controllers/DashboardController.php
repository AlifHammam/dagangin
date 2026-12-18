<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = Carbon::today();
        $todayStart = $today->copy()->startOfDay();
        $todayEnd = $today->copy()->endOfDay();
        $monthStart = Carbon::now()->startOfMonth();

        // Ringkasan penjualan hari ini & bulan berjalan (pakai sale_date dan total_amount).
        $todaySales = (float) Sale::whereBetween('sale_date', [$todayStart, $todayEnd])
            ->sum('total_amount');
        $todayTransactions = Sale::whereBetween('sale_date', [$todayStart, $todayEnd])
            ->count();

        $monthSales = (float) Sale::whereBetween('sale_date', [$monthStart, $todayEnd])
            ->sum('total_amount');
        $monthTransactions = Sale::whereBetween('sale_date', [$monthStart, $todayEnd])
            ->count();

        $activeProductsCount = Product::where('status', 'active')->count();
        $inactiveProductsCount = Product::where('status', 'inactive')->count();

        // Peringatan stok minimum: hanya barang aktif dengan stok <= minimum_stock.
        $lowStockQuery = Product::query()
            ->where('status', 'active')
            ->whereColumn('stock', '<=', 'minimum_stock');

        $lowStockCount = (clone $lowStockQuery)->count();
        $outOfStockCount = (clone $lowStockQuery)->where('stock', '<=', 0)->count();
        $lowStockProducts = (clone $lowStockQuery)
            ->orderBy('stock', 'asc')
            ->orderBy('product_name', 'asc')
            ->limit(5)
            ->get();

        // Data grafik penjualan 7 hari terakhir (aman untuk MySQL ONLY_FULL_GROUP_BY).
        $sevenDaysAgo = $today->copy()->subDays(6)->startOfDay();
        $dailyRows = Sale::query()
            ->selectRaw('DATE(sale_date) as sale_day, SUM(total_amount) as daily_total')
            ->whereBetween('sale_date', [$sevenDaysAgo, $todayEnd])
            ->groupBy(DB::raw('DATE(sale_date)'))
            ->pluck('daily_total', 'sale_day');

        $monthNames = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];

        $chartLabels = [];
        $chartValues = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = $today->copy()->subDays($i);
            $key = $date->toDateString();
            $chartLabels[] = $date->day . ' ' . $monthNames[$date->month];
            $chartValues[] = (float) ($dailyRows[$key] ?? 0);
        }

        $chartHasData = array_sum($chartValues) > 0;

        // 5 transaksi terbaru.
        $recentSales = Sale::with('user')
            ->withSum('details as total_items', 'quantity')
            ->orderByDesc('sale_date')
            ->orderByDesc('sale_id')
            ->limit(5)
            ->get();

        return view('dashboard.index', compact(
            'todaySales',
            'todayTransactions',
            'monthSales',
            'monthTransactions',
            'activeProductsCount',
            'inactiveProductsCount',
            'lowStockCount',
            'outOfStockCount',
            'lowStockProducts',
            'chartLabels',
            'chartValues',
            'chartHasData',
            'recentSales'
        ));
    }
}
