@extends('layouts.app')
@section('title', 'Kelola pesanan')

@section('content')
@include('partials.admin-nav')
<div class="toolbar">
    <h1>Pesanan</h1>
    <form method="GET" class="actions">
        <select name="status" aria-label="Filter status" style="width:220px">
            <option value="">Semua status</option>
            @foreach (\App\Models\Order::STATUSES as $key => $label)
                <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
            @endforeach
        </select>
        <button class="icon-btn" type="submit" title="Terapkan filter" aria-label="Terapkan filter">@include('partials.icon', ['name' => 'search'])</button>
    </form>
</div>

@if ($orders->isEmpty())
    <div class="empty">Tidak ada pesanan.</div>
@else
    <div class="table-wrap">
        <table>
            <thead><tr><th>Kode</th><th>Pelanggan</th><th>Tanggal</th><th class="num">Total</th><th>Status</th><th><span class="sr-only">Aksi</span></th></tr></thead>
            <tbody>
                @foreach ($orders as $order)
                    <tr>
                        <td><strong>{{ $order->code }}</strong></td>
                        <td>{{ $order->user->name }}</td>
                        <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                        <td class="num">{{ $order->total_label }}</td>
                        <td><span class="badge badge-{{ $order->status }}">{{ $order->status_label }}</span></td>
                        <td><a class="icon-btn" href="{{ route('admin.orders.show', $order) }}" title="Kelola pesanan" aria-label="Kelola pesanan {{ $order->code }}">@include('partials.icon', ['name' => 'eye'])</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $orders->links('pagination.custom') }}
@endif
@endsection
