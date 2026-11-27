<article class="product" id="p{{ $product->id }}">
    <a class="product-link" href="{{ route('shop.show', $product) }}">
        @include('partials.product-image', ['product' => $product])
        <div class="body">
            <span class="brand">{{ $product->brand }}</span>
            <h3>{{ $product->name }}</h3>
            <span class="meta">{{ $product->category->name }} &middot; {{ $product->gender_label }} &middot; {{ $product->size_ml }} ml</span>
        </div>
    </a>
    <div class="product-foot">
        <span class="price">{{ $product->price_label }}</span>
        @if ($product->stock > 0)
            <form method="POST" action="{{ route('cart.add', $product) }}">
                @csrf
                <input type="hidden" name="qty" value="1">
                <button class="icon-btn solid" type="submit" title="Tambah ke keranjang" aria-label="Tambah {{ $product->full_name }} ke keranjang">
                    @include('partials.icon', ['name' => 'cart-plus'])
                </button>
            </form>
        @else
            <span class="sold-out">Stok habis</span>
        @endif
    </div>
</article>
