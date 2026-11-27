<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::withCount('products')->orderBy('name')->get();

        $products = Product::with('category')
            ->filter($request->only(['q', 'category', 'gender', 'min', 'max', 'sort']))
            ->paginate(9)
            ->withQueryString();

        return view('shop.index', compact('categories', 'products'));
    }

    public function show(Product $product)
    {
        $product->load('category');

        $related = Product::with('category')
            ->where('category_id', $product->category_id)
            ->whereKeyNot($product->id)
            ->inRandomOrder()
            ->limit(4)
            ->get();

        return view('shop.show', compact('product', 'related'));
    }
}
