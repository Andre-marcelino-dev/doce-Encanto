<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;

class ShopController extends Controller
{
    public function index()
    {
        $featured = Product::active()->featured()->with('category')->take(8)->get();
        $categories = Category::where('active', true)->orderBy('sort_order')->get();
        return view('pages.home', compact('featured', 'categories'));
    }

    public function products()
    {
        $categories = Category::where('active', true)->with(['products' => fn($q) => $q->active()])->get();
        $products = Product::active()->with('category')->paginate(12);
        return view('pages.products', compact('products', 'categories'));
    }

    public function category($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        $products = $category->activeProducts()->paginate(12);
        $categories = Category::where('active', true)->get();
        return view('pages.category', compact('category', 'products', 'categories'));
    }

    public function product($slug)
    {
        $product = Product::where('slug', $slug)->active()->with('category')->firstOrFail();
        $related = Product::active()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)->get();
        return view('pages.product', compact('product', 'related'));
    }
}
