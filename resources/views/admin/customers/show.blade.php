@extends('layouts.admin')

@section('title', 'Customer Details')

@section('content')
<div class="admin-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold">Customer: {{ $customer->name }}</h1>
        <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>

    <div class="row g-4">
        <div class="col-md-8">
            <!-- Customer Information -->
            <div class="admin-card mb-4">
                <div class="admin-card-header">
                    <h5 class="mb-0">Customer Information</h5>
                </div>
                <div class="admin-card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong>Name:</strong> {{ $customer->name }}
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Email:</strong> {{ $customer->email }}
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Phone:</strong> {{ $customer->phone ?? 'N/A' }}
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Status:</strong>
                            <span class="badge bg-{{ $customer->status === 'active' ? 'success' : 'secondary' }}">
                                {{ ucfirst($customer->status) }}
                            </span>
                        </div>
                    </div>

                    @if($customer->businessProfile)
                        <hr>
                        <h6>Business Profile</h6>
                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <strong>Company:</strong> {{ $customer->businessProfile->company_name }}
                            </div>
                            <div class="col-md-6 mb-2">
                                <strong>Address:</strong> {{ $customer->businessProfile->company_address }}
                            </div>
                            <div class="col-md-4 mb-2">
                                <strong>City:</strong> {{ $customer->businessProfile->city }}
                            </div>
                            <div class="col-md-4 mb-2">
                                <strong>State:</strong> {{ $customer->businessProfile->state }}
                            </div>
                            <div class="col-md-4 mb-2">
                                <strong>Pincode:</strong> {{ $customer->businessProfile->pincode }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Orders -->
            <div class="admin-card">
                <div class="admin-card-header">
                    <h5 class="mb-0">Orders</h5>
                </div>
                <div class="admin-card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Order #</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($orders as $order)
                                    <tr>
                                        <td>{{ $order->order_number }}</td>
                                        <td>₹{{ number_format($order->total_amount, 2) }}</td>
                                        <td>
                                            <span class="badge bg-{{ $order->order_status === 'delivered' ? 'success' : ($order->order_status === 'cancelled' ? 'danger' : 'warning') }}">
                                                {{ ucfirst($order->order_status) }}
                                            </span>
                                        </td>
                                        <td>{{ $order->created_at->format('M d, Y') }}</td>
                                        <td>
                                            <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">No orders found</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if($orders->hasPages())
                        <div class="mt-3">
                            {{ $orders->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <!-- Statistics -->
            <div class="admin-card mb-4">
                <div class="admin-card-header">
                    <h5 class="mb-0">Statistics</h5>
                </div>
                <div class="admin-card-body">
                    <div class="mb-3">
                        <strong>Total Orders:</strong> {{ $stats['total_orders'] }}
                    </div>
                    <div class="mb-3">
                        <strong>Total Revenue:</strong> ₹{{ number_format($stats['total_revenue'], 2) }}
                    </div>
                    <div class="mb-3">
                        <strong>Pending Orders:</strong> {{ $stats['pending_orders'] }}
                    </div>
                </div>
            </div>

            <!-- Update Status -->
            <div class="admin-card">
                <div class="admin-card-header">
                    <h5 class="mb-0">Update Status</h5>
                </div>
                <div class="admin-card-body">
                    <form method="POST" action="{{ route('admin.customers.update-status', $customer) }}">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select" required>
                                <option value="active" {{ $customer->status === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ $customer->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                <option value="pending_verification" {{ $customer->status === 'pending_verification' ? 'selected' : '' }}>Pending Verification</option>
                            </select>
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

