<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\BuildsShop;
use Tests\TestCase;

class ImageCommandsTest extends TestCase
{
    use RefreshDatabase, BuildsShop;

    private string $dir;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->dir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'parfum-export-' . uniqid();
        config(['shop.seed_images_dir' => $this->dir]);
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->dir);

        parent::tearDown();
    }

    public function test_prune_only_lists_files_without_the_delete_option(): void
    {
        Storage::disk('public')->put('products/dipakai.jpg', 'a');
        Storage::disk('public')->put('products/yatim.jpg', 'b');
        $this->makeProduct(['image' => 'dipakai.jpg']);

        $this->artisan('products:prune-images')->assertExitCode(0);

        Storage::disk('public')->assertExists('products/dipakai.jpg');
        Storage::disk('public')->assertExists('products/yatim.jpg');
    }

    public function test_prune_with_delete_removes_only_unused_files(): void
    {
        Storage::disk('public')->put('products/dipakai.jpg', 'a');
        Storage::disk('public')->put('products/yatim.jpg', 'b');
        $this->makeProduct(['image' => 'dipakai.jpg']);

        $this->artisan('products:prune-images', ['--delete' => true])->assertExitCode(0);

        Storage::disk('public')->assertExists('products/dipakai.jpg');
        Storage::disk('public')->assertMissing('products/yatim.jpg');
    }

    public function test_prune_with_nothing_to_remove_succeeds(): void
    {
        Storage::disk('public')->put('products/dipakai.jpg', 'a');
        $this->makeProduct(['image' => 'dipakai.jpg']);

        $this->artisan('products:prune-images', ['--delete' => true])->assertExitCode(0);

        Storage::disk('public')->assertExists('products/dipakai.jpg');
    }

    public function test_export_copies_images_named_after_the_product_slug(): void
    {
        Storage::disk('public')->put('products/acak123.webp', 'isi-gambar');
        $this->makeProduct(['slug' => 'merek-uji-100ml', 'image' => 'acak123.webp']);

        $this->artisan('products:export-images')->assertExitCode(0);

        $this->assertFileExists($this->dir . '/merek-uji-100ml.webp');
        $this->assertSame('isi-gambar', file_get_contents($this->dir . '/merek-uji-100ml.webp'));
    }

    public function test_export_replaces_an_older_copy_that_has_another_extension(): void
    {
        File::ensureDirectoryExists($this->dir);
        File::put($this->dir . '/merek-uji-100ml.jpg', 'lama');
        Storage::disk('public')->put('products/baru.webp', 'baru');
        $this->makeProduct(['slug' => 'merek-uji-100ml', 'image' => 'baru.webp']);

        $this->artisan('products:export-images')->assertExitCode(0);

        $this->assertFileExists($this->dir . '/merek-uji-100ml.webp');
        $this->assertFileDoesNotExist($this->dir . '/merek-uji-100ml.jpg');
    }

    public function test_export_skips_products_whose_file_is_missing(): void
    {
        $this->makeProduct(['slug' => 'tanpa-file-100ml', 'image' => 'hilang.jpg']);

        $this->artisan('products:export-images')->assertExitCode(0);

        $this->assertFileDoesNotExist($this->dir . '/tanpa-file-100ml.jpg');
    }
}
