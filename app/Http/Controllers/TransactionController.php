<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function index(): View
    {
        $transactions = Transaction::query()
            ->withCount('items')
            ->latest('transacted_at')
            ->get();

        return view('transactions.index', compact('transactions'));
    }
}
