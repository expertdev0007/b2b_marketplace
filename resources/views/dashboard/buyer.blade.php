@extends('layouts.app')

@section('title', 'Buyer Dashboard')

@section('content')
<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold"><i class="bi bi-speedometer2"></i> Buyer Dashboard</h1>
        <a href="{{ route('products.index') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Browse Products
        </a>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card stats-card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Total Orders</h6>
                            <h2 class="fw-bold mb-0">{{ $stats['total_orders'] }}</h2>
                        </div>
                        <div>
                            <i class="bi bi-bag-check" style="font-size: 3rem; color: var(--primary-color); opacity: 0.3;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stats-card h-100" style="border-left-color: var(--warning-color);">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Pending Orders</h6>
                            <h2 class="fw-bold mb-0">{{ $stats['pending_orders'] }}</h2>
                        </div>
                        <div>
                            <i class="bi bi-clock-history" style="font-size: 3rem; color: var(--warning-color); opacity: 0.3;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stats-card h-100" style="border-left-color: var(--success-color);">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Cart Items</h6>
                            <h2 class="fw-bold mb-0">{{ $stats['cart_items'] }}</h2>
                        </div>
                        <div>
                            <i class="bi bi-cart" style="font-size: 3rem; color: var(--success-color); opacity: 0.3;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="bi bi-list-ul"></i> Recent Orders</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Order Number</th>
                            <th>Seller</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentOrders as $order)
                            <tr>
                                <td><a href="{{ route('orders.show', $order) }}" class="text-decoration-none">{{ $order->order_number }}</a></td>
                                <td>Admin Store</td>
                                <td class="fw-bold">₹{{ number_format($order->total_amount, 2) }}</td>
                                <td>
                                    <span class="badge bg-{{ $order->order_status === 'delivered' ? 'success' : ($order->order_status === 'cancelled' ? 'danger' : 'warning') }}">
                                        {{ ucfirst($order->order_status) }}
                                    </span>
                                </td>
                                <td>{{ $order->created_at->format('M d, Y') }}</td>
                                <td>
                                    <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-primary">
                                        <i class="bi bi-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <i class="bi bi-inbox" style="font-size: 3rem; color: #9ca3af;"></i>
                                    <p class="text-muted mt-3">No orders yet. Start shopping!</p>
                                    <a href="{{ route('products.index') }}" class="btn btn-primary">Browse Products</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection



