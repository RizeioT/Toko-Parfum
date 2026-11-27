@extends('layouts.app')
@section('title', 'Pesanan ' . $order->code)

@section('content')
<p><a class="back" href="{{ route('orders.index') }}">@include('partials.icon', ['name' => 'arrow-left']) Semua pesanan</a></p>
<div class="toolbar">
    <h1>{{ $order->code }}</h1>
    <span class="badge badge-{{ $order->status }}">{{ $order->status_label }}</span>
</div>

<div class="grid-2" style="align-items:start">
    <div class="card">
        <h2>Pengiriman</h2>
        <p><strong>{{ $order->recipient_name }}</strong><br>{{ $order->phone }}</p>
        <p>{{ $order->address }}</p>
        @if ($order->notes)<p class="meta">Catatan: {{ $order->notes }}</p>@endif
        <p class="meta">Dibuat {{ $order->created_at->format('d M Y H:i') }}</p>

        @if ($order->status === 'menunggu_pembayaran')
            <hr>
            <p><strong>Cara bayar:</strong> transfer sebesar <strong>{{ $order->total_label }}</strong> ke rekening contoh BCA 1234567890 a.n. Rumah Aroma, lalu hubungi admin dengan menyebut kode pesanan.</p>
            <form method="POST" action="{{ route('orders.cancel', $order) }}" onsubmit="return confirm('Batalkan pesanan ini?')">
                @csrf @method('PATCH')
                <button class="btn danger small" type="submit">@include('partials.icon', ['name' => 'x']) <span>Batalkan pesanan</span></button>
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
