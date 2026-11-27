<?php

namespace Tests\Feature;

use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuildsShop;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase, BuildsShop;

    private function shippingData(array $override = []): array
    {
        return array_merge([
            'recipient_name' => 'Penerima Uji',
            'phone' => '08123456789',
            'address' => 'Jl. Uji No. 1, Jakarta',
        ], $override);
    }

    public function test_guest_cannot_checkout(): void
    {
        $this->get(route('checkout.create'))->assertRedirect(route('login'));
        $this->post(route('checkout.store'), $this->shippingData())->assertRedirect(route('login'));
        $this->assertDatabaseCount('orders', 0);
    }

    public function test_checkout_with_empty_cart_redirects_to_cart(): void
    {
        $this->actingAs($this->makeCustomer())
            ->get(route('checkout.create'))
            ->assertRedirect(route('cart.index'));
    }

    public function test_checkout_page_renders_with_items(): void
    {
        $product = $this->makeProduct(['brand' => 'Zephyr']);

        $this->actingAs($this->makeCustomer())
            ->withSession(['cart' => [$product->id => 1]])
            ->get(route('checkout.create'))
            ->assertOk()
            ->assertSee('Zephyr');
    }

    public function test_checkout_creates_order_and_reduces_stock(): void
    {
        $customer = $this->makeCustomer();
        $product = $this->makeProduct(['brand' => 'Zephyr', 'name' => 'Alpha', 'price' => 1500000, 'stock' => 5]);

        $response = $this->actingAs($customer)
            ->withSession(['cart' => [$product->id => 2]])
            ->post(route('checkout.store'), $this->shippingData(['notes' => 'Bungkus kado']));

        $order = Order::firstOrFail();
        $response->assertRedirect(route('orders.show', $order));

        $this->assertEquals($customer->id, $order->user_id);
        $this->assertEquals(3000000, $order->total);
        $this->assertEquals('menunggu_pembayaran', $order->status);
        $this->assertStringStartsWith('PRF-', $order->code);

        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name' => 'Zephyr Alpha 100 ml',
            'price' => 1500000,
            'quantity' => 2,
            'subtotal' => 3000000,
        ]);

        $this->assertEquals(3, $product->fresh()->stock);
        $this->assertNull(session('cart'));
    }

    public function test_checkout_with_several_products_sums_total(): void
    {
        $a = $this->makeProduct(['price' => 1000000, 'stock' => 5]);
        $b = $this->makeProduct(['price' => 250000, 'stock' => 5]);

        $this->actingAs($this->makeCustomer())
            ->withSession(['cart' => [$a->id => 1, $b->id => 3]])
            ->post(route('checkout.store'), $this->shippingData());

        $this->assertEquals(1750000, Order::firstOrFail()->total);
        $this->assertDatabaseCount('order_items', 2);
        $this->assertEquals(4, $a->fresh()->stock);
        $this->assertEquals(2, $b->fresh()->stock);
    }

    public function test_checkout_rejects_when_stock_is_not_enough(): void
    {
        $product = $this->makeProduct(['stock' => 2]);

        $this->actingAs($this->makeCustomer())
            ->withSession(['cart' => [$product->id => 3]])
            ->post(route('checkout.store'), $this->shippingData())
            ->assertRedirect(route('cart.index'))
            ->assertSessionHasErrors('cart');

        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('order_items', 0);
        $this->assertEquals(2, $product->fresh()->stock);
    }

    public function test_failed_checkout_rolls_back_every_product(): void
    {
        // Produk pertama cukup, produk kedua tidak: stok produk pertama tidak boleh berkurang.
        $ok = $this->makeProduct(['stock' => 5]);
        $short = $this->makeProduct(['stock' => 1]);

        $this->actingAs($this->makeCustomer())
            ->withSession(['cart' => [$ok->id => 2, $short->id => 4]])
            ->post(route('checkout.store'), $this->shippingData())
            ->assertSessionHasErrors('cart');

        $this->assertDatabaseCount('orders', 0);
        $this->assertEquals(5, $ok->fresh()->stock);
        $this->assertEquals(1, $short->fresh()->stock);
    }

    public function test_checkout_validates_shipping_data(): void
    {
        $product = $this->makeProduct();

        $this->actingAs($this->makeCustomer())
            ->withSession(['cart' => [$product->id => 1]])
            ->post(route('checkout.store'), $this->shippingData(['address' => '', 'phone' => '']))
            ->assertSessionHasErrors(['address', 'phone']);

        $this->assertDatabaseCount('orders', 0);
        $this->assertEquals(5, $product->fresh()->stock);
    }

    public function test_order_keeps_price_snapshot_when_price_changes_later(): void
    {
        $product = $this->makeProduct(['price' => 1000000]);
        $order = $this->placeOrder($this->makeCustomer(), $product, 1);

        $product->update(['price' => 9999999]);

        $this->assertEquals(1000000, $order->fresh()->total);
        $this->assertDatabaseHas('order_items', ['order_id' => $order->id, 'price' => 1000000]);
    }

    public function test_customer_can_list_and_view_own_orders(): void
    {
        $customer = $this->makeCustomer();
        $order = $this->placeOrder($customer, $this->makeProduct(['brand' => 'Zephyr']), 1);

        $this->actingAs($customer)->get(route('orders.index'))->assertOk()->assertSee($order->code);
        $this->actingAs($customer)->get(route('orders.show', $order))->assertOk()->assertSee('Zephyr');
    }

    public function test_customer_cannot_view_someone_elses_order(): void
    {
        $order = $this->placeOrder($this->makeCustomer('a@example.test'), $this->makeProduct(), 1);
        $other = $this->makeCustomer('b@example.test');

        $this->actingAs($other)->get(route('orders.show', $order))->assertForbidden();
        $this->actingAs($other)->patch(route('orders.cancel', $order))->assertForbidden();
        $this->assertEquals('menunggu_pembayaran', $order->fresh()->status);
    }

    public function test_customer_can_cancel_unpaid_order_and_stock_returns(): void
    {
        $customer = $this->makeCustomer();
        $product = $this->makeProduct(['stock' => 5]);
        $order = $this->placeOrder($customer, $product, 2);
        $this->assertEquals(3, $product->fresh()->stock);

        $this->actingAs($customer)->patch(route('orders.cancel', $order))->assertSessionHasNoErrors();

        $this->assertEquals('dibatalkan', $order->fresh()->status);
        $this->assertEquals(5, $product->fresh()->stock);
    }

    public function test_customer_cannot_cancel_order_that_is_already_processed(): void
    {
        $customer = $this->makeCustomer();
        $product = $this->makeProduct(['stock' => 5]);
        $order = $this->placeOrder($customer, $product, 2);
        $order->update(['status' => 'diproses']);

        $this->actingAs($customer)->patch(route('orders.cancel', $order))->assertSessionHasErrors('status');

        $this->assertEquals('diproses', $order->fresh()->status);
        $this->assertEquals(3, $product->fresh()->stock);
    }

    public function test_cancel_twice_returns_stock_only_once(): void
    {
        $product = $this->makeProduct(['stock' => 5]);
        $order = $this->placeOrder($this->makeCustomer(), $product, 2);

        $order->cancel();
        $order->fresh()->cancel();

        $this->assertEquals(5, $product->fresh()->stock);
    }
}
