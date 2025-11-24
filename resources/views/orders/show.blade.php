@extends('layouts.app')

@section('title', 'Order Details')

@section('content')
<h1>Order Details: {{ $order->order_number }}</h1>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-3">
            <div class="card-header">Order Items</div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>SKU</th>
                            <th>Quantity</th>
                            <th>Price</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                            <tr>
                                <td>{{ $item->product_name }}</td>
                                <td>{{ $item->product_sku }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>₹{{ number_format($item->price, 2) }}</td>
                                <td>₹{{ number_format($item->total, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header">Order Summary</div>
            <div class="card-body">
                <p><strong>Subtotal:</strong> ₹{{ number_format($order->subtotal, 2) }}</p>
                <p><strong>Tax:</strong> ₹{{ number_format($order->tax_amount, 2) }}</p>
                <p><strong>Shipping:</strong> ₹{{ number_format($order->shipping_amount, 2) }}</p>
                <hr>
                <p><strong>Total:</strong> ₹{{ number_format($order->total_amount, 2) }}</p>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header">Order Status</div>
            <div class="card-body">
                <p><strong>Status:</strong> 
                    <span class="badge bg-{{ $order->order_status === 'delivered' ? 'success' : ($order->order_status === 'cancelled' ? 'danger' : 'warning') }}">
                        {{ ucfirst($order->order_status) }}
                    </span>
                </p>
                <p><strong>Payment Status:</strong> 
                    <span class="badge bg-{{ $order->payment_status === 'paid' ? 'success' : 'warning' }}">
                        {{ ucfirst($order->payment_status) }}
                    </span>
                </p>
                @if($order->tracking_number)
                    <p><strong>Tracking:</strong> {{ $order->tracking_number }}</p>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header">Shipping Address</div>
            <div class="card-body">
                <p>{!! nl2br(e($order->shipping_address)) !!}</p>
            </div>
        </div>
    </div>
</div>

@if(auth()->user()->isAdmin())
    <div class="mt-3">
        <h3>Update Order Status</h3>
        <form action="{{ route('orders.update-status', $order) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-4">
                    <select name="order_status" class="form-select" required>
                        <option value="pending" {{ $order->order_status === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="confirmed" {{ $order->order_status === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                        <option value="processing" {{ $order->order_status === 'processing' ? 'selected' : '' }}>Processing</option>
                        <option value="shipped" {{ $order->order_status === 'shipped' ? 'selected' : '' }}>Shipped</option>
                        <option value="delivered" {{ $order->order_status === 'delivered' ? 'selected' : '' }}>Delivered</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <input type="text" name="tracking_number" class="form-control" placeholder="Tracking Number" value="{{ $order->tracking_number }}">
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary">Update Status</button>
                </div>
            </div>
        </form>
    </div>
@endif
@endsection

