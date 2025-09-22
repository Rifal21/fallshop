<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\HomeProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportOrderController;
use App\Http\Controllers\SliderController;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/product', [HomeProductController::class, 'index'])->name('product.index');
Route::get('/product/{slug}', [HomeProductController::class, 'show'])->name('product.show');
Route::get('/category/{slug}', [HomeProductController::class, 'category'])->name('products.category');
Route::post('/cart/update-quantity', [CartController::class, 'updateQuantity'])
    ->name('cart.updateQuantity')->middleware('auth');
Route::resource('cart', CartController::class)->middleware('auth');
Route::post('/checkout', [OrderController::class, 'store'])->name('checkout.store')->middleware('auth');
Route::get('/payment/callback/{status}/{order}', [OrderController::class, 'result'])->middleware('auth')
    ->name('payment.result');

Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contact/send', [ContactController::class, 'send'])->name('contact.send');


Route::view('dashboard', 'admin.dashboard')
    ->middleware(['auth', 'role:administrator'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::get('/my-order', [ProfileController::class, 'myOrder'])->name('profile.order');

    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
    Volt::route('settings/password', 'settings.password')->name('password.edit');
    Volt::route('settings/appearance', 'settings.appearance')->name('appearance.edit');
});

Route::middleware(['auth', 'role:administrator'])->group(function () {
    Route::get('/categories/data', [CategoryController::class, 'data'])->name('categories.data');
    Route::resource('categories', CategoryController::class);
    Route::get('/products/data', [ProductController::class, 'data'])->name('products.data');
    Route::resource('products', ProductController::class);
    Route::get('/orders/data', [OrderController::class, 'data'])->name('orders.data');
    Route::resource('orders', OrderController::class);
    Route::get('/report-order', [ReportOrderController::class, 'index'])->name('report.index');
    Route::get('/report-order/data', [ReportOrderController::class, 'data'])->name('report.data');
    Route::get('/sliders/data', [SliderController::class, 'data'])->name('sliders.data');
    Route::resource('sliders', SliderController::class);
});

require __DIR__.'/auth.php';
