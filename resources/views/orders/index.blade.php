@extends('layouts.app')

@section('title', 'My Orders')

@section('content')
<h1>My Orders</h1>

@if($orders->count() > 0)
    <table class="table">
        <thead>
            <tr>
                <th>Order Number</th>
                @if(auth()->user()->isCustomer())
                    <th>Seller</th>
                @else
                    <th>Buyer</th>
                @endif
                <th>Total</th>
                <th>Status</th>
                <th>Payment Status</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
                <tr>
                    <td><a href="{{ route('orders.show', $order) }}">{{ $order->order_number }}</a></td>
                    <td>
                        @if(auth()->user()->isCustomer())
                            {{ $order->seller->businessProfile->company_name ?? $order->seller->name }}
                        @else
                            {{ $order->buyer->businessProfile->company_name ?? $order->buyer->name }}
                        @endif
                    </td>
                    <td>₹{{ number_format($order->total_amount, 2) }}</td>
                    <td>
                        <span class="badge bg-{{ $order->order_status === 'delivered' ? 'success' : ($order->order_status === 'cancelled' ? 'danger' : 'warning') }}">
                            {{ ucfirst($order->order_status) }}
                        </span>
                    </td>
                    <td>
                        <span class="badge bg-{{ $order->payment_status === 'paid' ? 'success' : 'warning' }}">
                            {{ ucfirst($order->payment_status) }}
                        </span>
                    </td>
                    <td>{{ $order->created_at->format('M d, Y') }}</td>
                    <td>
                        <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-primary">View</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-3">
        {{ $orders->links() }}
    </div>
@else
    <div class="alert alert-info">
        No orders found.
    </div>
@endif
@endsection

