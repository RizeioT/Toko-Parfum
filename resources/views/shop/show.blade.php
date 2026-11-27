@extends('layouts.app')
@section('title', $product->full_name)

@section('content')
<p><a class="back" href="{{ route('shop.index') }}">@include('partials.icon', ['name' => 'arrow-left']) Katalog</a></p>

<div class="detail">
    @include('partials.product-image', ['product' => $product])

    <div>
        <span class="brand">{{ $product->brand }}</span>
        <h1>{{ $product->name }}</h1>
        <p>
            <span class="pill">{{ $product->category->name }}</span>
            <span class="pill">{{ $product->gender_label }}</span>
            <span class="pill">{{ $product->size_ml }} ml</span>
        </p>
        <p class="price big">{{ $product->price_label }}</p>

        @if ($product->description)
            <p>{{ $product->description }}</p>
        @endif

        @if (count($product->notes_list))
            <dl class="pyramid">
                @foreach ($product->notes_list as [$tier, $items])
                    <div>
                        <span class="tier-bar" style="--w: {{ round($loop->iteration / $loop->count * 100) }}%; --c: {{ $product->category->color }}" aria-hidden="true"></span>
                        <dt>{{ $tier }}</dt>
                        <dd>{{ $items }}</dd>
                    </div>
                @endforeach
            </dl>
        @endif

        @if ($product->stock > 0)
            <form method="POST" action="{{ route('cart.add', $product) }}" class="buy">
                @csrf
                <div class="qty">
                    <label for="qty">Jumlah</label>
                    <input id="qty" type="number" name="qty" value="1" min="1" max="{{ $product->stock }}">
                </div>
                <button class="btn" type="submit">
                    @include('partials.icon', ['name' => 'cart-plus'])
                    <span>Masukkan ke keranjang</span>
                </button>
            </form>
            <p class="meta">Stok tersedia: {{ $product->stock }}</p>
        @else
            <p class="sold-out">Stok habis</p>
        @endif
    </div>
</div>

@if ($related->isNotEmpty())
    <h2 class="section-title">Aroma {{ $product->category->name }} lainnya</h2>
    <div class="products">
        @foreach ($related as $item)
            @include('partials.product-card', ['product' => $item])
        @endforeach
    </div>
@endif
@endsection
