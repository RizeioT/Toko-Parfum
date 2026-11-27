<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuildsShop;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase, BuildsShop;

    private function productData(array $override = []): array
    {
        $category = $this->makeCategory('Woody');

        return array_merge([
            'category_id' => $category->id,
            'brand' => 'Merek Uji',
            'name' => 'Uji Satu',
            'description' => 'Deskripsi uji.',
            'gender' => 'unisex',
            'size_ml' => 50,
            'notes' => 'Top: a | Heart: b | Base: c',
            'price' => 900000,
            'stock' => 4,
        ], $override);
    }

    // Akses

    public function test_guest_is_redirected_from_admin(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));
        $this->get('/admin/produk')->assertRedirect(route('login'));
    }

    public function test_customer_gets_403_on_every_admin_area(): void
    {
        $customer = $this->makeCustomer();
        $product = $this->makeProduct();

        $this->actingAs($customer)->get('/admin')->assertForbidden();
        $this->actingAs($customer)->get('/admin/produk')->assertForbidden();
        $this->actingAs($customer)->get('/admin/kategori')->assertForbidden();
        $this->actingAs($customer)->get('/admin/pesanan')->assertForbidden();
        $this->actingAs($customer)->post(route('admin.produk.store'), $this->productData())->assertForbidden();
        $this->actingAs($customer)->delete(route('admin.produk.destroy', $product))->assertForbidden();

        $this->assertDatabaseCount('products', 1);
    }

    public function test_admin_pages_render(): void
    {
        $admin = $this->makeAdmin();
        $product = $this->makeProduct();
        $category = $product->category;
        $order = $this->placeOrder($this->makeCustomer(), $product, 1);

        $this->actingAs($admin);
        $this->get(route('admin.dashboard'))->assertOk();
        $this->get(route('admin.produk.index'))->assertOk()->assertSee($product->brand);
        $this->get(route('admin.produk.create'))->assertOk();
        $this->get(route('admin.produk.edit', $product))->assertOk();
        $this->get(route('admin.kategori.index'))->assertOk();
        $this->get(route('admin.kategori.create'))->assertOk();
        $this->get(route('admin.kategori.edit', $category))->assertOk();
        $this->get(route('admin.orders.index'))->assertOk()->assertSee($order->code);
        $this->get(route('admin.orders.show', $order))->assertOk();
    }

    // Produk

    public function test_admin_can_create_product(): void
    {
        $this->actingAs($this->makeAdmin())
            ->post(route('admin.produk.store'), $this->productData())
            ->assertRedirect(route('admin.produk.index'));

        $this->assertDatabaseHas('products', [
            'brand' => 'Merek Uji',
            'name' => 'Uji Satu',
            'slug' => 'merek-uji-uji-satu-50ml',
            'price' => 900000,
            'stock' => 4,
        ]);
    }

    public function test_duplicate_product_gets_unique_slug(): void
    {
        $this->actingAs($this->makeAdmin());
        $data = $this->productData();

        $this->post(route('admin.produk.store'), $data);
        $this->post(route('admin.produk.store'), $data);

        $this->assertDatabaseHas('products', ['slug' => 'merek-uji-uji-satu-50ml']);
        $this->assertDatabaseHas('products', ['slug' => 'merek-uji-uji-satu-50ml-2']);
    }

    public function test_product_validation_rejects_bad_input(): void
    {
        $this->actingAs($this->makeAdmin())
            ->post(route('admin.produk.store'), $this->productData([
                'price' => -5,
                'stock' => 'banyak',
                'gender' => 'robot',
                'category_id' => 9999,
                'brand' => '',
            ]))
            ->assertSessionHasErrors(['price', 'stock', 'gender', 'category_id', 'brand']);

        $this->assertDatabaseCount('products', 0);
    }

    public function test_admin_can_update_product(): void
    {
        $product = $this->makeProduct(['price' => 1000000, 'stock' => 5]);

        $this->actingAs($this->makeAdmin())
            ->put(route('admin.produk.update', $product), $this->productData(['price' => 1200000, 'stock' => 9]))
            ->assertRedirect(route('admin.produk.index'));

        $product->refresh();
        $this->assertEquals(1200000, $product->price);
        $this->assertEquals(9, $product->stock);
        $this->assertEquals('merek-uji-uji-satu-50ml', $product->slug);
    }

    public function test_updating_product_keeps_its_own_slug_without_suffix(): void
    {
        $this->actingAs($this->makeAdmin());
        $this->post(route('admin.produk.store'), $this->productData());
        $product = Product::where('slug', 'merek-uji-uji-satu-50ml')->firstOrFail();

        $this->put(route('admin.produk.update', $product), $this->productData(['stock' => 7]));

        $this->assertEquals('merek-uji-uji-satu-50ml', $product->fresh()->slug);
    }

    public function test_admin_can_delete_product_and_orders_keep_their_history(): void
    {
        $product = $this->makeProduct(['brand' => 'Zephyr', 'name' => 'Alpha']);
        $order = $this->placeOrder($this->makeCustomer(), $product, 1);

        $this->actingAs($this->makeAdmin())
            ->delete(route('admin.produk.destroy', $product))
            ->assertRedirect(route('admin.produk.index'));

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => null,
            'product_name' => 'Zephyr Alpha 100 ml',
        ]);
    }

    // Kategori

    public function test_admin_can_create_category(): void
    {
        $this->actingAs($this->makeAdmin())
            ->post(route('admin.kategori.store'), ['name' => 'Aquatic', 'color' => '#3366CC', 'description' => 'Segar laut'])
            ->assertRedirect(route('admin.kategori.index'));

        $this->assertDatabaseHas('categories', ['name' => 'Aquatic', 'slug' => 'aquatic', 'color' => '#3366CC']);
    }

    public function test_category_validation(): void
    {
        $this->makeCategory('Fresh');

        $this->actingAs($this->makeAdmin())
            ->post(route('admin.kategori.store'), ['name' => 'Fresh', 'color' => 'merah'])
            ->assertSessionHasErrors(['name', 'color']);
    }

    public function test_category_in_use_cannot_be_deleted(): void
    {
        $product = $this->makeProduct();

        $this->actingAs($this->makeAdmin())
            ->delete(route('admin.kategori.destroy', $product->category))
            ->assertSessionHasErrors('category');

        $this->assertDatabaseHas('categories', ['id' => $product->category_id]);
    }

    public function test_empty_category_can_be_deleted(): void
    {
        $category = $this->makeCategory('Kosong');

        $this->actingAs($this->makeAdmin())
            ->delete(route('admin.kategori.destroy', $category))
            ->assertRedirect(route('admin.kategori.index'));

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    // Pesanan

    public function test_admin_can_move_order_through_statuses(): void
    {
        $order = $this->placeOrder($this->makeCustomer(), $this->makeProduct(), 1);
        $this->actingAs($this->makeAdmin());

        foreach (['diproses', 'dikirim', 'selesai'] as $status) {
            $this->patch(route('admin.orders.update', $order), ['status' => $status])->assertSessionHasNoErrors();
            $this->assertEquals($status, $order->fresh()->status);
        }
    }

    public function test_admin_cancelling_order_returns_stock(): void
    {
        $product = $this->makeProduct(['stock' => 5]);
        $order = $this->placeOrder($this->makeCustomer(), $product, 3);
        $this->assertEquals(2, $product->fresh()->stock);

        $this->actingAs($this->makeAdmin())
            ->patch(route('admin.orders.update', $order), ['status' => 'dibatalkan']);

        $this->assertEquals('dibatalkan', $order->fresh()->status);
        $this->assertEquals(5, $product->fresh()->stock);
    }

    public function test_cancelled_order_cannot_be_reopened(): void
    {
        $product = $this->makeProduct(['stock' => 5]);
        $order = $this->placeOrder($this->makeCustomer(), $product, 3);
        $this->actingAs($this->makeAdmin());

        $this->patch(route('admin.orders.update', $order), ['status' => 'dibatalkan']);
        $this->patch(route('admin.orders.update', $order), ['status' => 'diproses'])->assertSessionHasErrors('status');

        $this->assertEquals('dibatalkan', $order->fresh()->status);
        $this->assertEquals(5, $product->fresh()->stock);
    }

    public function test_invalid_order_status_is_rejected(): void
    {
        $order = $this->placeOrder($this->makeCustomer(), $this->makeProduct(), 1);

        $this->actingAs($this->makeAdmin())
            ->patch(route('admin.orders.update', $order), ['status' => 'ngawur'])
            ->assertSessionHasErrors('status');

        $this->assertEquals('menunggu_pembayaran', $order->fresh()->status);
    }

    public function test_admin_can_filter_orders_by_status(): void
    {
        $customer = $this->makeCustomer();
        $first = $this->placeOrder($customer, $this->makeProduct(), 1);
        $second = $this->placeOrder($customer, $this->makeProduct(), 1);
        $second->update(['status' => 'selesai']);

        $this->actingAs($this->makeAdmin())
            ->get(route('admin.orders.index', ['status' => 'selesai']))
            ->assertSee($second->code)
            ->assertDontSee($first->code);
    }

    public function test_dashboard_revenue_ignores_cancelled_orders(): void
    {
        $customer = $this->makeCustomer();
        $this->placeOrder($customer, $this->makeProduct(['price' => 1000000]), 1);
        $cancelled = $this->placeOrder($customer, $this->makeProduct(['price' => 7000000]), 1);
        $cancelled->cancel();

        $this->actingAs($this->makeAdmin())
            ->get(route('admin.dashboard'))
            ->assertSee('Rp 1.000.000')
            ->assertDontSee('Rp 8.000.000');
    }
}
