<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category')->where('is_active', true);

        if ($request->category) {
            $query->whereHas('category', fn($q) => $q->where('slug', $request->category));
        }
        if ($request->search) {
            $query->where('name', 'like', "%{$request->search}%");
        }
        if ($request->sort === 'price_asc')  $query->orderBy('price', 'asc');
        elseif ($request->sort === 'price_desc') $query->orderBy('price', 'desc');
        else $query->latest();

        $products   = $query->paginate(12)->withQueryString();
        $categories = Category::all();
        $featured   = Product::where('is_featured', true)->where('is_active', true)->take(3)->get();

        return view('products.index', compact('products', 'categories', 'featured'));
    }

    public function show(Product $product)
    {
        abort_if(!$product->is_active, 404);
        $related = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->take(4)->get();

        return view('products.show', compact('product', 'related'));
    }
}
