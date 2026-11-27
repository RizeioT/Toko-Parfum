<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'products' => Product::count(),
            'orders' => Order::count(),
            'pending' => Order::where('status', 'menunggu_pembayaran')->count(),
            'customers' => User::where('role', 'customer')->count(),
            // Pendapatan dihitung dari pesanan yang tidak dibatalkan.
            'revenue' => (int) Order::where('status', '!=', 'dibatalkan')->sum('total'),
        ];

        $recentOrders = Order::with('user')->latest()->limit(5)->get();
        $lowStock = Product::with('category')->where('stock', '<=', 5)->orderBy('stock')->limit(6)->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'lowStock'));
    }
}
