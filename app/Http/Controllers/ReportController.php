<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(): View
    {
        $completedQuery = Transaction::query()->where('status', 'completed');

        $summary = [
            'today_sales' => (float) (clone $completedQuery)->whereDate('transacted_at', today())->sum('total_amount'),
            'month_sales' => (float) (clone $completedQuery)
                ->whereYear('transacted_at', now()->year)
                ->whereMonth('transacted_at', now()->month)
                ->sum('total_amount'),
            'total_sales' => (float) (clone $completedQuery)->sum('total_amount'),
            'total_transactions' => (clone $completedQuery)->count(),
        ];

        return view('reports.index', compact('summary'));
    }
}
