<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryManagementTest extends TestCase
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

    public function test_admin_can_create_update_and_delete_category(): void
    {
        $this->actingAsAdmin();

        $this->post('/kategori', [
            'name' => 'Sembako',
            'description' => 'Beras, gula, minyak goreng',
        ])->assertRedirect('/kategori');

        $category = Category::query()->where('name', 'Sembako')->first();
        $this->assertNotNull($category);
        $this->assertSame('sembako', $category->slug);

        $this->put("/kategori/{$category->id}", [
            'name' => 'Sembako Harian',
            'description' => 'Kebutuhan pokok harian',
        ])->assertRedirect('/kategori');

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Sembako Harian',
            'slug' => 'sembako-harian',
        ]);

        $this->delete("/kategori/{$category->id}")->assertRedirect('/kategori');

        $this->assertDatabaseMissing('categories', [
            'id' => $category->id,
        ]);
    }
}
