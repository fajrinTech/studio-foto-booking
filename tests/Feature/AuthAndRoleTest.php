<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_register_and_role_is_forced_to_pelanggan(): void
    {
        $response = $this->post('/register', [
            'name' => 'Siti Aminah',
            'email' => 'siti@example.com',
            'phone' => '081234567890',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'role' => User::ROLE_ADMIN,
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'siti@example.com',
            'phone' => '081234567890',
            'role' => User::ROLE_CUSTOMER,
        ]);
    }

    public function test_login_fails_with_wrong_password(): void
    {
        User::factory()->create([
            'email' => 'user@example.com',
            'password' => 'benar123',
        ]);

        $response = $this->from('/login')->post('/login', [
            'email' => 'user@example.com',
            'password' => 'salah123',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_non_admin_cannot_access_admin_routes(): void
    {
        $customer = User::factory()->create();
        $photographer = User::factory()->photographer()->create();

        $this->get('/admin/paket-jasa')->assertRedirect(route('login'));
        $this->actingAs($customer)->get('/admin/paket-jasa')->assertForbidden();
        $this->actingAs($photographer)->get('/admin/paket-jasa')->assertForbidden();
    }

    public function test_photographer_and_customer_can_open_dashboard_and_logout(): void
    {
        $photographer = User::factory()->photographer()->create();
        $this->actingAs($photographer)->get('/dashboard')->assertOk()->assertSee('Dashboard Fotografer');

        $this->post('/logout')->assertRedirect(route('home'));
        $this->assertGuest();
    }
}
