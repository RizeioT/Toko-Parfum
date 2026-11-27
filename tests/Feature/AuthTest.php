<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuildsShop;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase, BuildsShop;

    public function test_register_creates_customer_and_logs_in(): void
    {
        $response = $this->post('/daftar', [
            'name' => 'Budi',
            'email' => 'budi@example.test',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $response->assertRedirect(route('shop.index'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'budi@example.test', 'role' => 'customer']);
    }

    public function test_register_cannot_make_yourself_admin(): void
    {
        $this->post('/daftar', [
            'name' => 'Nakal',
            'email' => 'nakal@example.test',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'role' => 'admin',
        ]);

        $this->assertDatabaseHas('users', ['email' => 'nakal@example.test', 'role' => 'customer']);
    }

    public function test_register_validates_input(): void
    {
        $this->post('/daftar', [
            'name' => '',
            'email' => 'bukan-email',
            'password' => 'pendek',
            'password_confirmation' => 'beda',
        ])->assertSessionHasErrors(['name', 'email', 'password']);

        $this->assertGuest();
    }

    public function test_register_rejects_duplicate_email(): void
    {
        $this->makeCustomer('sama@example.test');

        $this->post('/daftar', [
            'name' => 'Lain',
            'email' => 'sama@example.test',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertSessionHasErrors('email');
    }

    public function test_customer_login_goes_to_catalog(): void
    {
        $customer = $this->makeCustomer();

        $this->post('/masuk', ['email' => $customer->email, 'password' => 'rahasia123'])
            ->assertRedirect(route('shop.index'));

        $this->assertAuthenticatedAs($customer);
    }

    public function test_admin_login_goes_to_dashboard(): void
    {
        $admin = $this->makeAdmin();

        $this->post('/masuk', ['email' => $admin->email, 'password' => 'rahasia123'])
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_login_with_wrong_password_fails(): void
    {
        $customer = $this->makeCustomer();

        $this->post('/masuk', ['email' => $customer->email, 'password' => 'salah'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_login_is_throttled_after_five_failures(): void
    {
        $customer = $this->makeCustomer();

        for ($i = 0; $i < 5; $i++) {
            $this->post('/masuk', ['email' => $customer->email, 'password' => 'salah'])
                ->assertSessionHasErrors('email');
        }

        // Percobaan ke-6 ditolak, walaupun kata sandinya benar.
        $this->post('/masuk', ['email' => $customer->email, 'password' => 'rahasia123'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
        $this->assertStringContainsString('Terlalu banyak', session('errors')->first('email'));
    }

    public function test_logout_ends_session(): void
    {
        $customer = $this->makeCustomer();

        $this->actingAs($customer)->post('/keluar')->assertRedirect(route('shop.index'));

        $this->assertGuest();
    }

    public function test_guest_is_redirected_to_login_for_protected_pages(): void
    {
        $this->get('/pesanan')->assertRedirect(route('login'));
        $this->get('/checkout')->assertRedirect(route('login'));
    }

    public function test_logged_in_user_cannot_open_login_page(): void
    {
        $this->actingAs($this->makeCustomer())->get('/masuk')->assertRedirect();
    }
}
