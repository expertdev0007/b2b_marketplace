<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use App\Models\Cart;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        // Customer Dashboard
        $stats = [
            'total_orders' => Order::where('buyer_id', $user->id)->count(),
            'pending_orders' => Order::where('buyer_id', $user->id)->whereIn('order_status', ['pending', 'confirmed', 'processing'])->count(),
            'cart_items' => Cart::where('user_id', $user->id)->count(),
        ];

        $recentOrders = Order::with('seller.businessProfile')
            ->where('buyer_id', $user->id)
            ->latest()
            ->limit(10)
            ->get();

        return view('dashboard.customer', compact('stats', 'recentOrders'));
    }
}



