@extends('layouts.app')

@section('title', $product->name . ' - B2B Marketplace')

@section('content')
<div class="container my-5">
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div style="height: 500px; overflow: hidden; background: #f3f4f6;">
                @if($product->images && count($product->images) > 0)
                    <img src="{{ asset('storage/' . $product->images[0]) }}" class="img-fluid" alt="{{ $product->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                @else
                    <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                         class="img-fluid" 
                         alt="{{ $product->name }}" 
                         style="width: 100%; height: 100%; object-fit: cover; opacity: 0.7;">
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <h1 class="fw-bold mb-3">{{ $product->name }}</h1>
        <p class="text-muted mb-3"><i class="bi bi-upc"></i> SKU: {{ $product->sku }}</p>
        
        <div class="mb-4">
            <h2 class="text-primary fw-bold mb-2">₹{{ number_format($product->price, 2) }}</h2>
            @if($product->compare_price)
                <p class="text-muted mb-0"><del>₹{{ number_format($product->compare_price, 2) }}</del></p>
            @endif
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <h6 class="fw-bold mb-3"><i class="bi bi-info-circle"></i> Product Information</h6>
                <div class="row">
                    <div class="col-6 mb-2">
                        <strong>Category:</strong><br>
                        <span class="badge bg-primary">{{ $product->category->name }}</span>
                    </div>
                    <div class="col-6 mb-2">
                        <strong>Seller:</strong><br>
                        {{ $product->seller->businessProfile->company_name ?? $product->seller->name }}
                    </div>
                    <div class="col-6 mb-2">
                        <strong>Stock:</strong><br>
                        @if($product->stock_quantity > 0)
                            <span class="badge bg-success">{{ $product->stock_quantity }} {{ $product->unit }}</span>
                        @else
                            <span class="badge bg-danger">Out of Stock</span>
                        @endif
                    </div>
                    <div class="col-6 mb-2">
                        <strong>Minimum Order:</strong><br>
                        <span class="badge bg-warning">{{ $product->min_order_quantity }} {{ $product->unit }}</span>
                    </div>
                </div>
            </div>
        </div>

        @if($product->pricingTiers->count() > 0)
            <div class="mb-3">
                <h5>Bulk Pricing</h5>
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Quantity</th>
                            <th>Price per Unit</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($product->pricingTiers as $tier)
                            <tr>
                                <td>{{ $tier->min_quantity }}+ @if($tier->max_quantity) - {{ $tier->max_quantity }} @endif</td>
                                <td>₹{{ number_format($tier->price, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        @if($product->isInStock())
            <div class="card mb-4">
                <div class="card-body">
                    <h6 class="fw-bold mb-3"><i class="bi bi-cart-plus"></i> Add to Cart</h6>
                    <div class="row">
                        <div class="col-md-5 mb-2">
                            <label class="form-label">Quantity</label>
                            <div class="d-flex align-items-center gap-2">
                                <button class="btn btn-outline-secondary" type="button" onclick="decreaseQty()">-</button>
                                <input type="number" id="productQuantity" class="form-control text-center" value="{{ $product->min_order_quantity }}" min="{{ $product->min_order_quantity }}" readonly>
                                <button class="btn btn-outline-secondary" type="button" onclick="increaseQty()">+</button>
                            </div>
                        </div>
                        <div class="col-md-7 mb-2">
                            <label class="form-label">&nbsp;</label>
                            <button type="button" class="btn btn-primary w-100" onclick="addToCartAjax({{ $product->id }})">
                                <i class="bi bi-cart-plus"></i> Add to Cart
                            </button>
                        </div>
                    </div>
                    <div class="mt-2">
                        <button type="button" class="btn btn-success w-100" onclick="buyNow({{ $product->id }})">
                            <i class="bi bi-bag-check"></i> Buy Now
                        </button>
                    </div>
                </div>
            </div>
        @else
            <div class="alert alert-warning">
                <i class="bi bi-exclamation-triangle"></i> This product is currently out of stock.
            </div>
        @endif

        @if($product->rating > 0)
            <div class="mb-3">
                <p><strong>Rating:</strong> {{ number_format($product->rating, 1) }} / 5.0 ({{ $product->review_count }} reviews)</p>
            </div>
        @endif
    </div>
</div>

<div class="row mt-5">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-file-text"></i> Description</h5>
            </div>
            <div class="card-body">
                <p>{{ $product->description }}</p>
            </div>
        </div>
    </div>
</div>

@if($product->specifications)
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-list-check"></i> Specifications</h5>
                </div>
                <div class="card-body">
                    <table class="table table-hover">
                        <tbody>
                            @foreach($product->specifications as $key => $value)
                                <tr>
                                    <th style="width: 30%;">{{ $key }}</th>
                                    <td>{{ $value }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endif

@if($product->reviews->count() > 0)
    <div class="row mt-4">
        <div class="col-12">
            <h3>Reviews</h3>
            @foreach($product->reviews->where('is_approved', true) as $review)
                <div class="card mb-2">
                    <div class="card-body">
                        <h6>{{ $review->user->name }}</h6>
                        <p>Rating: {{ $review->rating }}/5</p>
                        <p>{{ $review->comment }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif

@if($relatedProducts->count() > 0)
    <div class="row mt-5">
        <div class="col-12">
            <h3 class="fw-bold mb-4"><i class="bi bi-grid"></i> Related Products</h3>
            <div class="row g-4">
                @foreach($relatedProducts as $related)
                    <div class="col-md-3">
                        <div class="card product-card h-100">
                            <div style="height: 200px; overflow: hidden; background: #f3f4f6;">
                                @if($related->images && count($related->images) > 0)
                                    <img src="{{ asset('storage/' . $related->images[0]) }}" class="card-img-top" alt="{{ $related->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                                @else
                                    <div class="d-flex align-items-center justify-content-center h-100">
                                        <i class="bi bi-image" style="font-size: 3rem; color: #9ca3af;"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="card-body">
                                <h6 class="card-title">{{ Str::limit($related->name, 40) }}</h6>
                                <p class="text-primary fw-bold mb-2">₹{{ number_format($related->price, 2) }}</p>
                                <a href="{{ route('products.show', $related->slug) }}" class="btn btn-primary btn-sm w-100">
                                    <i class="bi bi-eye"></i> View Details
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endif
</div>

@push('scripts')
<script>
    function increaseQty() {
        let qtyInput = document.getElementById('productQuantity');
        let currentQty = parseInt(qtyInput.value);
        qtyInput.value = currentQty + 1;
    }
    
    function decreaseQty() {
        let qtyInput = document.getElementById('productQuantity');
        let currentQty = parseInt(qtyInput.value);
        let minQty = parseInt(qtyInput.getAttribute('min'));
        if (currentQty > minQty) {
            qtyInput.value = currentQty - 1;
        }
    }
    
    function addToCartAjax(productId) {
        let quantity = parseInt(document.getElementById('productQuantity').value);
        
        fetch('{{ route("cart.store") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({
                product_id: productId,
                quantity: quantity
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Trigger custom event to open cart
                document.dispatchEvent(new CustomEvent('cartItemAdded'));
                showNotification('Product added to cart!', 'success');
            } else {
                showNotification(data.message || 'Error adding product to cart', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Error adding product to cart', 'error');
        });
    }
    
    function buyNow(productId) {
        let quantity = parseInt(document.getElementById('productQuantity').value);
        window.location.href = '{{ route("orders.checkout") }}?product_id=' + productId + '&quantity=' + quantity;
    }
    
    function showNotification(message, type) {
        const notification = document.createElement('div');
        notification.className = `alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show position-fixed`;
        notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
        notification.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.remove();
        }, 3000);
    }
</script>
@endpush
@endsection

