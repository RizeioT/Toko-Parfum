@extends('layouts.app')
@section('title', 'Checkout')

@section('content')
<h1>Checkout</h1>

<div class="grid-2" style="align-items:start">
    <form method="POST" action="{{ route('checkout.store') }}" class="card">
        @csrf
        <h2>Data pengiriman</h2>
        <div class="field">
            <label for="recipient_name">Nama penerima</label>
            <input id="recipient_name" name="recipient_name" value="{{ old('recipient_name', auth()->user()->name) }}" required>
        </div>
        <div class="field">
            <label for="phone">Nomor telepon</label>
            <input id="phone" name="phone" value="{{ old('phone') }}" required>
        </div>
        <div class="field">
            <label for="address">Alamat lengkap</label>
            <textarea id="address" name="address" required>{{ old('address') }}</textarea>
        </div>
        <div class="field">
            <label for="notes">Catatan (opsional)</label>
            <textarea id="notes" name="notes">{{ old('notes') }}</textarea>
        </div>
        <button class="btn" type="submit">Buat pesanan</button>
    </form>

    <div class="card">
        <h2>Ringkasan</h2>
        <table>
            <tbody>
                @foreach ($items as $item)
                    <tr>
                        <td>{{ $item->product->full_name }} <span class="meta">&times; {{ $item->qty }}</span></td>
                        <td class="num">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="summary"><span>Total</span><span>Rp {{ number_format($total, 0, ',', '.') }}</span></div>
        <p class="meta">Pembayaran lewat transfer manual. Setelah pesanan dibuat, status awalnya "Menunggu pembayaran" dan admin akan memprosesnya.</p>
    </div>
</div>
@endsection
