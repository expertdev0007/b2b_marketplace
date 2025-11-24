@extends('layouts.app')

@section('title', 'Shopping Cart')

@section('content')
<div class="container my-5">
    <h1 class="fw-bold mb-4"><i class="bi bi-cart"></i> Shopping Cart</h1>

    @if($cartItems->count() > 0)
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Total</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cartItems as $item)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div style="width: 60px; height: 60px; background: #f3f4f6; border-radius: 8px; margin-right: 15px; overflow: hidden;">
                                                @if($item->product->images && count($item->product->images) > 0)
                                                    <img src="{{ asset('storage/' . $item->product->images[0]) }}" style="width: 100%; height: 100%; object-fit: cover;">
                                                @else
                                                    <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80" 
                                                         style="width: 100%; height: 100%; object-fit: cover; opacity: 0.7;">
                                                @endif
                                            </div>
                                            <div>
                                                <a href="{{ route('products.show', $item->product->slug) }}" class="text-decoration-none fw-bold">
                                                    {{ $item->product->name }}
                                                </a>
                                                <p class="text-muted small mb-0">SKU: {{ $item->product->sku }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="fw-bold">₹{{ number_format($item->price, 2) }}</td>
                                    <td>
                                        <form action="{{ route('cart.update', $item) }}" method="POST" class="d-flex gap-2">
                                            @csrf
                                            @method('PUT')
                                            <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" class="form-control" style="width: 80px;">
                                            <button type="submit" class="btn btn-sm btn-primary">
                                                <i class="bi bi-arrow-repeat"></i>
                                            </button>
                                        </form>
                                    </td>
                                    <td class="fw-bold text-primary">₹{{ number_format($item->total, 2) }}</td>
                                    <td>
                                        <form action="{{ route('cart.destroy', $item) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-end">Subtotal:</th>
                                <th class="text-primary">₹{{ number_format($subtotal, 2) }}</th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-between mt-4">
            <a href="{{ route('products.index') }}" class="btn btn-outline-primary">
                <i class="bi bi-arrow-left"></i> Continue Shopping
            </a>
            <a href="{{ route('orders.checkout') }}" class="btn btn-primary btn-lg">
                <i class="bi bi-credit-card"></i> Proceed to Checkout
            </a>
        </div>
    @else
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="bi bi-cart-x" style="font-size: 5rem; color: #9ca3af;"></i>
                <h4 class="mt-3">Your cart is empty</h4>
                <p class="text-muted">Start adding products to your cart!</p>
                <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg mt-3">
                    <i class="bi bi-shop"></i> Browse Products
                </a>
            </div>
        </div>
    @endif
</div>
@endsection

