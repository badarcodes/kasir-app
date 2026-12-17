<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CashierTransactionTest extends TestCase
{
    use RefreshDatabase;

    private function actingAsAdmin(): User
    {
        $admin = User::factory()->create([
            'username' => 'admin',
            'role' => 'admin',
        ]);

        $this->actingAs($admin);

        return $admin;
    }

    public function test_checkout_saves_transaction_items_and_decrements_stock(): void
    {
        $admin = $this->actingAsAdmin();

        $productA = Product::query()->create([
            'sku' => 'POS-001',
            'name' => 'Roti Tawar',
            'unit' => 'pack',
            'purchase_price' => 10000,
            'selling_price' => 15000,
            'stock' => 10,
        ]);

        $productB = Product::query()->create([
            'sku' => 'POS-002',
            'name' => 'Susu UHT 1L',
            'unit' => 'kotak',
            'purchase_price' => 16000,
            'selling_price' => 20000,
            'stock' => 8,
        ]);

        $response = $this->post('/kasir/checkout', [
            'customer_name' => 'Andi Wijaya',
            'payment_method' => 'cash',
            'paid_amount' => 100000,
            'items' => [
                ['product_id' => $productA->id, 'quantity' => 2], // 30.000
                ['product_id' => $productB->id, 'quantity' => 3], // 60.000
            ],
        ]);

        $response->assertRedirect('/kasir');
        $response->assertSessionHas('status');

        $transaction = Transaction::query()->with('items')->first();
        $this->assertNotNull($transaction);
        $this->assertSame($admin->id, $transaction->user_id);
        $this->assertSame('Andi Wijaya', $transaction->customer_name);
        $this->assertEquals(90000.00, (float) $transaction->subtotal);
        $this->assertEquals(90000.00, (float) $transaction->total_amount);
        $this->assertEquals(100000.00, (float) $transaction->paid_amount);
        $this->assertEquals(10000.00, (float) $transaction->change_amount);
        $this->assertCount(2, $transaction->items);

        $this->assertEquals(8.0, (float) $productA->fresh()->stock);
        $this->assertEquals(5.0, (float) $productB->fresh()->stock);
    }

    public function test_checkout_rolls_back_when_stock_is_insufficient(): void
    {
        $this->actingAsAdmin();

        $productA = Product::query()->create([
            'sku' => 'POS-010',
            'name' => 'Teh Celup',
            'unit' => 'box',
            'purchase_price' => 5000,
            'selling_price' => 7000,
            'stock' => 10,
        ]);

        $productB = Product::query()->create([
            'sku' => 'POS-011',
            'name' => 'Gula Pasir 1kg',
            'unit' => 'kg',
            'purchase_price' => 13000,
            'selling_price' => 16000,
            'stock' => 2,
        ]);

        $response = $this->from('/kasir')->post('/kasir/checkout', [
            'payment_method' => 'cash',
            'paid_amount' => 100000,
            'items' => [
                ['product_id' => $productA->id, 'quantity' => 2],
                ['product_id' => $productB->id, 'quantity' => 5], // melebihi stok 2
            ],
        ]);

        $response->assertRedirect('/kasir');
        $response->assertSessionHasErrors('items');

        $this->assertDatabaseCount('transactions', 0);
        $this->assertDatabaseCount('transaction_items', 0);
        $this->assertEquals(10.0, (float) $productA->fresh()->stock);
        $this->assertEquals(2.0, (float) $productB->fresh()->stock);
    }

    public function test_checkout_fails_when_paid_amount_is_less_than_total(): void
    {
        $this->actingAsAdmin();

        $product = Product::query()->create([
            'sku' => 'POS-020',
            'name' => 'Minyak Goreng 1L',
            'unit' => 'pouch',
            'purchase_price' => 15000,
            'selling_price' => 18000,
            'stock' => 6,
        ]);

        $response = $this->from('/kasir')->post('/kasir/checkout', [
            'payment_method' => 'cash',
            'paid_amount' => 10000,
            'items' => [
                ['product_id' => $product->id, 'quantity' => 1],
            ],
        ]);

        $response->assertRedirect('/kasir');
        $response->assertSessionHasErrors('paid_amount');
        $this->assertDatabaseCount('transactions', 0);
        $this->assertEquals(6.0, (float) $product->fresh()->stock);
    }
}
