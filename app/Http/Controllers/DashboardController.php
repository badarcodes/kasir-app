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
        $totalStock = (float) Product::query()->sum('stock');
        $totalStockKg = (float) Product::query()->sum('stock_kg');

        $lowStockProducts = Product::query()
            ->with('category')
            ->get()
            ->filter(fn (Product $product) => $product->isLowStock())
            ->values();

        $lowStockCount = $lowStockProducts->count();
        $lowStockProducts = $lowStockProducts->take(5);

        $recentTransactions = Transaction::query()
            ->withCount('items')
            ->latest('transacted_at')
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
            'totalStockKg',
            'lowStockCount',
            'recentTransactions',
            'lowStockProducts'
        ));
    }
}
