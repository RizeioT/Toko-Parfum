@extends('layouts.app')
@section('title', 'Kelola kategori')

@section('content')
@include('partials.admin-nav')
<div class="toolbar">
    <h1>Keluarga aroma</h1>
    <a class="btn" href="{{ route('admin.kategori.create') }}">@include('partials.icon', ['name' => 'plus']) <span>Tambah kategori</span></a>
</div>

@if ($categories->isEmpty())
    <div class="empty">Belum ada kategori.</div>
@else
    <div class="table-wrap">
        <table>
            <thead><tr><th>Nama</th><th>Deskripsi</th><th class="num">Produk</th><th><span class="sr-only">Aksi</span></th></tr></thead>
            <tbody>
                @foreach ($categories as $category)
                    <tr>
                        <td><span class="dot" style="display:inline-block;width:12px;height:12px;border-radius:50%;background:{{ $category->color }};margin-right:.4rem"></span><strong>{{ $category->name }}</strong></td>
                        <td>{{ $category->description }}</td>
                        <td class="num">{{ $category->products_count }}</td>
                        <td>
                            <div class="actions">
                                <a class="icon-btn" href="{{ route('admin.kategori.edit', $category) }}" title="Ubah" aria-label="Ubah {{ $category->name }}">@include('partials.icon', ['name' => 'pencil'])</a>
                                <form method="POST" action="{{ route('admin.kategori.destroy', $category) }}" onsubmit="return confirm('Hapus kategori ini?')">
                                    @csrf @method('DELETE')
                                    <button class="icon-btn danger" type="submit" title="Hapus" aria-label="Hapus {{ $category->name }}">@include('partials.icon', ['name' => 'trash'])</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection
