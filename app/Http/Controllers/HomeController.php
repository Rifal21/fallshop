<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Slider;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $sliders = Slider::where('status', 'active')->get();
        $categories = Category::withCount('products')->get();
        $products = Product::with('category')->where('status', 'active')->where('stock', '>', 0)->latest()->take(10)->get();
        return view('users.index', compact('sliders', 'categories', 'products'));
    }
}
