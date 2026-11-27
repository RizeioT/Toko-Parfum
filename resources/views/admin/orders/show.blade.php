@extends('layouts.app')
@section('title', 'Pesanan ' . $order->code)

@section('content')
@include('partials.admin-nav')
<p><a class="back" href="{{ route('admin.orders.index') }}">@include('partials.icon', ['name' => 'arrow-left']) Semua pesanan</a></p>
<div class="toolbar">
    <h1>{{ $order->code }}</h1>
    <span class="badge badge-{{ $order->status }}">{{ $order->status_label }}</span>
</div>

<div class="grid-2" style="align-items:start">
    <div class="card">
        <h2>Pelanggan dan pengiriman</h2>
        <p><strong>{{ $order->user->name }}</strong><br>{{ $order->user->email }}</p>
        <p><strong>{{ $order->recipient_name }}</strong><br>{{ $order->phone }}</p>
        <p>{{ $order->address }}</p>
        @if ($order->notes)<p class="meta">Catatan: {{ $order->notes }}</p>@endif
        <p class="meta">Dibuat {{ $order->created_at->format('d M Y H:i') }}</p>

        <hr>
        @if ($order->status === 'dibatalkan')
            <p class="meta">Pesanan dibatalkan, status tidak bisa diubah lagi. Stok sudah dikembalikan.</p>
        @else
            <form method="POST" action="{{ route('admin.orders.update', $order) }}">
                @csrf @method('PATCH')
                <div class="field">
                    <label for="status">Ubah status</label>
                    <select id="status" name="status">
                        @foreach (\App\Models\Order::STATUSES as $key => $label)
                            <option value="{{ $key }}" @selected($order->status === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <div class="hint">Memilih "Dibatalkan" mengembalikan stok dan tidak bisa diurungkan.</div>
                </div>
                <button class="btn" type="submit">@include('partials.icon', ['name' => 'check']) <span>Simpan status</span></button>
            </form>
        @endif
    </div>

    <div class="card">
        <h2>Isi pesanan</h2>
        <table>
            <tbody>
                @foreach ($order->items as $item)
                    <tr>
                        <td>{{ $item->product_name }} <span class="meta">&times; {{ $item->quantity }}</span></td>
                        <td class="num">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="summary"><span>Total</span><span>{{ $order->total_label }}</span></div>
    </div>
</div>
@endsection
