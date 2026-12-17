<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BakeryPricingTest extends TestCase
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

    public function test_bakery_product_can_be_sold_per_pcs_and_per_kg_in_same_transaction(): void
    {
        $this->actingAsAdmin();

        $this->post('/barang', [
            'sku' => 'KUE-TEST-1',
            'name' => 'Nastar Premium',
            'unit' => 'pcs',
            'purchase_price' => 2000,
            'selling_price' => 3500,
            'stock' => 20,
            'purchase_price_kg' => 80000,
            'selling_price_kg' => 120000,
            'stock_kg' => 5.0,
            'min_stock' => 5,
        ])->assertRedirect('/barang');

        $product = Product::query()->where('sku', 'KUE-TEST-1')->firstOrFail();

        // Beli 4 pcs (14.000, modal 8.000, untung 6.000) + 0.5 kg (60.000, modal 40.000, untung 20.000)
        // Total = 74.000, Total untung = 26.000
        $this->post('/kasir/checkout', [
            'customer_name' => 'Ibu Sari',
            'payment_method' => 'cash',
            'paid_amount' => 100000,
            'items' => [
                ['product_id' => $product->id, 'unit' => 'pcs', 'quantity' => 4],
                ['product_id' => $product->id, 'unit' => 'kg', 'quantity' => 0.5],
            ],
        ])->assertRedirect('/kasir');

        $fresh = $product->fresh();
        $this->assertEquals(16.00, (float) $fresh->stock);
        $this->assertEquals(4.50, (float) $fresh->stock_kg);

        $transaction = Transaction::query()->with('items')->firstOrFail();
        $this->assertEquals(74000.00, (float) $transaction->total_amount);
        $this->assertEquals(26000.00, (float) $transaction->change_amount);
        $this->assertCount(2, $transaction->items);

        // Nota memuat satuan pcs dan kg
        $this->get("/riwayat-transaksi/{$transaction->id}/nota?size=58mm")
            ->assertOk()
            ->assertSee('4 pcs x 3.500')
            ->assertSee('0,5 kg x 120.000');

        // Laporan menghitung omzet 74.000 & keuntungan 26.000
        $this->get('/laporan?period=daily&date='.now()->toDateString())
            ->assertOk()
            ->assertSee('Rp 74.000')
            ->assertSee('Rp 26.000');
    }

    public function test_checkout_rolls_back_when_kg_stock_is_insufficient(): void
    {
        $this->actingAsAdmin();

        $product = Product::query()->create([
            'sku' => 'KUE-KG-1',
            'name' => 'Lidah Kucing',
            'unit' => 'kg',
            'purchase_price' => 0,
            'selling_price' => 0,
            'purchase_price_kg' => 60000,
            'selling_price_kg' => 90000,
            'stock' => 0,
            'stock_kg' => 0.5,
        ]);

        $this->from('/kasir')->post('/kasir/checkout', [
            'payment_method' => 'cash',
            'paid_amount' => 100000,
            'items' => [
                ['product_id' => $product->id, 'unit' => 'kg', 'quantity' => 1.0],
            ],
        ])->assertRedirect('/kasir')->assertSessionHasErrors('items');

        $this->assertDatabaseCount('transactions', 0);
        $this->assertEquals(0.50, (float) $product->fresh()->stock_kg);
    }
}
