@extends('layouts.app')
@section('title', 'Keranjang')

@section('content')
<h1>Keranjang</h1>

@if ($items->isEmpty())
    <div class="empty">
        <p>Keranjang masih kosong.</p>
        <a class="btn" href="{{ route('shop.index') }}">Lihat katalog</a>
    </div>
@else
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Produk</th><th class="num">Harga</th><th>Jumlah</th><th class="num">Subtotal</th><th><span class="sr-only">Hapus</span></th></tr>
            </thead>
            <tbody>
                @foreach ($items as $item)
                    <tr>
                        <td>
                            <a href="{{ route('shop.show', $item->product) }}"><strong>{{ $item->product->brand }}</strong> {{ $item->product->name }}</a>
                            <div class="meta">{{ $item->product->size_ml }} ml</div>
                        </td>
                        <td class="num">{{ $item->product->price_label }}</td>
                        <td>
                            <form method="POST" action="{{ route('cart.update', $item->product) }}" class="actions">
                                @csrf @method('PATCH')
                                <input class="cart-qty" type="number" name="qty" value="{{ $item->qty }}" min="0" max="{{ $item->product->stock }}" aria-label="Jumlah {{ $item->product->full_name }}">
                                <button class="icon-btn" type="submit" title="Simpan jumlah" aria-label="Simpan jumlah {{ $item->product->full_name }}">
                                    @include('partials.icon', ['name' => 'check'])
                                </button>
                            </form>
                        </td>
                        <td class="num">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        <td>
                            <form method="POST" action="{{ route('cart.remove', $item->product) }}">
                                @csrf @method('DELETE')
                                <button class="icon-btn danger" type="submit" title="Hapus dari keranjang" aria-label="Hapus {{ $item->product->full_name }} dari keranjang">
                                    @include('partials.icon', ['name' => 'trash'])
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="summary"><span>Total</span><span>Rp {{ number_format($total, 0, ',', '.') }}</span></div>
    <div class="actions">
        <a class="btn ghost" href="{{ route('shop.index') }}">Lanjut belanja</a>
        @auth
            <a class="btn" href="{{ route('checkout.create') }}">Checkout</a>
        @else
            <a class="btn" href="{{ route('login') }}">@include('partials.icon', ['name' => 'log-in']) <span>Masuk untuk checkout</span></a>
        @endauth
    </div>
@endif
@endsection
