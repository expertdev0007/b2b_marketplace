<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:admin');
    }

    public function sales(Request $request)
    {
        $startDate = $request->get('start_date', now()->subMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));

        $totalSales = Order::where('payment_status', 'paid')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->sum('total_amount');

        $totalOrders = Order::whereBetween('created_at', [$startDate, $endDate])->count();

        // Sales over time data
        $salesData = Order::where('payment_status', 'paid')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('DATE(created_at) as date, SUM(total_amount) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Purchase funnel
        $funnel = [
            'visits' => 0, // Would need analytics integration
            'product_views' => (int)(Product::where('status', 'active')->sum('review_count') ?? 0),
            'added_to_cart' => \App\Models\Cart::count(),
            'purchased' => Order::whereBetween('created_at', [$startDate, $endDate])->count(),
        ];

        // Abandoned carts - carts that don't have corresponding orders
        $usersWithOrders = Order::distinct()->pluck('buyer_id')->toArray();
        $abandonedCarts = \App\Models\Cart::whereNotIn('user_id', $usersWithOrders)->get();

        $abandonedRevenue = 0;
        foreach ($abandonedCarts as $cart) {
            $abandonedRevenue += $cart->quantity * $cart->price;
        }

        return view('admin.reporting.sales', compact(
            'totalSales',
            'totalOrders',
            'salesData',
            'funnel',
            'abandonedCarts',
            'abandonedRevenue',
            'startDate',
            'endDate'
        ));
    }

    public function customers(Request $request)
    {
        $startDate = $request->get('start_date', now()->subMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));

        $totalCustomers = User::whereIn('role', ['buyer', 'customer'])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->count();

        $customersData = User::whereIn('role', ['buyer', 'customer'])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return view('admin.reporting.customers', compact('totalCustomers', 'customersData', 'startDate', 'endDate'));
    }

    public function products(Request $request)
    {
        $startDate = $request->get('start_date', now()->subMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));

        // Get top products by order items
        $orderItems = OrderItem::whereHas('order', function($q) use ($startDate, $endDate) {
                $q->whereBetween('created_at', [$startDate, $endDate]);
            })
            ->select('product_id', DB::raw('SUM(quantity) as total_sold'))
            ->groupBy('product_id')
            ->orderBy('total_sold', 'desc')
            ->limit(10)
            ->get();
        
        $topProducts = collect();
        foreach ($orderItems as $item) {
            $product = Product::find($item->product_id);
            if ($product) {
                $product->total_sold = $item->total_sold;
                $topProducts->push($product);
            }
        }

        return view('admin.reporting.products', compact('topProducts', 'startDate', 'endDate'));
    }
}

