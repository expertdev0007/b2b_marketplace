<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Cart;
use App\Models\Address;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        if (auth()->user()->isCustomer()) {
            $orders = Order::with(['seller.businessProfile', 'items'])
                ->where('buyer_id', auth()->id())
                ->latest()
                ->paginate(15);
        } else {
            // Admin sees all orders
            $orders = Order::with(['buyer.businessProfile', 'items'])
                ->latest()
                ->paginate(15);
        }

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $this->authorize('view', $order);
        $order->load(['buyer.businessProfile', 'seller.businessProfile', 'items.product', 'invoice']);
        return view('orders.show', compact('order'));
    }

    public function checkout(Request $request)
    {
        $cartItems = Cart::with('product')
            ->where('user_id', auth()->id())
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty');
        }

        $addresses = Address::where('user_id', auth()->id())->get();

        return view('orders.checkout', compact('cartItems', 'addresses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'shipping_address_id' => 'required|exists:addresses,id',
            'payment_method' => 'required|in:cod,upi,bank_transfer,razorpay,stripe,wallet',
        ]);

        $cartItems = Cart::with('product')
            ->where('user_id', auth()->id())
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty');
        }

        $address = Address::findOrFail($request->shipping_address_id);

        DB::beginTransaction();
        try {
            // Group cart items by seller
            $itemsBySeller = $cartItems->groupBy('product.seller_id');

            foreach ($itemsBySeller as $sellerId => $items) {
                $subtotal = 0;
                $orderItems = [];

                foreach ($items as $cartItem) {
                    $price = $cartItem->product->getPriceForQuantity($cartItem->quantity);
                    $total = $price * $cartItem->quantity;
                    $subtotal += $total;

                    $orderItems[] = [
                        'product_id' => $cartItem->product_id,
                        'product_name' => $cartItem->product->name,
                        'product_sku' => $cartItem->product->sku,
                        'quantity' => $cartItem->quantity,
                        'price' => $price,
                        'total' => $total,
                    ];
                }

                $taxAmount = $subtotal * 0.18; // 18% GST
                $shippingAmount = 0; // Calculate based on shipping zone
                $totalAmount = $subtotal + $taxAmount + $shippingAmount;

                $order = Order::create([
                    'buyer_id' => auth()->id(),
                    'seller_id' => $sellerId, // Admin ID
                    'subtotal' => $subtotal,
                    'tax_amount' => $taxAmount,
                    'shipping_amount' => $shippingAmount,
                    'discount_amount' => 0,
                    'total_amount' => $totalAmount,
                    'payment_method' => $request->payment_method,
                    'payment_status' => $request->payment_method === 'cod' ? 'pending' : 'pending',
                    'order_status' => 'pending',
                    'shipping_address' => $address->full_address,
                ]);

                foreach ($orderItems as $item) {
                    $order->items()->create($item);
                }

                // Handle payment
                if ($request->payment_method === 'wallet') {
                    $wallet = auth()->user()->wallet;
                    if (!$wallet || $wallet->balance < $totalAmount) {
                        throw new \Exception('Insufficient wallet balance');
                    }
                    $wallet->debit($totalAmount, "Order payment: {$order->order_number}", $order->id);
                    $order->update(['payment_status' => 'paid']);
                }

                // Clear cart items for this seller
                Cart::whereIn('id', $items->pluck('id'))->delete();

                // Generate invoice
                Invoice::create([
                    'order_id' => $order->id,
                    'invoice_date' => now(),
                    'subtotal' => $subtotal,
                    'tax_amount' => $taxAmount,
                    'total_amount' => $totalAmount,
                    'status' => 'sent',
                ]);
            }

            DB::commit();

            return redirect()->route('orders.index')
                ->with('success', 'Order placed successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to place order: ' . $e->getMessage());
        }
    }

    public function updateStatus(Request $request, Order $order)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Only administrators can update order status');
        }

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



