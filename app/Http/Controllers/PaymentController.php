<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\PaymentService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    protected $paymentService;

    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
        $this->middleware('auth');
    }

    public function initiatePayment(Order $order)
    {
        $this->authorize('view', $order);

        if ($order->payment_status === 'paid') {
            return redirect()->route('orders.show', $order)
                ->with('error', 'Order is already paid');
        }

        $paymentMethod = $order->payment_method;

        if ($paymentMethod === 'razorpay') {
            try {
                $razorpayOrder = $this->paymentService->createRazorpayOrder($order);
                $order->update(['payment_id' => $razorpayOrder['id']]);
                
                return view('payments.razorpay', [
                    'order' => $order,
                    'razorpayOrder' => $razorpayOrder,
                    'key' => config('services.razorpay.key'),
                ]);
            } catch (\Exception $e) {
                return back()->with('error', 'Payment initiation failed: ' . $e->getMessage());
            }
        }

        if ($paymentMethod === 'stripe') {
            try {
                $intent = $this->paymentService->createStripePaymentIntent($order);
                $order->update(['payment_id' => $intent->id]);
                
                return view('payments.stripe', [
                    'order' => $order,
                    'clientSecret' => $intent->client_secret,
                    'key' => config('services.stripe.key'),
                ]);
            } catch (\Exception $e) {
                return back()->with('error', 'Payment initiation failed: ' . $e->getMessage());
            }
        }

        return back()->with('error', 'Invalid payment method');
    }

    public function handleRazorpayCallback(Request $request)
    {
        $request->validate([
            'razorpay_order_id' => 'required',
            'razorpay_payment_id' => 'required',
            'razorpay_signature' => 'required',
            'order_id' => 'required|exists:orders,id',
        ]);

        $order = Order::findOrFail($request->order_id);

        $isValid = $this->paymentService->verifyRazorpayPayment(
            $request->razorpay_order_id,
            $request->razorpay_payment_id,
            $request->razorpay_signature
        );

        if ($isValid) {
            $order->update([
                'payment_status' => 'paid',
                'payment_id' => $request->razorpay_payment_id,
            ]);

            return redirect()->route('orders.show', $order)
                ->with('success', 'Payment successful!');
        }

        return redirect()->route('orders.show', $order)
            ->with('error', 'Payment verification failed');
    }

    public function handleStripeCallback(Request $request)
    {
        $request->validate([
            'payment_intent_id' => 'required',
            'order_id' => 'required|exists:orders,id',
        ]);

        $order = Order::findOrFail($request->order_id);

        $isValid = $this->paymentService->verifyStripePayment($request->payment_intent_id);

        if ($isValid) {
            $order->update([
                'payment_status' => 'paid',
            ]);

            return redirect()->route('orders.show', $order)
                ->with('success', 'Payment successful!');
        }

        return redirect()->route('orders.show', $order)
            ->with('error', 'Payment verification failed');
    }
}



