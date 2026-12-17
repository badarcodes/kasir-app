<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\StoreSetting;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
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

        $categories = Category::query()->orderBy('name')->get();

        $productCatalog = $products->map(fn (Product $product) => [
            'id' => $product->id,
            'sku' => $product->sku,
            'name' => $product->name,
            'category_id' => $product->category_id,
            'category_name' => $product->category?->name ?? 'Tanpa Kategori',
            'unit' => $product->unit,
            'selling_price' => (float) $product->selling_price,
            'selling_price_kg' => (float) $product->selling_price_kg,
            'stock' => (float) $product->stock,
            'stock_kg' => (float) $product->stock_kg,
        ])->values();

        return view('cashier.index', compact('products', 'categories', 'productCatalog'));
    }

    public function checkout(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => ['nullable', 'string', 'max:120'],
            'payment_method' => ['required', 'in:cash,qris,transfer'],
            'paid_amount' => ['required', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.unit' => ['nullable', 'in:pcs,kg'],
            'items.*.quantity' => ['required', 'numeric', 'min:0.05'],
        ], [
            'items.required' => 'Keranjang belanja tidak boleh kosong.',
            'items.min' => 'Pilih minimal satu kue untuk diproses.',
            'paid_amount.required' => 'Nominal pembayaran wajib diisi.',
            'paid_amount.numeric' => 'Nominal pembayaran harus berupa angka.',
            'payment_method.in' => 'Metode pembayaran tidak valid.',
        ]);

        // Gabungkan item berdasarkan (product_id, unit) agar validasi stok akurat
        $groupedItems = [];
        $productIds = [];
        foreach ($validated['items'] as $item) {
            $productId = (int) $item['product_id'];
            $unit = $item['unit'] ?? 'pcs';
            $quantity = round((float) $item['quantity'], 2);

            if ($unit === 'pcs') {
                $quantity = (float) max(1, (int) round($quantity));
            }

            $key = "{$productId}_{$unit}";
            if (! isset($groupedItems[$key])) {
                $groupedItems[$key] = [
                    'product_id' => $productId,
                    'unit' => $unit,
                    'quantity' => 0.0,
                ];
            }

            $groupedItems[$key]['quantity'] = round($groupedItems[$key]['quantity'] + $quantity, 2);
            $productIds[$productId] = $productId;
        }
        ksort($productIds);

        $paidAmount = round((float) $validated['paid_amount'], 2);

        $transaction = DB::transaction(function () use ($validated, $groupedItems, $productIds, $paidAmount, $request): Transaction {
            $lockedProducts = Product::query()
                ->whereIn('id', array_values($productIds))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $subtotal = 0.0;
            $preparedItems = [];

            foreach ($groupedItems as $entry) {
                $product = $lockedProducts->get($entry['product_id']);
                $unit = $entry['unit'];
                $quantity = $entry['quantity'];

                if (! $product || ! $product->is_active) {
                    throw ValidationException::withMessages([
                        'items' => 'Salah satu kue tidak tersedia atau sudah tidak aktif.',
                    ]);
                }

                if ($unit === 'kg') {
                    if ((float) $product->selling_price_kg <= 0) {
                        throw ValidationException::withMessages([
                            'items' => "{$product->name} tidak dijual per kilo.",
                        ]);
                    }

                    if ((float) $product->stock_kg + 0.0001 < $quantity) {
                        throw ValidationException::withMessages([
                            'items' => "Stok {$product->name} (per kg) tidak mencukupi (tersedia ".Product::formatQty($product->stock_kg).' kg).',
                        ]);
                    }

                    $unitPrice = (float) $product->selling_price_kg;
                    $costPrice = (float) $product->purchase_price_kg;
                } else {
                    if ((float) $product->selling_price <= 0) {
                        throw ValidationException::withMessages([
                            'items' => "{$product->name} tidak dijual per pcs.",
                        ]);
                    }

                    if ((float) $product->stock + 0.0001 < $quantity) {
                        throw ValidationException::withMessages([
                            'items' => "Stok {$product->name} (per pcs) tidak mencukupi (tersedia ".Product::formatQty($product->stock).' pcs).',
                        ]);
                    }

                    $unitPrice = (float) $product->selling_price;
                    $costPrice = (float) $product->purchase_price;
                }

                $lineSubtotal = round($unitPrice * $quantity, 2);
                $subtotal = round($subtotal + $lineSubtotal, 2);

                $preparedItems[] = [
                    'product' => $product,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'unit' => $unit,
                    'purchase_price' => $costPrice,
                    'unit_price' => $unitPrice,
                    'quantity' => $quantity,
                    'subtotal' => $lineSubtotal,
                ];
            }

            $totalAmount = $subtotal;

            if ($paidAmount < $totalAmount) {
                throw ValidationException::withMessages([
                    'paid_amount' => 'Uang pembayaran kurang dari total belanja (Rp '.number_format($totalAmount, 0, ',', '.').').',
                ]);
            }

            $changeAmount = round($paidAmount - $totalAmount, 2);

            $transaction = Transaction::query()->create([
                'invoice_number' => $this->generateInvoiceNumber(),
                'user_id' => $request->user()->id,
                'customer_name' => filled($validated['customer_name'] ?? null)
                    ? trim($validated['customer_name'])
                    : 'Pelanggan Umum',
                'subtotal' => $subtotal,
                'discount' => 0,
                'total_amount' => $totalAmount,
                'paid_amount' => $paidAmount,
                'change_amount' => $changeAmount,
                'payment_method' => $validated['payment_method'],
                'status' => 'completed',
                'notes' => filled($validated['notes'] ?? null) ? trim($validated['notes']) : null,
                'transacted_at' => now(),
            ]);

            foreach ($preparedItems as $item) {
                TransactionItem::query()->create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $item['product_id'],
                    'product_name' => $item['product_name'],
                    'unit' => $item['unit'],
                    'purchase_price' => $item['purchase_price'],
                    'unit_price' => $item['unit_price'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['subtotal'],
                ]);

                if ($item['unit'] === 'kg') {
                    $newStockKg = max(0, round((float) $item['product']->stock_kg - $item['quantity'], 2));
                    $item['product']->update(['stock_kg' => $newStockKg]);
                } else {
                    $newStockPcs = max(0, round((float) $item['product']->stock - $item['quantity'], 2));
                    $item['product']->update(['stock' => $newStockPcs]);
                }
            }

            return $transaction;
        });

        $defaultPaperSize = StoreSetting::current()->receipt_paper_size ?: '58mm';

        return redirect()
            ->route('cashier.index')
            ->with('status', "Transaksi {$transaction->invoice_number} berhasil disimpan.")
            ->with('last_transaction', [
                'id' => $transaction->id,
                'invoice_number' => $transaction->invoice_number,
                'customer_name' => $transaction->customer_name,
                'total_amount' => (float) $transaction->total_amount,
                'paid_amount' => (float) $transaction->paid_amount,
                'change_amount' => (float) $transaction->change_amount,
                'payment_method' => strtoupper($transaction->payment_method),
                'paper_size' => $defaultPaperSize,
                'receipt_url_58' => route('transactions.receipt', ['transaction' => $transaction->id, 'size' => '58mm', 'autoprint' => 1]),
                'receipt_url_80' => route('transactions.receipt', ['transaction' => $transaction->id, 'size' => '80mm', 'autoprint' => 1]),
                'auto_print_url' => route('transactions.receipt', ['transaction' => $transaction->id, 'size' => $defaultPaperSize, 'autoprint' => 1]),
            ]);
    }

    private function generateInvoiceNumber(): string
    {
        $prefix = 'INV-'.now()->format('Ymd').'-';

        $lastInvoice = Transaction::query()
            ->where('invoice_number', 'like', $prefix.'%')
            ->orderByDesc('invoice_number')
            ->lockForUpdate()
            ->value('invoice_number');

        $nextSequence = 1;
        if ($lastInvoice) {
            $lastNumber = (int) substr($lastInvoice, strlen($prefix));
            $nextSequence = $lastNumber + 1;
        }

        return $prefix.str_pad((string) $nextSequence, 4, '0', STR_PAD_LEFT);
    }
}
