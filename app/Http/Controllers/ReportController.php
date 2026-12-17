<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TransactionItem;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $period = $request->query('period', 'daily');
        if (! in_array($period, ['daily', 'weekly', 'monthly'], true)) {
            $period = 'daily';
        }

        $referenceDateInput = $request->query('date', now()->toDateString());
        try {
            $referenceDate = Carbon::parse($referenceDateInput);
        } catch (\Throwable) {
            $referenceDate = now();
        }

        [$startAt, $endAt, $periodLabel] = match ($period) {
            'weekly' => [
                $referenceDate->copy()->startOfWeek(),
                $referenceDate->copy()->endOfWeek(),
                $referenceDate->copy()->startOfWeek()->format('d M Y').' - '.$referenceDate->copy()->endOfWeek()->format('d M Y'),
            ],
            'monthly' => [
                $referenceDate->copy()->startOfMonth(),
                $referenceDate->copy()->endOfMonth(),
                $referenceDate->copy()->translatedFormat('F Y'),
            ],
            default => [
                $referenceDate->copy()->startOfDay(),
                $referenceDate->copy()->endOfDay(),
                $referenceDate->copy()->translatedFormat('d F Y'),
            ],
        };

        $transactionsQuery = Transaction::query()
            ->where('status', 'completed')
            ->whereBetween('transacted_at', [$startAt, $endAt]);

        $totalRevenue = (float) (clone $transactionsQuery)->sum('total_amount');
        $totalTransactions = (clone $transactionsQuery)->count();

        // Menggunakan harga beli & harga jual yang tersimpan pada transaction_items saat transaksi
        $itemAggregates = TransactionItem::query()
            ->join('transactions', 'transactions.id', '=', 'transaction_items.transaction_id')
            ->where('transactions.status', 'completed')
            ->whereBetween('transactions.transacted_at', [$startAt, $endAt])
            ->selectRaw('COALESCE(SUM(transaction_items.quantity), 0) as total_items_sold')
            ->selectRaw('COALESCE(SUM(transaction_items.purchase_price * transaction_items.quantity), 0) as total_cost')
            ->selectRaw('COALESCE(SUM((transaction_items.unit_price - transaction_items.purchase_price) * transaction_items.quantity), 0) as estimated_profit')
            ->first();

        $totalItemsSold = (float) ($itemAggregates->total_items_sold ?? 0);
        $totalCost = (float) ($itemAggregates->total_cost ?? 0);
        $estimatedProfit = (float) ($itemAggregates->estimated_profit ?? 0);

        $dailyBreakdown = Transaction::query()
            ->leftJoin('transaction_items', 'transactions.id', '=', 'transaction_items.transaction_id')
            ->where('transactions.status', 'completed')
            ->whereBetween('transactions.transacted_at', [$startAt, $endAt])
            ->select(
                DB::raw('DATE(transactions.transacted_at) as sale_date'),
                DB::raw('COUNT(DISTINCT transactions.id) as tx_count'),
                DB::raw('COALESCE(SUM(transaction_items.quantity), 0) as items_sold'),
                DB::raw('COALESCE(SUM(transaction_items.subtotal), 0) as revenue'),
                DB::raw('COALESCE(SUM((transaction_items.unit_price - transaction_items.purchase_price) * transaction_items.quantity), 0) as profit')
            )
            ->groupBy('sale_date')
            ->orderByDesc('sale_date')
            ->get();

        $transactions = (clone $transactionsQuery)
            ->with('items')
            ->latest('transacted_at')
            ->limit(25)
            ->get();

        return view('reports.index', [
            'period' => $period,
            'referenceDate' => $referenceDate->toDateString(),
            'periodLabel' => $periodLabel,
            'summary' => [
                'total_revenue' => $totalRevenue,
                'total_transactions' => $totalTransactions,
                'total_items_sold' => $totalItemsSold,
                'total_cost' => $totalCost,
                'estimated_profit' => $estimatedProfit,
            ],
            'dailyBreakdown' => $dailyBreakdown,
            'transactions' => $transactions,
        ]);
    }
}
