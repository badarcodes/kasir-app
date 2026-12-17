<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;

class CashierController extends Controller
{
    public function index(): View
    {
        $products = Product::query()
            ->with('category')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('cashier.index', compact('products'));
    }
}
