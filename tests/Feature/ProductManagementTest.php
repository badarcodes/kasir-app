<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductManagementTest extends TestCase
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

    public function test_admin_can_create_update_search_and_delete_product(): void
    {
        $this->actingAsAdmin();

        $category = Category::query()->create([
            'name' => 'Minuman',
            'slug' => 'minuman',
        ]);

        $this->post('/barang', [
            'sku' => 'brg-101',
            'name' => 'Kopi Susu 250ml',
            'category_id' => $category->id,
            'unit' => 'botol',
            'purchase_price' => 6000,
            'selling_price' => 8500,
            'stock' => 25,
            'min_stock' => 5,
        ])->assertRedirect('/barang');

        $product = Product::query()->where('sku', 'BRG-101')->first();
        $this->assertNotNull($product);
        $this->assertSame('Kopi Susu 250ml', $product->name);

        // Pencarian berdasarkan nama
        $this->get('/barang?search=Kopi')
            ->assertOk()
            ->assertSee('Kopi Susu 250ml');

        // Pencarian berdasarkan kode barang
        $this->get('/barang?search=BRG-101')
            ->assertOk()
            ->assertSee('Kopi Susu 250ml');

        // Update barang
        $this->put("/barang/{$product->id}", [
            'sku' => 'BRG-101',
            'name' => 'Kopi Susu Gula Aren',
            'category_id' => $category->id,
            'unit' => 'botol',
            'purchase_price' => 6500,
            'selling_price' => 9500,
            'stock' => 30,
            'min_stock' => 5,
        ])->assertRedirect('/barang');

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Kopi Susu Gula Aren',
            'stock' => 30,
        ]);

        // Hapus barang
        $this->delete("/barang/{$product->id}")->assertRedirect('/barang');

        $this->assertDatabaseMissing('products', [
            'id' => $product->id,
        ]);
    }
}
