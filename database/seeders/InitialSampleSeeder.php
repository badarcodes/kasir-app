<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class InitialSampleSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Kue Kering', 'description' => 'Nastar, kastengel, putri salju, dan aneka kue kering kiloan atau satuan'],
            ['name' => 'Kue Basah', 'description' => 'Jajanan pasar dan kue basah segar setiap hari'],
            ['name' => 'Roti & Bolu', 'description' => 'Roti lembut, brownies panggang, dan bolu gulung'],
            ['name' => 'Kue Tart & Spesial', 'description' => 'Kue ulang tahun, lapis legit, dan hampers spesial'],
        ];

        $categoryMap = [];
        foreach ($categories as $item) {
            $category = Category::query()->updateOrCreate(
                ['slug' => Str::slug($item['name'])],
                [
                    'name' => $item['name'],
                    'description' => $item['description'],
                ]
            );
            $categoryMap[$item['name']] = $category->id;
        }

        $products = [
            [
                'sku' => 'KUE-001',
                'category' => 'Kue Kering',
                'name' => 'Nastar Wijsman Premium',
                'purchase_price' => 2000,
                'selling_price' => 3500,
                'purchase_price_kg' => 75000,
                'selling_price_kg' => 115000,
                'stock' => 60,
                'stock_kg' => 8.5,
                'min_stock' => 10,
                'unit' => 'pcs',
            ],
            [
                'sku' => 'KUE-002',
                'category' => 'Kue Kering',
                'name' => 'Kastengel Keju Edam',
                'purchase_price' => 2500,
                'selling_price' => 4000,
                'purchase_price_kg' => 85000,
                'selling_price_kg' => 125000,
                'stock' => 45,
                'stock_kg' => 6.0,
                'min_stock' => 10,
                'unit' => 'pcs',
            ],
            [
                'sku' => 'KUE-003',
                'category' => 'Kue Kering',
                'name' => 'Putri Salju Mete',
                'purchase_price' => 1800,
                'selling_price' => 3000,
                'purchase_price_kg' => 65000,
                'selling_price_kg' => 98000,
                'stock' => 30,
                'stock_kg' => 1.5,
                'min_stock' => 10,
                'unit' => 'pcs',
            ],
            [
                'sku' => 'KUE-004',
                'category' => 'Kue Kering',
                'name' => 'Lidah Kucing Butter',
                'purchase_price' => 0,
                'selling_price' => 0,
                'purchase_price_kg' => 58000,
                'selling_price_kg' => 88000,
                'stock' => 0,
                'stock_kg' => 5.0,
                'min_stock' => 2,
                'unit' => 'kg',
            ],
            [
                'sku' => 'KUE-005',
                'category' => 'Kue Basah',
                'name' => 'Risoles Mayo Smoked Beef',
                'purchase_price' => 3000,
                'selling_price' => 5000,
                'purchase_price_kg' => 0,
                'selling_price_kg' => 0,
                'stock' => 28,
                'stock_kg' => 0,
                'min_stock' => 8,
                'unit' => 'pcs',
            ],
            [
                'sku' => 'KUE-006',
                'category' => 'Roti & Bolu',
                'name' => 'Brownies Fudgy Cokelat',
                'purchase_price' => 30000,
                'selling_price' => 48000,
                'purchase_price_kg' => 0,
                'selling_price_kg' => 0,
                'stock' => 4,
                'stock_kg' => 0,
                'min_stock' => 5,
                'unit' => 'pcs',
            ],
            [
                'sku' => 'KUE-007',
                'category' => 'Roti & Bolu',
                'name' => 'Donat Kentang Glaze',
                'purchase_price' => 3500,
                'selling_price' => 6000,
                'purchase_price_kg' => 0,
                'selling_price_kg' => 0,
                'stock' => 24,
                'stock_kg' => 0,
                'min_stock' => 6,
                'unit' => 'pcs',
            ],
        ];

        $productMap = [];
        foreach ($products as $item) {
            $product = Product::query()->updateOrCreate(
                ['sku' => $item['sku']],
                [
                    'category_id' => $categoryMap[$item['category']] ?? null,
                    'name' => $item['name'],
                    'purchase_price' => $item['purchase_price'],
                    'selling_price' => $item['selling_price'],
                    'purchase_price_kg' => $item['purchase_price_kg'],
                    'selling_price_kg' => $item['selling_price_kg'],
                    'stock' => $item['stock'],
                    'stock_kg' => $item['stock_kg'],
                    'min_stock' => $item['min_stock'],
                    'unit' => $item['unit'],
                    'is_active' => true,
                ]
            );
            $productMap[$item['sku']] = $product;
        }

        $admin = User::query()->where('email', 'admin@kasirtoko.com')->first();
        if (! $admin || Transaction::query()->exists()) {
            return;
        }

        $sampleTransactions = [
            [
                'invoice_number' => 'INV-'.now()->format('Ymd').'-0001',
                'customer_name' => 'Ibu Dewi',
                'payment_method' => 'cash',
                'transacted_at' => now()->subHours(2),
                'items' => [
                    ['sku' => 'KUE-001', 'unit' => 'kg', 'qty' => 0.5],
                    ['sku' => 'KUE-005', 'unit' => 'pcs', 'qty' => 6],
                ],
                'paid_amount' => 100000,
            ],
            [
                'invoice_number' => 'INV-'.now()->format('Ymd').'-0002',
                'customer_name' => 'Pak Hendra',
                'payment_method' => 'qris',
                'transacted_at' => now()->subHour(),
                'items' => [
                    ['sku' => 'KUE-002', 'unit' => 'kg', 'qty' => 1.0],
                    ['sku' => 'KUE-006', 'unit' => 'pcs', 'qty' => 1],
                ],
                'paid_amount' => 173000,
            ],
            [
                'invoice_number' => 'INV-'.now()->subDay()->format('Ymd').'-0001',
                'customer_name' => 'Pelanggan Umum',
                'payment_method' => 'cash',
                'transacted_at' => now()->subDay()->setTime(14, 30),
                'items' => [
                    ['sku' => 'KUE-001', 'unit' => 'pcs', 'qty' => 10],
                    ['sku' => 'KUE-007', 'unit' => 'pcs', 'qty' => 4],
                ],
                'paid_amount' => 60000,
            ],
        ];

        foreach ($sampleTransactions as $txData) {
            $subtotal = 0;
            $preparedItems = [];

            foreach ($txData['items'] as $line) {
                $product = $productMap[$line['sku']];
                $isKg = $line['unit'] === 'kg';
                $unitPrice = $isKg ? (float) $product->selling_price_kg : (float) $product->selling_price;
                $costPrice = $isKg ? (float) $product->purchase_price_kg : (float) $product->purchase_price;
                $lineSubtotal = round($unitPrice * $line['qty'], 2);
                $subtotal = round($subtotal + $lineSubtotal, 2);

                $preparedItems[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'unit' => $line['unit'],
                    'purchase_price' => $costPrice,
                    'unit_price' => $unitPrice,
                    'quantity' => $line['qty'],
                    'subtotal' => $lineSubtotal,
                ];
            }

            $transaction = Transaction::query()->create([
                'invoice_number' => $txData['invoice_number'],
                'user_id' => $admin->id,
                'customer_name' => $txData['customer_name'],
                'subtotal' => $subtotal,
                'discount' => 0,
                'total_amount' => $subtotal,
                'paid_amount' => $txData['paid_amount'],
                'change_amount' => max(0, $txData['paid_amount'] - $subtotal),
                'payment_method' => $txData['payment_method'],
                'status' => 'completed',
                'transacted_at' => $txData['transacted_at'],
            ]);

            foreach ($preparedItems as $item) {
                TransactionItem::query()->create([
                    'transaction_id' => $transaction->id,
                    ...$item,
                ]);
            }
        }
    }
}
