<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Toko',
            'email' => 'admin@parfum.test',
            'password' => 'admin12345',
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Pelanggan Contoh',
            'email' => 'user@parfum.test',
            'password' => 'user12345',
            'role' => 'customer',
        ]);

        $categories = [
            'Floral' => ['#C75B8E', 'Bunga putih, mawar, dan melati.'],
            'Woody' => ['#7B6240', 'Kayu, vetiver, dan nuansa hangat.'],
            'Fresh' => ['#2F9AA3', 'Citrus, aquatic, dan aromatik.'],
            'Oriental' => ['#7A3E7E', 'Amber, rempah, dan resin.'],
            'Gourmand' => ['#C2873A', 'Manis seperti vanila, praline, dan karamel.'],
        ];

        $cat = [];
        foreach ($categories as $name => [$color, $desc]) {
            $cat[$name] = Category::create([
                'name' => $name,
                'slug' => Str::slug($name),
                'color' => $color,
                'description' => $desc,
            ]);
        }

        // Harga dan stok adalah data contoh. Notes ditulis ringkas dari pengetahuan umum,
        // cek ulang dengan sumber resmi sebelum dikumpulkan.
        // [brand, nama, kategori, gender, ml, harga, stok, notes]
        $products = [
            ['Dior', 'Sauvage EDT', 'Fresh', 'pria', 100, 1850000, 12, 'Top: bergamot, lada | Heart: lavender, geranium | Base: ambroxan, cedar'],
            ['Chanel', 'Bleu de Chanel EDP', 'Woody', 'pria', 100, 2350000, 8, 'Top: grapefruit, lemon, mint | Heart: jahe, pala, jasmine | Base: cedar, sandalwood, white musk'],
            ['Yves Saint Laurent', 'Libre EDP', 'Floral', 'wanita', 50, 1750000, 10, 'Top: lavender, mandarin | Heart: orange blossom, jasmine | Base: vanila, tonka, cedar'],
            ['Chanel', 'Coco Mademoiselle EDP', 'Oriental', 'wanita', 50, 2250000, 6, 'Top: jeruk, bergamot | Heart: mawar, jasmine | Base: patchouli, vetiver, vanila'],
            ['Maison Francis Kurkdjian', 'Baccarat Rouge 540 EDP', 'Oriental', 'unisex', 70, 4600000, 4, 'Top: jasmine, saffron | Heart: amberwood, ambergris | Base: fir resin, cedar'],
            ['Creed', 'Aventus', 'Fresh', 'pria', 100, 5200000, 3, 'Top: bergamot, black currant, apel | Heart: birch, jasmine, mawar | Base: musk, oakmoss, ambergris'],
            ['Tom Ford', 'Black Orchid EDP', 'Oriental', 'unisex', 50, 2900000, 5, 'Top: truffle, gardenia, bergamot | Heart: black orchid, rempah | Base: patchouli, vanila, dark chocolate'],
            ['Giorgio Armani', 'Acqua di Gio Homme EDT', 'Fresh', 'pria', 100, 1650000, 14, 'Top: bergamot, neroli, lemon | Heart: jasmine, rosemary, peach | Base: white musk, cedar, patchouli'],
            ['Versace', 'Eros EDT', 'Fresh', 'pria', 100, 1250000, 18, 'Top: mint, apel hijau, lemon | Heart: tonka, ambroxan, geranium | Base: vanila, vetiver, oakmoss'],
            ['Lancome', 'La Vie Est Belle EDP', 'Gourmand', 'wanita', 50, 1650000, 11, 'Top: black currant, pir | Heart: iris, jasmine, orange blossom | Base: praline, vanila, patchouli'],
            ['Paco Rabanne', '1 Million EDT', 'Oriental', 'pria', 100, 1450000, 15, 'Top: grapefruit, mint, mandarin | Heart: kayu manis, mawar | Base: amber, kulit, patchouli'],
            ['Marc Jacobs', 'Daisy EDT', 'Floral', 'wanita', 50, 1300000, 13, 'Top: stroberi, violet leaf, grapefruit | Heart: violet, jasmine, gardenia | Base: musk, vanila, kayu'],
            ['Maison Margiela', 'Replica By the Fireplace EDT', 'Gourmand', 'unisex', 100, 2450000, 7, 'Top: pink pepper, orange blossom, cengkih | Heart: chestnut, guaiac wood | Base: vanila, peru balsam'],
            ['Calvin Klein', 'CK One EDT', 'Fresh', 'unisex', 100, 950000, 20, 'Top: bergamot, kapulaga, nanas | Heart: jasmine, violet, mawar | Base: musk, amber, cedar'],
            ['Hermes', 'Terre d\'Hermes EDT', 'Woody', 'pria', 100, 1950000, 9, 'Top: jeruk, grapefruit | Heart: lada, geranium, flint | Base: vetiver, cedar, benzoin'],
        ];

        foreach ($products as [$brand, $name, $category, $gender, $ml, $price, $stock, $notes]) {
            $slug = Str::slug("{$brand} {$name} {$ml}ml");

            Product::create([
                'category_id' => $cat[$category]->id,
                'brand' => $brand,
                'name' => $name,
                'slug' => $slug,
                'description' => "{$brand} {$name} dalam kemasan {$ml} ml, keluarga aroma {$category}. Cocok untuk pemakaian harian maupun acara khusus.",
                'gender' => $gender,
                'size_ml' => $ml,
                'notes' => $notes,
                'price' => $price,
                'stock' => $stock,
                'image' => $this->importImage($slug),
            ]);
        }
    }

    // Kalau ada file bernama <slug>.<ekstensi> di database/seeders/images, salin ke storage dan pakai.
    // Kalau tidak ada, pakai nama bawaan <slug>.jpg: tampil ilustrasi botol sampai gambarnya ditaruh atau diunggah lewat admin.
    private function importImage(string $slug): string
    {
        $dir = config('shop.seed_images_dir') ?: database_path('seeders/images');

        if (File::isDirectory($dir)) {
            foreach (File::files($dir) as $file) {
                if ($file->getFilenameWithoutExtension() === $slug) {
                    $name = $slug . '.' . strtolower($file->getExtension());
                    Storage::disk('public')->put('products/' . $name, File::get($file->getPathname()));

                    return $name;
                }
            }
        }

        return $slug . '.jpg';
    }
}
