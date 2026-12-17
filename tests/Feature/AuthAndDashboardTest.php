<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_dashboard(): void
    {
        $response = $this->get('/dashboard');

        $response->assertRedirect('/login');
    }

    public function test_registration_route_does_not_exist(): void
    {
        $this->get('/register')->assertNotFound();
    }

    public function test_seeded_admin_can_login_and_access_all_menu_pages(): void
    {
        $this->seed(DatabaseSeeder::class);

        $loginResponse = $this->post('/login', [
            'login' => 'admin@kasirtoko.com',
            'password' => 'password',
        ]);

        $loginResponse->assertRedirect('/dashboard');
        $this->assertAuthenticated();

        $routes = [
            '/dashboard',
            '/barang',
            '/kategori',
            '/kasir',
            '/riwayat-transaksi',
            '/laporan',
            '/pengaturan',
        ];

        foreach ($routes as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_seeded_admin_can_login_with_username_and_logout(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->post('/login', [
            'login' => 'admin',
            'password' => 'password',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs(User::query()->where('username', 'admin')->first());

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }
}
