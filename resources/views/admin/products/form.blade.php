@extends('layouts.app')
@section('title', $product->exists ? 'Ubah produk' : 'Tambah produk')

@section('content')
@include('partials.admin-nav')
<h1>{{ $product->exists ? 'Ubah produk' : 'Tambah produk' }}</h1>

<form method="POST" enctype="multipart/form-data" class="card"
      action="{{ $product->exists ? route('admin.produk.update', $product) : route('admin.produk.store') }}">
    @csrf
    @if ($product->exists) @method('PUT') @endif

    <div class="grid-2">
        <div class="field">
            <label for="brand">Merek</label>
            <input id="brand" name="brand" value="{{ old('brand', $product->brand) }}" required>
        </div>
        <div class="field">
            <label for="name">Nama parfum</label>
            <input id="name" name="name" value="{{ old('name', $product->name) }}" required>
        </div>
        <div class="field">
            <label for="category_id">Keluarga aroma</label>
            <select id="category_id" name="category_id" required>
                <option value="">Pilih</option>
                @foreach ($categories as $c)
                    <option value="{{ $c->id }}" @selected((string) old('category_id', $product->category_id) === (string) $c->id)>{{ $c->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="gender">Untuk</label>
            <select id="gender" name="gender" required>
                @foreach (\App\Models\Product::GENDERS as $key => $label)
                    <option value="{{ $key }}" @selected(old('gender', $product->gender) === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="size_ml">Ukuran (ml)</label>
            <input id="size_ml" type="number" min="1" name="size_ml" value="{{ old('size_ml', $product->size_ml) }}" required>
            <div class="hint">Satu ukuran = satu produk. Untuk ukuran lain, tambahkan produk baru.</div>
        </div>
        <div class="field">
            <label for="price">Harga (Rp)</label>
            <input id="price" type="number" min="0" name="price" value="{{ old('price', $product->price) }}" required>
        </div>
        <div class="field">
            <label for="stock">Stok</label>
            <input id="stock" type="number" min="0" name="stock" value="{{ old('stock', $product->stock) }}" required>
        </div>
        <div class="field">
            <label for="image">Gambar (jpg, png, webp, maks 2 MB)</label>
            <input id="image" type="file" name="image" accept="image/*">
            @if ($product->exists && $product->image_url)
                <div class="hint">Gambar saat ini ada. Pilih file baru untuk menggantinya.</div>
            @endif
        </div>
    </div>

    <div class="field">
        <label for="notes">Notes</label>
        <input id="notes" name="notes" value="{{ old('notes', $product->notes) }}" placeholder="Top: bergamot | Heart: lavender | Base: musk">
        <div class="hint">Pisahkan tiap tingkat dengan tanda | dan awali dengan "Top:", "Heart:", "Base:".</div>
    </div>
    <div class="field">
        <label for="description">Deskripsi</label>
        <textarea id="description" name="description">{{ old('description', $product->description) }}</textarea>
    </div>

    <div class="actions">
        <button class="btn" type="submit">Simpan produk</button>
        <a class="btn ghost" href="{{ route('admin.produk.index') }}">Batal</a>
    </div>
</form>
@endsection
