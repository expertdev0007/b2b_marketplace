@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<h1>Checkout</h1>

<form action="{{ route('orders.store') }}" method="POST">
    @csrf

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-3">
                <div class="card-header">Shipping Address</div>
                <div class="card-body">
                    @if($addresses->count() > 0)
                        @foreach($addresses as $address)
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="shipping_address_id" id="address_{{ $address->id }}" value="{{ $address->id }}" {{ $address->is_default ? 'checked' : '' }} required>
                                <label class="form-check-label" for="address_{{ $address->id }}">
                                    <strong>{{ $address->name }}</strong><br>
                                    {{ $address->full_address }}<br>
                                    Phone: {{ $address->phone }}
                                </label>
                            </div>
                        @endforeach
                    @else
                        <p class="text-muted">No addresses found. Please add an address first.</p>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-header">Payment Method</div>
                <div class="card-body">
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="payment_method" id="cod" value="cod" checked required>
                        <label class="form-check-label" for="cod">Cash on Delivery (COD)</label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="payment_method" id="upi" value="upi">
                        <label class="form-check-label" for="upi">UPI</label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="payment_method" id="bank_transfer" value="bank_transfer">
                        <label class="form-check-label" for="bank_transfer">Bank Transfer</label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="payment_method" id="razorpay" value="razorpay">
                        <label class="form-check-label" for="razorpay">Razorpay</label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="payment_method" id="stripe" value="stripe">
                        <label class="form-check-label" for="stripe">Stripe</label>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">Order Summary</div>
                <div class="card-body">
                    @foreach($cartItems as $item)
                        <div class="d-flex justify-content-between mb-2">
                            <span>{{ $item->product->name }} x {{ $item->quantity }}</span>
                            <span>₹{{ number_format($item->total, 2) }}</span>
                        </div>
                    @endforeach
                    <hr>
                    <div class="d-flex justify-content-between">
                        <strong>Total:</strong>
                        <strong>₹{{ number_format($subtotal, 2) }}</strong>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 mt-3">Place Order</button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

