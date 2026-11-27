@extends('layouts.app')
@section('title', 'Kelola produk')

@section('content')
@include('partials.admin-nav')
<div class="toolbar">
    <h1>Produk</h1>
    <div class="actions">
        <form method="GET" class="actions">
            <input name="q" value="{{ request('q') }}" placeholder="Cari produk" style="width:200px" aria-label="Cari produk">
            <button class="icon-btn" type="submit" title="Cari" aria-label="Cari produk">@include('partials.icon', ['name' => 'search'])</button>
        </form>
        <a class="btn" href="{{ route('admin.produk.create') }}">@include('partials.icon', ['name' => 'plus']) <span>Tambah produk</span></a>
    </div>
</div>

@if ($products->isEmpty())
    <div class="empty">Belum ada produk.</div>
@else
    <div class="table-wrap">
        <table>
            <thead><tr><th></th><th>Produk</th><th>Aroma</th><th class="num">Harga</th><th class="num">Stok</th><th><span class="sr-only">Aksi</span></th></tr></thead>
            <tbody>
                @foreach ($products as $product)
                    <tr>
                        <td>@include('partials.product-image', ['product' => $product, 'class' => 'thumb'])</td>
                        <td><strong>{{ $product->brand }}</strong> {{ $product->name }}<div class="meta">{{ $product->size_ml }} ml &middot; {{ $product->gender_label }}</div></td>
                        <td>{{ $product->category->name }}</td>
                        <td class="num">{{ $product->price_label }}</td>
                        <td class="num">{{ $product->stock }}</td>
                        <td>
                            <div class="actions">
                                <a class="icon-btn" href="{{ route('admin.produk.edit', $product) }}" title="Ubah" aria-label="Ubah {{ $product->full_name }}">@include('partials.icon', ['name' => 'pencil'])</a>
                                <form method="POST" action="{{ route('admin.produk.destroy', $product) }}" onsubmit="return confirm('Hapus produk ini?')">
                                    @csrf @method('DELETE')
                                    <button class="icon-btn danger" type="submit" title="Hapus" aria-label="Hapus {{ $product->full_name }}">@include('partials.icon', ['name' => 'trash'])</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $products->links('pagination.custom') }}
@endif
@endsection
