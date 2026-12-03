<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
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
    public function products(Request $request)
{
    $products = Product::query()
        ->when($request->filled('q'), function ($query) use ($request) {
            $keyword = $request->q;
            $query->where(function ($w) use ($keyword) {
                $w->where('name', 'like', "%{$keyword}%")
                  ->orWhere('description', 'like', "%{$keyword}%")
                  ->orWhere('category', 'like', "%{$keyword}%");
            });
        })
        ->when($request->filled('category'), fn ($query) => $query->where('category', $request->category))
        ->when($request->boolean('available'), fn ($query) => $query->where('stock', '>', 0))
        ->when($request->sort === 'termurah', fn ($query) => $query->orderBy('price'))
        ->when($request->sort === 'termahal', fn ($query) => $query->orderByDesc('price'))
        ->when($request->sort === 'nama', fn ($query) => $query->orderBy('name'))
        ->when(! in_array($request->sort, ['termurah', 'termahal', 'nama'], true), fn ($query) => $query->latest())
        ->paginate(9)
        ->withQueryString();

    $categories = Product::whereNotNull('category')
        ->where('category', '!=', '')
        ->distinct()
        ->orderBy('category')
        ->pluck('category');

    return view('products.index', compact('products', 'categories'));
}
}