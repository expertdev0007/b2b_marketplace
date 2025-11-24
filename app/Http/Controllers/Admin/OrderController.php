<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:admin');
    }

    public function index(Request $request)
    {
        $query = Order::with(['buyer.businessProfile', 'items']);

        if ($request->has('search')) {
            $query->where(function($q) use ($request) {
                $q->where('order_number', 'like', '%' . $request->search . '%')
                  ->orWhereHas('buyer', function($buyerQuery) use ($request) {
                      $buyerQuery->where('name', 'like', '%' . $request->search . '%')
                                 ->orWhere('email', 'like', '%' . $request->search . '%');
                  });
            });
        }

        if ($request->has('status')) {
            $query->where('order_status', $request->status);
        }

        if ($request->has('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        $orders = $query->latest()->paginate(20);

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['buyer.businessProfile', 'items.product']);
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'order_status' => 'required|in:pending,confirmed,processing,shipped,delivered,cancelled',
            'tracking_number' => 'nullable|string',
        ]);

        $order->update([
            'order_status' => $request->order_status,
            'tracking_number' => $request->tracking_number,
            'shipped_at' => $request->order_status === 'shipped' ? now() : $order->shipped_at,
            'delivered_at' => $request->order_status === 'delivered' ? now() : $order->delivered_at,
        ]);

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Order status updated!']);
        }

        return back()->with('success', 'Order status updated!');
    }
}

