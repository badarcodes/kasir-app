<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\StoreSetting;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StageThreeCompletionTest extends TestCase
{
    use RefreshDatabase;

    private function actingAsAdmin(): User
    {
        $admin = User::factory()->create([
            'name' => 'Admin Kasir',
            'username' => 'admin',
            'role' => 'admin',
        ]);

        $this->actingAs($admin);

        return $admin;
    }

    public function test_end_to_end_flow_from_product_to_checkout_stock_receipt_and_historical_profit(): void
    {
        $this->actingAsAdmin();

        // 1. Atur profil toko
        $this->put('/pengaturan', [
            'store_name' => 'Toko Maju Jaya',
            'store_phone' => '0811-2233-4455',
            'store_address' => 'Jl. Sudirman No. 99',
            'receipt_footer' => 'Terima kasih sudah berbelanja di Toko Maju Jaya!',
            'receipt_paper_size' => '58mm',
        ])->assertRedirect('/pengaturan');

        $this->assertDatabaseHas('store_settings', [
            'store_name' => 'Toko Maju Jaya',
            'receipt_paper_size' => '58mm',
        ]);

        // 2. Input kategori & barang
        $this->post('/kategori', [
            'name' => 'Minuman Dingin',
            'description' => 'Aneka minuman',
        ])->assertRedirect('/kategori');

        $category = Category::query()->where('name', 'Minuman Dingin')->firstOrFail();

        $this->post('/barang', [
            'sku' => 'E2E-001',
            'name' => 'Es Teh Manis Botol',
            'category_id' => $category->id,
            'unit' => 'botol',
            'purchase_price' => 3000,
            'selling_price' => 5000,
            'stock' => 20,
            'min_stock' => 5,
        ])->assertRedirect('/barang');

        $product = Product::query()->where('sku', 'E2E-001')->firstOrFail();

        // 3. Lakukan transaksi kasir (beli 4 botol => omzet 20.000, modal 12.000, untung 8.000)
        $checkoutResponse = $this->post('/kasir/checkout', [
            'customer_name' => 'Rina Kartika',
            'payment_method' => 'cash',
            'paid_amount' => 25000,
            'items' => [
                ['product_id' => $product->id, 'quantity' => 4],
            ],
        ]);

        $checkoutResponse->assertRedirect('/kasir');
        $checkoutResponse->assertSessionHas('last_transaction');

        // 4. Verifikasi stok berkurang dan snapshot purchase_price tersimpan
        $this->assertEquals(16.0, (float) $product->fresh()->stock);

        $transaction = Transaction::query()->with('items')->firstOrFail();
        $this->assertSame(1, $transaction->items->count());
        $this->assertEquals(3000.00, (float) $transaction->items->first()->purchase_price);
        $this->assertEquals(5000.00, (float) $transaction->items->first()->unit_price);

        // 5. Verifikasi cetak nota 58mm & 80mm
        $this->get("/riwayat-transaksi/{$transaction->id}/nota?size=58mm&autoprint=1")
            ->assertOk()
            ->assertSee('58mm')
            ->assertSee('Toko Maju Jaya')
            ->assertSee('Jl. Sudirman No. 99')
            ->assertSee($transaction->invoice_number)
            ->assertSee('Es Teh Manis Botol')
            ->assertSee('20.000')
            ->assertSee('25.000')
            ->assertSee('5.000')
            ->assertSee('Terima kasih sudah berbelanja di Toko Maju Jaya!')
            ->assertSee('window.print()');

        $this->get("/riwayat-transaksi/{$transaction->id}/nota?size=80mm")
            ->assertOk()
            ->assertSee('80mm')
            ->assertSee($transaction->invoice_number);

        // 6. Ubah harga beli & jual master barang SETELAH transaksi
        $product->update([
            'purchase_price' => 4800,
            'selling_price' => 9000,
        ]);

        // 7. Pastikan laporan keuntungan tetap memakai harga historis (untung tetap Rp 8.000, omzet Rp 20.000)
        foreach (['daily', 'weekly', 'monthly'] as $period) {
            $this->get('/laporan?period='.$period.'&date='.now()->toDateString())
                ->assertOk()
                ->assertSee('Rp 20.000')
                ->assertSee('Rp 8.000');
        }
    }

    public function test_transaction_history_search_and_date_filter(): void
    {
        $admin = $this->actingAsAdmin();

        $todayTx = Transaction::query()->create([
            'invoice_number' => 'INV-TODAY-0001',
            'user_id' => $admin->id,
            'customer_name' => 'Budi Hari Ini',
            'subtotal' => 15000,
            'discount' => 0,
            'total_amount' => 15000,
            'paid_amount' => 20000,
            'change_amount' => 5000,
            'payment_method' => 'cash',
            'status' => 'completed',
            'transacted_at' => now(),
        ]);

        Transaction::query()->create([
            'invoice_number' => 'INV-OLD-0001',
            'user_id' => $admin->id,
            'customer_name' => 'Pelanggan Lama',
            'subtotal' => 10000,
            'discount' => 0,
            'total_amount' => 10000,
            'paid_amount' => 10000,
            'change_amount' => 0,
            'payment_method' => 'qris',
            'status' => 'completed',
            'transacted_at' => now()->subDays(10),
        ]);

        // Pencarian
        $this->get('/riwayat-transaksi?search=INV-TODAY-0001')
            ->assertOk()
            ->assertSee('Budi Hari Ini')
            ->assertDontSee('Pelanggan Lama');

        // Filter tanggal hari ini
        $today = now()->toDateString();
        $this->get("/riwayat-transaksi?start_date={$today}&end_date={$today}")
            ->assertOk()
            ->assertSee('INV-TODAY-0001')
            ->assertDontSee('INV-OLD-0001');

        // Halaman detail transaksi
        $this->get("/riwayat-transaksi/{$todayTx->id}")
            ->assertOk()
            ->assertSee('INV-TODAY-0001');
    }

    public function test_admin_can_download_mysql_database_backup(): void
    {
        $this->actingAsAdmin();

        StoreSetting::query()->create([
            'store_name' => 'Toko Backup',
            'receipt_paper_size' => '58mm',
        ]);

        $response = $this->get('/pengaturan/backup');

        $response->assertOk();
        $this->assertStringContainsString('attachment; filename="backup_', (string) $response->headers->get('Content-Disposition'));
        $this->assertStringContainsString('.sql"', (string) $response->headers->get('Content-Disposition'));
        $this->assertStringContainsString('CREATE TABLE', $response->getContent());
        $this->assertStringContainsString('Toko Backup', $response->getContent());
    }
}
