@extends('layouts.app')
@section('title', 'Pesanan saya')

@section('content')
<h1>Pesanan saya</h1>

@if ($orders->isEmpty())
    <div class="empty">
        <p>Belum ada pesanan.</p>
        <a class="btn" href="{{ route('shop.index') }}">Mulai belanja</a>
    </div>
@else
    <div class="table-wrap">
        <table>
            <thead><tr><th>Kode</th><th>Tanggal</th><th>Item</th><th class="num">Total</th><th>Status</th><th><span class="sr-only">Detail</span></th></tr></thead>
            <tbody>
                @foreach ($orders as $order)
                    <tr>
                        <td><strong>{{ $order->code }}</strong></td>
                        <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                        <td>{{ $order->items_count }}</td>
                        <td class="num">{{ $order->total_label }}</td>
                        <td><span class="badge badge-{{ $order->status }}">{{ $order->status_label }}</span></td>
                        <td><a class="icon-btn" href="{{ route('orders.show', $order) }}" title="Lihat detail" aria-label="Lihat detail pesanan {{ $order->code }}">@include('partials.icon', ['name' => 'eye'])</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $orders->links('pagination.custom') }}
@endif
@endsection
