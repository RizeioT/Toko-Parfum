<?php

namespace App\Support;

use App\Models\Product;
use Illuminate\Support\Collection;

// Keranjang disimpan di session sebagai [product_id => jumlah].
class Cart
{
    public static function raw(): array
    {
        return session('cart', []);
    }

    public static function count(): int
    {
        return array_sum(self::raw());
    }

    public static function items(): Collection
    {
        $raw = self::raw();
        if (! $raw) {
            return collect();
        }

        $products = Product::with('category')->whereIn('id', array_keys($raw))->get()->keyBy('id');

        return collect($raw)->map(function ($qty, $id) use ($products) {
            $product = $products->get($id);
            if (! $product) {
                return null;
            }
            $qty = min((int) $qty, $product->stock);

            return (object) [
                'product' => $product,
                'qty' => $qty,
                'subtotal' => $product->price * $qty,
            ];
        })->filter(fn ($item) => $item && $item->qty > 0);
    }

    public static function total(Collection $items): int
    {
        return (int) $items->sum('subtotal');
    }
}
