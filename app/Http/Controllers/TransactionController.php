<?php

namespace App\Http\Controllers;

use App\Models\StoreSetting;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');

        $query = Transaction::query()
            ->withCount('items')
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('invoice_number', 'like', "%{$search}%")
                        ->orWhere('customer_name', 'like', "%{$search}%");
                });
            })
            ->when($startDate, fn ($q) => $q->whereDate('transacted_at', '>=', $startDate))
            ->when($endDate, fn ($q) => $q->whereDate('transacted_at', '<=', $endDate));

        $filteredTotal = (float) (clone $query)->where('status', 'completed')->sum('total_amount');

        $transactions = $query
            ->latest('transacted_at')
            ->paginate(15)
            ->withQueryString();

        return view('transactions.index', compact(
            'transactions',
            'search',
            'startDate',
            'endDate',
            'filteredTotal'
        ));
    }

    public function show(Transaction $transaction): View
    {
        $transaction->load(['items', 'user']);

        return view('transactions.show', compact('transaction'));
    }

    public function receipt(Request $request, Transaction $transaction): View
    {
        $transaction->load(['items', 'user']);
        $setting = StoreSetting::current();

        $requestedSize = $request->query('size', $setting->receipt_paper_size ?: '58mm');
        $paperSize = in_array($requestedSize, ['58mm', '80mm'], true) ? $requestedSize : '58mm';
        $autoPrint = $request->boolean('autoprint');

        return view('transactions.receipt', compact('transaction', 'setting', 'paperSize', 'autoPrint'));
    }
}
