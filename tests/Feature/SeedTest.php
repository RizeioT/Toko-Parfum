<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeedTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_creates_demo_data(): void
    {
        $this->seed();

        $this->assertDatabaseCount('categories', 5);
        $this->assertDatabaseCount('products', 15);
        $this->assertTrue(User::where('email', 'admin@parfum.test')->firstOrFail()->isAdmin());
        $this->assertFalse(User::where('email', 'user@parfum.test')->firstOrFail()->isAdmin());
    }

    public function test_seeded_product_slugs_and_image_names_are_consistent(): void
    {
        $this->seed();

        // Nama file gambar yang dicantumkan di PANDUAN.md harus sama dengan yang dibuat seeder.
        $this->assertDatabaseHas('products', ['image' => 'dior-sauvage-edt-100ml.jpg']);
        $this->assertDatabaseHas('products', ['image' => 'hermes-terre-dhermes-edt-100ml.jpg']);
        $this->assertEquals(Product::count(), Product::whereNotNull('image')->count());
    }

    public function test_seeded_catalog_and_pages_render(): void
    {
        $this->seed();
        $product = Product::firstOrFail();

        $this->get('/')->assertOk()->assertSee('Parfum asli');
        $this->get(route('shop.show', $product))->assertOk();
        $this->get(route('login'))->assertOk();
        $this->get(route('register'))->assertOk();
    }
}
