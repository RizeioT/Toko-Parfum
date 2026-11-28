<?php

namespace App\Console\Commands;

use App\Models\Product;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class ExportProductImages extends Command
{
    protected $signature = 'products:export-images';

    protected $description = 'Salin gambar produk saat ini ke database/seeders/images (diberi nama slug produk) supaya ikut tersimpan di repositori dan dipulihkan oleh seeder';

    public function handle(): int
    {
        $disk = Storage::disk('public');
        $dir = config('shop.seed_images_dir') ?: database_path('seeders/images');
        File::ensureDirectoryExists($dir);

        $copied = 0;
        $skipped = [];

        foreach (Product::orderBy('id')->get() as $product) {
            if (! $product->image || ! $disk->exists('products/' . $product->image)) {
                $skipped[] = [$product->full_name];
                continue;
            }

            $ext = strtolower(pathinfo($product->image, PATHINFO_EXTENSION));

            // Buang salinan lama dengan nama sama tetapi ekstensi lain, supaya tidak ada dua gambar untuk satu produk.
            foreach (File::files($dir) as $existing) {
                if ($existing->getFilenameWithoutExtension() === $product->slug) {
                    File::delete($existing->getPathname());
                }
            }

            File::copy($disk->path('products/' . $product->image), $dir . DIRECTORY_SEPARATOR . $product->slug . '.' . $ext);
            $copied++;
        }

        $this->info("{$copied} gambar disalin ke {$dir}");

        if ($skipped) {
            $this->warn(count($skipped) . ' produk dilewati karena belum punya file gambar:');
            $this->table(['Produk'], $skipped);
        }

        return self::SUCCESS;
    }
}
