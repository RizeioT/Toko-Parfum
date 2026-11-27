@extends('layouts.app')
@section('title', $category->exists ? 'Ubah kategori' : 'Tambah kategori')

@section('content')
@include('partials.admin-nav')
<h1>{{ $category->exists ? 'Ubah kategori' : 'Tambah kategori' }}</h1>

<form method="POST" class="card form-narrow" style="margin-left:0"
      action="{{ $category->exists ? route('admin.kategori.update', $category) : route('admin.kategori.store') }}">
    @csrf
    @if ($category->exists) @method('PUT') @endif

    <div class="field">
        <label for="name">Nama</label>
        <input id="name" name="name" value="{{ old('name', $category->name) }}" required>
    </div>
    <div class="field">
        <label for="color">Warna penanda</label>
        <input id="color" type="color" name="color" value="{{ old('color', $category->color) }}" style="height:44px;padding:.2rem">
    </div>
    <div class="field">
        <label for="description">Deskripsi singkat</label>
        <input id="description" name="description" value="{{ old('description', $category->description) }}">
    </div>
    <div class="actions">
        <button class="btn" type="submit">Simpan kategori</button>
        <a class="btn ghost" href="{{ route('admin.kategori.index') }}">Batal</a>
    </div>
</form>
@endsection
