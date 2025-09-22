<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->where('status', 'active')->where('stock', '>', 0)->where('status', 'active')->latest()->paginate(12);
        $categories = Category::withCount(['products as products_count' => function ($query) {
            $query->where('status', 'active')
                ->where('stock', '>', 0);
        }])->get();

        return view('users.products', compact('products', 'categories'));
    }

    public function show($slug)
    {
        $product = Product::where('slug', $slug)->first();
        $products = Product::with('category')->latest()->take(4)->get();
        return view('users.show', compact('product', 'products'));
    }
    public function category($slug)
    {
        $category = Category::where('slug', $slug)->first();
        $products = Product::with('category')->where('status', 'active')->where('stock', '>', 0)
            ->where('category_id', $category->id)->latest()
            ->paginate(12);

        $categories = Category::withCount(['products as products_count' => function ($query) {
            $query->where('status', 'active')
                ->where('stock', '>', 0);
        }])->get();


        return view('users.products', compact('products', 'categories', 'category'));
    }
}
