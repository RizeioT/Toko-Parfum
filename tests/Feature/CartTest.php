<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuildsShop;
use Tests\TestCase;

class CartTest extends TestCase
{
    use RefreshDatabase, BuildsShop;

    public function test_add_product_to_cart(): void
    {
        $product = $this->makeProduct(['stock' => 5]);

        $this->post(route('cart.add', $product), ['qty' => 2])->assertRedirect();

        $this->assertEquals([$product->id => 2], session('cart'));
    }

    public function test_adding_same_product_twice_accumulates_quantity(): void
    {
        $product = $this->makeProduct(['stock' => 5]);

        $this->post(route('cart.add', $product), ['qty' => 1]);
        $this->post(route('cart.add', $product), ['qty' => 2]);

        $this->assertEquals([$product->id => 3], session('cart'));
    }

    public function test_cannot_add_more_than_stock(): void
    {
        $product = $this->makeProduct(['stock' => 3]);

        $this->post(route('cart.add', $product), ['qty' => 4])->assertSessionHasErrors('qty');

        $this->assertNull(session('cart'));
    }

    public function test_cannot_exceed_stock_by_adding_in_two_steps(): void
    {
        $product = $this->makeProduct(['stock' => 3]);

        $this->post(route('cart.add', $product), ['qty' => 2]);
        $this->post(route('cart.add', $product), ['qty' => 2])->assertSessionHasErrors('qty');

        $this->assertEquals([$product->id => 2], session('cart'));
    }

    public function test_update_quantity(): void
    {
        $product = $this->makeProduct(['stock' => 5]);

        $this->withSession(['cart' => [$product->id => 1]])
            ->patch(route('cart.update', $product), ['qty' => 4]);

        $this->assertEquals([$product->id => 4], session('cart'));
    }

    public function test_update_to_zero_removes_item(): void
    {
        $product = $this->makeProduct(['stock' => 5]);

        $this->withSession(['cart' => [$product->id => 2]])
            ->patch(route('cart.update', $product), ['qty' => 0]);

        $this->assertEquals([], session('cart'));
    }

    public function test_update_above_stock_is_rejected(): void
    {
        $product = $this->makeProduct(['stock' => 3]);

        $this->withSession(['cart' => [$product->id => 2]])
            ->patch(route('cart.update', $product), ['qty' => 9])
            ->assertSessionHasErrors('qty');

        $this->assertEquals([$product->id => 2], session('cart'));
    }

    public function test_remove_item(): void
    {
        $a = $this->makeProduct();
        $b = $this->makeProduct();

        $this->withSession(['cart' => [$a->id => 1, $b->id => 1]])
            ->delete(route('cart.remove', $a));

        $this->assertEquals([$b->id => 1], session('cart'));
    }

    public function test_cart_page_shows_items_and_total(): void
    {
        $product = $this->makeProduct(['brand' => 'Zephyr', 'price' => 1000000, 'stock' => 5]);

        $this->withSession(['cart' => [$product->id => 2]])
            ->get(route('cart.index'))
            ->assertOk()
            ->assertSee('Zephyr')
            ->assertSee('Rp 2.000.000');
    }

    public function test_empty_cart_page_shows_message(): void
    {
        $this->get(route('cart.index'))->assertOk()->assertSee('Keranjang masih kosong');
    }

    public function test_cart_quantity_is_capped_to_current_stock(): void
    {
        // Stok turun setelah barang masuk keranjang: tampilan tidak boleh menjanjikan lebih dari stok.
        $product = $this->makeProduct(['brand' => 'Zephyr', 'price' => 1000000, 'stock' => 1]);

        $this->withSession(['cart' => [$product->id => 3]])
            ->get(route('cart.index'))
            ->assertSee('Rp 1.000.000')
            ->assertDontSee('Rp 3.000.000');
    }
}
