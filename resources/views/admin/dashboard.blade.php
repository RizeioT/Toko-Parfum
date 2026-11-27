@extends('layouts.app')
@section('title', 'Admin')

@section('content')
@include('partials.admin-nav')
<h1>Ringkasan toko</h1>

<div class="stats">
    <div class="stat"><b>{{ $stats['products'] }}</b><span>Produk</span></div>
    <div class="stat"><b>{{ $stats['orders'] }}</b><span>Pesanan</span></div>
    <div class="stat"><b>{{ $stats['pending'] }}</b><span>Menunggu pembayaran</span></div>
    <div class="stat"><b>{{ $stats['customers'] }}</b><span>Pelanggan</span></div>
    <div class="stat"><b>Rp {{ number_format($stats['revenue'], 0, ',', '.') }}</b><span>Nilai pesanan (tanpa yang dibatalkan)</span></div>
</div>

<div class="grid-2" style="align-items:start">
    <div>
        <div class="toolbar"><h2>Pesanan terbaru</h2><a class="btn ghost small" href="{{ route('admin.orders.index') }}">Semua</a></div>
        @if ($recentOrders->isEmpty())
            <div class="empty">Belum ada pesanan.</div>
        @else
            <div class="table-wrap">
                <table>
                    <tbody>
                        @foreach ($recentOrders as $order)
                            <tr>
                                <td><a href="{{ route('admin.orders.show', $order) }}"><strong>{{ $order->code }}</strong></a><div class="meta">{{ $order->user->name }}</div></td>
                                <td class="num">{{ $order->total_label }}</td>
                                <td><span class="badge badge-{{ $order->status }}">{{ $order->status_label }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
    <div>
        <div class="toolbar"><h2>Stok menipis</h2><a class="btn ghost small" href="{{ route('admin.produk.index') }}">Produk</a></div>
        @if ($lowStock->isEmpty())
            <div class="empty">Semua stok aman.</div>
        @else
            <div class="table-wrap">
                <table>
                    <tbody>
                        @foreach ($lowStock as $product)
                            <tr>
                                <td><a href="{{ route('admin.produk.edit', $product) }}">{{ $product->full_name }}</a></td>
                                <td class="num">{{ $product->stock }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
