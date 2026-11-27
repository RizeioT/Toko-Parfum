<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\Concerns\BuildsShop;
use Tests\TestCase;

class ErrorPagesTest extends TestCase
{
    use RefreshDatabase, BuildsShop;

    public function test_unknown_url_shows_custom_404(): void
    {
        $this->get('/halaman-yang-tidak-ada')
            ->assertNotFound()
            ->assertSee('Halaman tidak ditemukan')
            ->assertSee('Kembali ke katalog');
    }

    public function test_unknown_product_shows_custom_404(): void
    {
        $this->get('/produk/tidak-ada')
            ->assertNotFound()
            ->assertSee('Halaman tidak ditemukan');
    }

    public function test_customer_on_admin_page_sees_custom_403_with_reason(): void
    {
        $this->actingAs($this->makeCustomer())
            ->get('/admin')
            ->assertForbidden()
            ->assertSee('Halaman ini tidak bisa kamu buka')
            ->assertSee('Halaman ini khusus admin.')
            ->assertSee('Kembali ke katalog');
    }

    public function test_other_customers_order_shows_custom_403_with_default_message(): void
    {
        $order = $this->placeOrder($this->makeCustomer('a@example.test'), $this->makeProduct(), 1);

        $this->actingAs($this->makeCustomer('b@example.test'))
            ->get(route('orders.show', $order))
            ->assertForbidden()
            ->assertSee('Kamu tidak punya izin untuk membuka halaman ini.');
    }

    public function test_expired_page_shows_custom_419(): void
    {
        // CSRF dimatikan otomatis saat test, jadi 419 dipicu lewat rute uji.
        Route::get('/uji-419', fn () => abort(419));

        $this->get('/uji-419')
            ->assertStatus(419)
            ->assertSee('Sesi habis')
            ->assertSee('Kembali ke katalog');
    }

    public function test_too_many_requests_shows_custom_429_with_wait_time(): void
    {
        // Pendaftaran dibatasi 10 permintaan per menit; permintaan ke-11 harus ditolak.
        for ($i = 0; $i < 10; $i++) {
            $this->post('/daftar', []);
        }

        $this->post('/daftar', [])
            ->assertStatus(429)
            ->assertSee('Terlalu banyak percobaan')
            ->assertSee('Coba lagi dalam');
    }
}
