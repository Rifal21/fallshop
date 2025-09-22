<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function index()
    {
        return view('users.profile.index');
    }

    public function myOrder()
    {
        $orders = Order::with('orderItems.product') // eager load products
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('users.profile.my-order', compact('orders'));
    }
}
