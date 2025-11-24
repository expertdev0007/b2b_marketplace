<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:admin');
    }

    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'total_customers' => User::whereIn('role', ['buyer', 'customer'])->count(),
            'total_products' => Product::count(),
            'active_products' => Product::where('status', 'active')->count(),
            'total_orders' => Order::count(),
            'pending_orders' => Order::where('order_status', 'pending')->count(),
            'total_revenue' => Order::where('payment_status', 'paid')->sum('total_amount'),
            'pending_verifications' => User::where('status', 'pending_verification')->count(),
            'today_sales' => Order::whereDate('created_at', today())->where('payment_status', 'paid')->sum('total_amount'),
            'today_orders' => Order::whereDate('created_at', today())->count(),
            'today_customers' => User::whereDate('created_at', today())->whereIn('role', ['buyer', 'customer'])->count(),
            'average_order_value' => Order::where('payment_status', 'paid')->count() > 0 
                ? Order::where('payment_status', 'paid')->avg('total_amount') 
                : 0,
        ];

        $recentOrders = Order::with(['buyer.businessProfile'])
            ->latest()
            ->limit(10)
            ->get();

        $topProducts = Product::orderBy('review_count', 'desc')
            ->limit(10)
            ->get();

        $lowStockProducts = Product::where('stock_quantity', '<', 10)
            ->where('status', 'active')
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'topProducts', 'lowStockProducts'));
    }
}



