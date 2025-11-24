<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Order;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:admin');
    }

    public function index(Request $request)
    {
        $query = User::with('businessProfile')
            ->whereIn('role', ['buyer', 'customer']);

        if ($request->has('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%')
                  ->orWhere('phone', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $customers = $query->latest()->paginate(20);

        // Add revenue and order count for each customer
        foreach ($customers as $customer) {
            $customer->revenue = (float)(Order::where('buyer_id', $customer->id)
                ->where('payment_status', 'paid')
                ->sum('total_amount') ?? 0);
            $customer->order_count = Order::where('buyer_id', $customer->id)->count();
            try {
                $customer->address_count = $customer->addresses()->count();
            } catch (\Exception $e) {
                $customer->address_count = 0;
            }
        }

        return view('admin.customers.index', compact('customers'));
    }

    public function show(User $customer)
    {
        if (!in_array($customer->role, ['buyer', 'customer'])) {
            abort(404);
        }

        $customer->load('businessProfile', 'addresses');
        
        $orders = Order::where('buyer_id', $customer->id)
            ->with('items')
            ->latest()
            ->paginate(10);

        $stats = [
            'total_orders' => Order::where('buyer_id', $customer->id)->count(),
            'total_revenue' => Order::where('buyer_id', $customer->id)
                ->where('payment_status', 'paid')
                ->sum('total_amount') ?? 0,
            'pending_orders' => Order::where('buyer_id', $customer->id)
                ->whereIn('order_status', ['pending', 'confirmed', 'processing'])
                ->count(),
        ];

        return view('admin.customers.show', compact('customer', 'orders', 'stats'));
    }

    public function updateStatus(User $customer, Request $request)
    {
        $request->validate([
            'status' => 'required|in:active,inactive,pending_verification',
        ]);

        $customer->update(['status' => $request->status]);

        return back()->with('success', 'Customer status updated!');
    }
}

