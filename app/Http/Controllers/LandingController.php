<?php

namespace App\Http\Controllers;

use App\Models\Product;

class LandingController extends Controller
{
    public function home()
    {
        $products = Product::latest()->take(6)->get();

        return view('landing', compact('products'));
    }

    public function show(Product $product)
    {
        $related = Product::where('id', '!=', $product->id)
            ->when($product->category, fn ($q) => $q->where('category', $product->category))
            ->latest()
            ->take(3)
            ->get();

        return view('products.show', compact('product', 'related'));
    }
}