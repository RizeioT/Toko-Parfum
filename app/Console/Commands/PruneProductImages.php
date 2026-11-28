<?php

namespace App\Console\Commands;

use App\Models\Product;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class PruneProductImages extends Command
{
    protected $signature = 'products:prune-images {--delete : Hapus file yang tidak dipakai (tanpa opsi ini hanya ditampilkan)}';

    protected $description = 'Cari gambar produk di storage yang tidak dipakai produk mana pun, dan produk yang file gambarnya tidak ada';

    public function handle(): int
    {
        $disk = Storage::disk('public');

        $used = Product::whereNotNull('image')->pluck('image')->all();

        $files = collect($disk->files('products'))
            ->map(fn ($path) => basename($path))
            ->reject(fn ($name) => $name === '.gitignore')
            ->values();

        $orphans = $files->reject(fn ($name) => in_array($name, $used, true))->values();

        $missing = Product::query()
            ->get()
            ->filter(fn ($p) => ! $p->image || ! $disk->exists('products/' . $p->image))
            ->values();

        if ($missing->isNotEmpty()) {
            $this->warn("{$missing->count()} produk belum punya file gambar (tampil sebagai ilustrasi botol):");
            $this->table(['Produk'], $missing->map(fn ($p) => [$p->full_name])->all());
        }

        if ($orphans->isEmpty()) {
            $this->info('Tidak ada gambar yang tidak terpakai.');

            return self::SUCCESS;
        }

        $this->warn("{$orphans->count()} file tidak dipakai produk mana pun:");
        $this->table(
            ['File', 'Ukuran (KB)'],
            $orphans->map(fn ($name) => [$name, round($disk->size('products/' . $name) / 1024)])->all()
        );

        if (! $this->option('delete')) {
            $this->line('Belum ada yang dihapus. Kalau daftar di atas memang sampah, jalankan lagi dengan --delete.');

            return self::SUCCESS;
        }

        foreach ($orphans as $name) {
            $disk->delete('products/' . $name);
        }

        $this->info("{$orphans->count()} file dihapus.");

        return self::SUCCESS;
    }
}
