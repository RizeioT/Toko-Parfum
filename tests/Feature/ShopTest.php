<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuildsShop;
use Tests\TestCase;

class ShopTest extends TestCase
{
    use RefreshDatabase, BuildsShop;

    public function test_catalog_lists_products(): void
    {
        $this->makeProduct(['brand' => 'Zephyr', 'name' => 'Alpha']);
        $this->makeProduct(['brand' => 'Quartz', 'name' => 'Beta']);

        $this->get('/')->assertOk()->assertSee('Zephyr')->assertSee('Quartz');
    }

    public function test_catalog_search_matches_brand(): void
    {
        $this->makeProduct(['brand' => 'Zephyr']);
        $this->makeProduct(['brand' => 'Quartz']);

        $this->get(route('shop.index', ['q' => 'Zephyr']))
            ->assertOk()
            ->assertSee('Zephyr')
            ->assertDontSee('Quartz');
    }

    public function test_catalog_search_matches_notes(): void
    {
        $this->makeProduct(['brand' => 'Zephyr', 'notes' => 'Top: vetiver | Heart: iris | Base: musk']);
        $this->makeProduct(['brand' => 'Quartz', 'notes' => 'Top: lemon | Heart: rose | Base: musk']);

        $this->get(route('shop.index', ['q' => 'vetiver']))
            ->assertSee('Zephyr')
            ->assertDontSee('Quartz');
    }

    public function test_catalog_filters_by_category(): void
    {
        $this->makeProduct(['brand' => 'Zephyr', 'category' => $this->makeCategory('Floral')]);
        $this->makeProduct(['brand' => 'Quartz', 'category' => $this->makeCategory('Woody')]);

        $this->get(route('shop.index', ['category' => 'floral']))
            ->assertSee('Zephyr')
            ->assertDontSee('Quartz');
    }

    public function test_catalog_filters_by_gender(): void
    {
        $this->makeProduct(['brand' => 'Zephyr', 'gender' => 'pria']);
        $this->makeProduct(['brand' => 'Quartz', 'gender' => 'wanita']);

        $this->get(route('shop.index', ['gender' => 'wanita']))
            ->assertSee('Quartz')
            ->assertDontSee('Zephyr');
    }

    public function test_catalog_filters_by_price_range(): void
    {
        $this->makeProduct(['brand' => 'Zephyr', 'price' => 500000]);
        $this->makeProduct(['brand' => 'Quartz', 'price' => 3000000]);

        $this->get(route('shop.index', ['min' => 1000000]))
            ->assertSee('Quartz')
            ->assertDontSee('Zephyr');

        $this->get(route('shop.index', ['max' => 1000000]))
            ->assertSee('Zephyr')
            ->assertDontSee('Quartz');
    }

    public function test_catalog_sorts_by_price(): void
    {
        $this->makeProduct(['brand' => 'Quartz', 'price' => 3000000]);
        $this->makeProduct(['brand' => 'Zephyr', 'price' => 500000]);

        $this->get(route('shop.index', ['sort' => 'murah']))->assertSeeInOrder(['Zephyr', 'Quartz']);
        $this->get(route('shop.index', ['sort' => 'mahal']))->assertSeeInOrder(['Quartz', 'Zephyr']);
    }

    public function test_catalog_paginates_nine_per_page(): void
    {
        for ($i = 1; $i <= 10; $i++) {
            $this->makeProduct(['brand' => sprintf('Merek%02d', $i)]);
        }

        // Urutan default: terbaru dulu, jadi Merek01 jatuh ke halaman 2.
        $this->get('/')->assertSee('Merek10')->assertDontSee('Merek01');
        $this->get('/?page=2')->assertSee('Merek01')->assertDontSee('Merek10');
    }

    public function test_catalog_shows_empty_state(): void
    {
        $this->get(route('shop.index', ['q' => 'tidak-ada-yang-cocok']))
            ->assertOk()
            ->assertSee('Tidak ada parfum yang cocok');
    }

    public function test_product_detail_shows_notes_and_price(): void
    {
        $product = $this->makeProduct(['brand' => 'Zephyr', 'name' => 'Alpha', 'price' => 1850000]);

        $this->get(route('shop.show', $product))
            ->assertOk()
            ->assertSee('Zephyr')
            ->assertSee('Alpha')
            ->assertSee('Rp 1.850.000')
            ->assertSee('Heart')
            ->assertSee('lavender');
    }

    public function test_sold_out_product_is_marked_and_cannot_be_added(): void
    {
        $product = $this->makeProduct(['stock' => 0]);

        $this->get(route('shop.show', $product))->assertSee('Stok habis');

        $this->post(route('cart.add', $product), ['qty' => 1])->assertSessionHasErrors('qty');
        $this->assertNull(session('cart'));
    }

    public function test_unknown_product_returns_404(): void
    {
        $this->get('/produk/tidak-ada')->assertNotFound();
    }
}
