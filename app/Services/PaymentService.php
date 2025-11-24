<?php

namespace App\Services;

use App\Models\Order;
use Razorpay\Api\Api as RazorpayApi;
use Stripe\Stripe;
use Stripe\PaymentIntent;

class PaymentService
{
    protected $razorpayApi;
    protected $stripeKey;

    public function __construct()
    {
        if (config('services.razorpay.key')) {
            $this->razorpayApi = new RazorpayApi(
                config('services.razorpay.key'),
                config('services.razorpay.secret')
            );
        }

        if (config('services.stripe.key')) {
            Stripe::setApiKey(config('services.stripe.secret'));
            $this->stripeKey = config('services.stripe.key');
        }
    }

    public function createRazorpayOrder(Order $order)
    {
        if (!$this->razorpayApi) {
            throw new \Exception('Razorpay not configured');
        }

        $razorpayOrder = $this->razorpayApi->order->create([
            'amount' => $order->total_amount * 100, // Amount in paise
            'currency' => 'INR',
            'receipt' => $order->order_number,
            'notes' => [
                'order_id' => $order->id,
                'buyer_id' => $order->buyer_id,
            ],
        ]);

        return $razorpayOrder;
    }

    public function verifyRazorpayPayment($razorpayOrderId, $razorpayPaymentId, $razorpaySignature)
    {
        if (!$this->razorpayApi) {
            throw new \Exception('Razorpay not configured');
        }

        $attributes = [
            'razorpay_order_id' => $razorpayOrderId,
            'razorpay_payment_id' => $razorpayPaymentId,
            'razorpay_signature' => $razorpaySignature,
        ];

        try {
            $this->razorpayApi->utility->verifyPaymentSignature($attributes);
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    public function createStripePaymentIntent(Order $order)
    {
        if (!$this->stripeKey) {
            throw new \Exception('Stripe not configured');
        }

        $intent = PaymentIntent::create([
            'amount' => $order->total_amount * 100, // Amount in cents
            'currency' => 'inr',
            'metadata' => [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
            ],
        ]);

        return $intent;
    }

    public function verifyStripePayment($paymentIntentId)
    {
        if (!$this->stripeKey) {
            throw new \Exception('Stripe not configured');
        }

        try {
            $intent = PaymentIntent::retrieve($paymentIntentId);
            return $intent->status === 'succeeded';
        } catch (\Exception $e) {
            return false;
        }
    }
}



