<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SeedTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Test tidak boleh menyentuh storage asli, dan tidak boleh ikut membaca gambar asli di
        // database/seeders/images (kalau ada), supaya hasilnya sama di komputer siapa pun.
        Storage::fake('public');
        config(['shop.seed_images_dir' => sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'parfum-kosong-' . uniqid()]);
    }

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

    public function test_seeder_copies_images_from_the_images_folder(): void
    {
        $dir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'parfum-seed-' . uniqid();
        File::ensureDirectoryExists($dir);
        File::put($dir . '/dior-sauvage-edt-100ml.webp', 'bukan-gambar-asli');
        config(['shop.seed_images_dir' => $dir]);

        try {
            $this->seed();

            $this->assertDatabaseHas('products', [
                'slug' => 'dior-sauvage-edt-100ml',
                'image' => 'dior-sauvage-edt-100ml.webp',
            ]);
            Storage::disk('public')->assertExists('products/dior-sauvage-edt-100ml.webp');

            // Produk yang tidak punya file di folder itu tetap memakai nama bawaan.
            $this->assertDatabaseHas('products', ['image' => 'versace-eros-edt-100ml.jpg']);
        } finally {
            File::deleteDirectory($dir);
        }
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
