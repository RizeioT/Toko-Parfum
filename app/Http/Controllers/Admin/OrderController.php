<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::with('user')
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load('items', 'user');

        return view('admin.orders.show', compact('order'));
    }

    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Order::STATUSES))],
        ]);

        if ($order->status === 'dibatalkan') {
            return back()->withErrors(['status' => 'Pesanan yang sudah dibatalkan tidak bisa diubah.']);
        }

        if ($data['status'] === 'dibatalkan') {
            $order->cancel(); // stok dikembalikan
        } else {
            $order->update(['status' => $data['status']]);
        }

        return back()->with('status', 'Status pesanan diperbarui.');
    }
}
