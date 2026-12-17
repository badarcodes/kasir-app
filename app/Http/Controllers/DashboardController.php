<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $completedTransactions = Transaction::query()->where('status', 'completed');

        $totalSales = (float) (clone $completedTransactions)->sum('total_amount');
        $todaySales = (float) (clone $completedTransactions)
            ->whereDate('transacted_at', today())
            ->sum('total_amount');
        $monthSales = (float) (clone $completedTransactions)
            ->whereYear('transacted_at', now()->year)
            ->whereMonth('transacted_at', now()->month)
            ->sum('total_amount');

        $totalTransactions = (clone $completedTransactions)->count();
        $todayTransactions = (clone $completedTransactions)
            ->whereDate('transacted_at', today())
            ->count();

        $totalProducts = Product::query()->count();
        $totalCategories = Category::query()->count();
        $totalStock = (int) Product::query()->sum('stock');
        $lowStockCount = Product::query()->whereColumn('stock', '<=', 'min_stock')->count();

        $recentTransactions = Transaction::query()
            ->withCount('items')
            ->latest('transacted_at')
            ->limit(5)
            ->get();

        $lowStockProducts = Product::query()
            ->with('category')
            ->whereColumn('stock', '<=', 'min_stock')
            ->orderBy('stock')
            ->limit(5)
            ->get();

        return view('dashboard.index', compact(
            'totalSales',
            'todaySales',
            'monthSales',
            'totalTransactions',
            'todayTransactions',
            'totalProducts',
            'totalCategories',
            'totalStock',
            'lowStockCount',
            'recentTransactions',
            'lowStockProducts'
        ));
    }
}
