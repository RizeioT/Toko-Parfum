<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Support\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $items = Cart::items();
        $total = Cart::total($items);

        return view('cart.index', compact('items', 'total'));
    }

    public function add(Request $request, Product $product)
    {
        $data = $request->validate(['qty' => ['nullable', 'integer', 'min:1', 'max:99']]);
        $qty = (int) ($data['qty'] ?? 1);

        $cart = Cart::raw();
        $new = ($cart[$product->id] ?? 0) + $qty;

        if ($new > $product->stock) {
            return $this->backTo($product)->withErrors(['qty' => "Stok {$product->full_name} tinggal {$product->stock}."]);
        }

        $cart[$product->id] = $new;
        session(['cart' => $cart]);

        return $this->backTo($product)->with('status', "{$product->full_name} masuk ke keranjang.");
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate(['qty' => ['required', 'integer', 'min:0', 'max:99']]);
        $qty = (int) $data['qty']; // validate() mengembalikan string, jadi ubah ke int dulu
        $cart = Cart::raw();

        if ($qty === 0) {
            unset($cart[$product->id]);
        } elseif ($qty > $product->stock) {
            return back()->withErrors(['qty' => "Stok {$product->full_name} tinggal {$product->stock}."]);
        } else {
            $cart[$product->id] = $qty;
        }

        session(['cart' => $cart]);

        return back();
    }

    public function remove(Product $product)
    {
        $cart = Cart::raw();
        unset($cart[$product->id]);
        session(['cart' => $cart]);

        return back()->with('status', 'Produk dihapus dari keranjang.');
    }

    // Kembali ke halaman sebelumnya, berhenti di kartu produk yang baru ditambahkan.
    private function backTo(Product $product)
    {
        return redirect(strtok(url()->previous(), '#') . '#p' . $product->id);
    }
}
