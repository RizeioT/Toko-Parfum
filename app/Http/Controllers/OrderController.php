<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Support\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class OrderController extends Controller
{
    public function checkout()
    {
        $items = Cart::items();
        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->withErrors(['cart' => 'Keranjang masih kosong.']);
        }
        $total = Cart::total($items);

        return view('checkout.index', compact('items', 'total'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'recipient_name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string', 'max:500'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $cart = Cart::raw();
        if (! $cart) {
            return redirect()->route('cart.index')->withErrors(['cart' => 'Keranjang masih kosong.']);
        }

        try {
            $order = DB::transaction(function () use ($data, $cart, $request) {
                // Kunci baris produk supaya stok tidak balapan dengan pesanan lain.
                $products = Product::whereIn('id', array_keys($cart))->lockForUpdate()->get()->keyBy('id');

                $total = 0;
                $lines = [];
                foreach ($cart as $id => $qty) {
                    $product = $products->get($id);
                    if (! $product || $product->stock < $qty) {
                        $name = $product?->full_name ?? 'Produk';
                        $left = $product?->stock ?? 0;
                        throw new RuntimeException("Stok {$name} tidak cukup (tersisa {$left}). Ubah jumlah di keranjang.");
                    }
                    $subtotal = $product->price * $qty;
                    $total += $subtotal;
                    $lines[] = [$product, $qty, $subtotal];
                }

                $order = Order::create($data + [
                    'user_id' => $request->user()->id,
                    'code' => 'PRF-' . now()->format('ymd') . '-' . strtoupper(Str::random(5)),
                    'total' => $total,
                    'status' => 'menunggu_pembayaran',
                ]);

                foreach ($lines as [$product, $qty, $subtotal]) {
                    $order->items()->create([
                        'product_id' => $product->id,
                        'product_name' => $product->full_name,
                        'price' => $product->price,
                        'quantity' => $qty,
                        'subtotal' => $subtotal,
                    ]);
                    $product->decrement('stock', $qty);
                }

                return $order;
            });
        } catch (RuntimeException $e) {
            return redirect()->route('cart.index')->withErrors(['cart' => $e->getMessage()]);
        }

        session()->forget('cart');

        return redirect()->route('orders.show', $order)->with('status', 'Pesanan dibuat. Silakan lakukan pembayaran.');
    }

    public function index(Request $request)
    {
        $orders = $request->user()->orders()->withCount('items')->latest()->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function show(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id, 403);
        $order->load('items');

        return view('orders.show', compact('order'));
    }

    public function cancel(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        if ($order->status !== 'menunggu_pembayaran') {
            return back()->withErrors(['status' => 'Pesanan hanya bisa dibatalkan saat menunggu pembayaran.']);
        }

        $order->cancel();

        return back()->with('status', 'Pesanan dibatalkan.');
    }
}
