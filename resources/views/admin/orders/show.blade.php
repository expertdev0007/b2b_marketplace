@extends('layouts.admin')

@section('title', 'Order Details')

@section('content')
<div class="admin-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold">Order #{{ $order->order_number }}</h1>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Orders
        </a>
    </div>

    <div class="row g-4">
        <!-- Order Information -->
        <div class="col-md-8">
            <div class="admin-card mb-4">
                <div class="admin-card-header">
                    <h5 class="mb-0">Order Information</h5>
                </div>
                <div class="admin-card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Order Number:</strong> {{ $order->order_number }}
                        </div>
                        <div class="col-md-6">
                            <strong>Date:</strong> {{ $order->created_at->format('M d, Y H:i:s') }}
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Status:</strong>
                            <span class="badge bg-{{ $order->order_status === 'delivered' ? 'success' : ($order->order_status === 'cancelled' ? 'danger' : 'warning') }}">
                                {{ ucfirst($order->order_status) }}
                            </span>
                        </div>
                        <div class="col-md-6">
                            <strong>Payment Status:</strong>
                            <span class="badge bg-{{ $order->payment_status === 'paid' ? 'success' : 'warning' }}">
                                {{ ucfirst($order->payment_status) }}
                            </span>
                        </div>
                    </div>
                    @if($order->tracking_number)
                        <div class="mb-3">
                            <strong>Tracking Number:</strong> {{ $order->tracking_number }}
                        </div>
                    @endif
                </div>
            </div>

            <!-- Order Items -->
            <div class="admin-card mb-4">
                <div class="admin-card-header">
                    <h5 class="mb-0">Order Items</h5>
                </div>
                <div class="admin-card-body">
                    <div class="table-responsive">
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
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div style="width: 50px; height: 50px; background: #f3f4f6; border-radius: 4px; margin-right: 10px;">
                                                    @if($item->product && $item->product->images && count($item->product->images) > 0)
                                                        <img src="{{ asset('storage/' . $item->product->images[0]) }}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 4px;">
                                                    @else
                                                        <div class="d-flex align-items-center justify-content-center h-100">
                                                            <i class="bi bi-image text-muted"></i>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div>
                                                    <strong>{{ $item->product->name ?? 'N/A' }}</strong>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $item->product->sku ?? 'N/A' }}</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td>₹{{ number_format($item->price, 2) }}</td>
                                        <td>₹{{ number_format($item->quantity * $item->price, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-md-4">
            <!-- Customer Information -->
            <div class="admin-card mb-4">
                <div class="admin-card-header">
                    <h5 class="mb-0">Customer Information</h5>
                </div>
                <div class="admin-card-body">
                    <p><strong>Name:</strong> {{ $order->buyer->name ?? 'N/A' }}</p>
                    <p><strong>Email:</strong> {{ $order->buyer->email ?? 'N/A' }}</p>
                    <p><strong>Phone:</strong> {{ $order->buyer->phone ?? 'N/A' }}</p>
                    @if($order->buyer && $order->buyer->businessProfile)
                        <hr>
                        <p><strong>Company:</strong> {{ $order->buyer->businessProfile->company_name }}</p>
                        <p><strong>Address:</strong> {{ $order->buyer->businessProfile->company_address }}</p>
                        <p><strong>City:</strong> {{ $order->buyer->businessProfile->city }}</p>
                        <p><strong>State:</strong> {{ $order->buyer->businessProfile->state }}</p>
                    @endif
                </div>
            </div>

            <!-- Order Summary -->
            <div class="admin-card mb-4">
                <div class="admin-card-header">
                    <h5 class="mb-0">Order Summary</h5>
                </div>
                <div class="admin-card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal:</span>
                        <strong>₹{{ number_format($order->total_amount, 2) }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Shipping:</span>
                        <strong>₹0.00</strong>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <strong>Total:</strong>
                        <strong class="text-primary">₹{{ number_format($order->total_amount, 2) }}</strong>
                    </div>
                </div>
            </div>

            <!-- Update Status -->
            <div class="admin-card">
                <div class="admin-card-header">
                    <h5 class="mb-0">Update Status</h5>
                </div>
                <div class="admin-card-body">
                    <form method="POST" action="{{ route('admin.orders.update-status', $order) }}">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="form-label">Order Status</label>
                            <select name="order_status" class="form-select" required>
                                <option value="pending" {{ $order->order_status === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="confirmed" {{ $order->order_status === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                <option value="processing" {{ $order->order_status === 'processing' ? 'selected' : '' }}>Processing</option>
                                <option value="shipped" {{ $order->order_status === 'shipped' ? 'selected' : '' }}>Shipped</option>
                                <option value="delivered" {{ $order->order_status === 'delivered' ? 'selected' : '' }}>Delivered</option>
                                <option value="cancelled" {{ $order->order_status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tracking Number</label>
                            <input type="text" name="tracking_number" class="form-control" value="{{ $order->tracking_number }}">
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-check-circle"></i> Update Status
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

