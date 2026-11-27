<?php

namespace Tests\Concerns;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Str;

trait BuildsShop
{
    protected function makeAdmin(): User
    {
        return User::create([
            'name' => 'Admin Uji',
            'email' => 'admin-uji@example.test',
            'password' => 'rahasia123',
            'role' => 'admin',
        ]);
    }

    protected function makeCustomer(string $email = 'pelanggan@example.test'): User
    {
        return User::create([
            'name' => 'Pelanggan Uji',
            'email' => $email,
            'password' => 'rahasia123',
            'role' => 'customer',
        ]);
    }

    protected function makeCategory(string $name = 'Fresh'): Category
    {
        return Category::firstOrCreate(
            ['slug' => Str::slug($name)],
            ['name' => $name, 'color' => '#2F9AA3']
        );
    }

    protected function makeProduct(array $overrides = []): Product
    {
        $category = $overrides['category'] ?? $this->makeCategory();
        unset($overrides['category']);
        $rand = Str::lower(Str::random(6));

        return Product::create(array_merge([
            'category_id' => $category->id,
            'brand' => 'Merek',
            'name' => 'Parfum ' . $rand,
            'slug' => 'merek-parfum-' . $rand . '-100ml',
            'gender' => 'unisex',
            'size_ml' => 100,
            'notes' => 'Top: bergamot | Heart: lavender | Base: musk',
            'price' => 1000000,
            'stock' => 5,
            'image' => null,
        ], $overrides));
    }

    // Membuat pesanan lewat alur checkout asli, supaya yang diuji sama dengan yang dipakai pelanggan.
    protected function placeOrder(User $user, Product $product, int $qty = 1): Order
    {
        $this->actingAs($user)
            ->withSession(['cart' => [$product->id => $qty]])
            ->post(route('checkout.store'), [
                'recipient_name' => 'Penerima Uji',
                'phone' => '08123456789',
                'address' => 'Jl. Uji No. 1, Jakarta',
            ]);

        return Order::latest('id')->firstOrFail();
    }
}
