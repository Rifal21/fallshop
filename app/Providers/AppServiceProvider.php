<?php

namespace App\Providers;

use App\Models\Cart;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Share cart ke semua view
        View::composer('*', function ($view) {
            $cart = collect(); // default kosong

            if (Auth::check()) { // pastikan user login
                $cart = Cart::with('product')
                    ->where('user_id', Auth::id())
                    ->get();
            }

            $view->with('cart', $cart);
        });

        View::composer('*', function($view) {
            $categories = Category::withCount('products')->latest()->get();
            $view->with('categories', $categories);
        });
    }
}
