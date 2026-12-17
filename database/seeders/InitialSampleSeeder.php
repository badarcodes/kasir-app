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
            ['name' => 'Makanan', 'description' => 'Produk makanan ringan dan kebutuhan pokok'],
            ['name' => 'Minuman', 'description' => 'Air mineral, teh, kopi, dan minuman kemasan'],
            ['name' => 'Kebutuhan Rumah', 'description' => 'Sabun, deterjen, tisu, dan perlengkapan harian'],
            ['name' => 'Alat Tulis', 'description' => 'Pulpen, buku tulis, dan perlengkapan kantor'],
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
            ['sku' => 'BRG-001', 'category' => 'Makanan', 'name' => 'Indomie Goreng Original', 'purchase_price' => 2700, 'selling_price' => 3500, 'stock' => 48, 'min_stock' => 10, 'unit' => 'pcs'],
            ['sku' => 'BRG-002', 'category' => 'Minuman', 'name' => 'Air Mineral 600ml', 'purchase_price' => 2200, 'selling_price' => 4000, 'stock' => 36, 'min_stock' => 12, 'unit' => 'botol'],
            ['sku' => 'BRG-003', 'category' => 'Minuman', 'name' => 'Teh Botol 350ml', 'purchase_price' => 3500, 'selling_price' => 5500, 'stock' => 24, 'min_stock' => 8, 'unit' => 'botol'],
            ['sku' => 'BRG-004', 'category' => 'Kebutuhan Rumah', 'name' => 'Sabun Mandi Cair 250ml', 'purchase_price' => 14500, 'selling_price' => 19000, 'stock' => 14, 'min_stock' => 5, 'unit' => 'pouch'],
            ['sku' => 'BRG-005', 'category' => 'Kebutuhan Rumah', 'name' => 'Tisu Wajah 200 Sheet', 'purchase_price' => 8500, 'selling_price' => 12000, 'stock' => 4, 'min_stock' => 5, 'unit' => 'pack'],
            ['sku' => 'BRG-006', 'category' => 'Alat Tulis', 'name' => 'Pulpen Gel Hitam 0.5mm', 'purchase_price' => 2500, 'selling_price' => 4500, 'stock' => 3, 'min_stock' => 6, 'unit' => 'pcs'],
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
                    'stock' => $item['stock'],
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
                'customer_name' => 'Budi Santoso',
                'payment_method' => 'cash',
                'transacted_at' => now()->subHours(3),
                'items' => [
                    ['sku' => 'BRG-001', 'qty' => 5],
                    ['sku' => 'BRG-002', 'qty' => 3],
                ],
                'paid_amount' => 35000,
            ],
            [
                'invoice_number' => 'INV-'.now()->format('Ymd').'-0002',
                'customer_name' => 'Siti Aminah',
                'payment_method' => 'qris',
                'transacted_at' => now()->subHours(1),
                'items' => [
                    ['sku' => 'BRG-004', 'qty' => 2],
                    ['sku' => 'BRG-005', 'qty' => 1],
                ],
                'paid_amount' => 50000,
            ],
            [
                'invoice_number' => 'INV-'.now()->subDay()->format('Ymd').'-0001',
                'customer_name' => 'Pelanggan Umum',
                'payment_method' => 'cash',
                'transacted_at' => now()->subDay()->setTime(15, 20),
                'items' => [
                    ['sku' => 'BRG-003', 'qty' => 4],
                    ['sku' => 'BRG-006', 'qty' => 3],
                ],
                'paid_amount' => 40000,
            ],
        ];

        foreach ($sampleTransactions as $txData) {
            $subtotal = 0;
            $preparedItems = [];

            foreach ($txData['items'] as $line) {
                $product = $productMap[$line['sku']];
                $lineSubtotal = (float) $product->selling_price * $line['qty'];
                $subtotal += $lineSubtotal;
                $preparedItems[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'purchase_price' => $product->purchase_price,
                    'unit_price' => $product->selling_price,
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
