@extends('layouts.app')

@section('title', 'Products - B2B Marketplace')

@section('content')
<div class="container my-5">
    <div class="row mb-4">
        <div class="col-md-12">
            <h1 class="fw-bold">Products</h1>
            <p class="text-muted">Browse our extensive catalog of business products</p>
        </div>
    </div>

    <div class="row">
        <div class="col-md-3">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <i class="bi bi-funnel"></i> Filters
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('products.index') }}">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Search</label>
                            <input type="text" name="search" class="form-control search-box" value="{{ request('search') }}" placeholder="Search products...">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Category</label>
                            <select name="category" class="form-select">
                                <option value="">All Categories</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search"></i> Apply Filters
                        </button>
                        @if(request()->has('search') || request()->has('category'))
                            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary w-100 mt-2">
                                <i class="bi bi-x-circle"></i> Clear Filters
                            </a>
                        @endif
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-9">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <p class="mb-0 text-muted">Showing {{ $products->firstItem() ?? 0 }}-{{ $products->lastItem() ?? 0 }} of {{ $products->total() }} products</p>
            </div>
            <div class="row g-4">
                @forelse($products as $product)
                    <div class="col-md-4">
                        <div class="card product-card h-100">
                            <div style="height: 250px; overflow: hidden; background: #f3f4f6;">
                                @if($product->images && count($product->images) > 0)
                                    <img src="{{ asset('storage/' . $product->images[0]) }}" class="card-img-top" alt="{{ $product->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                                @else
                                    <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" 
                                         class="card-img-top" 
                                         alt="{{ $product->name }}" 
                                         style="width: 100%; height: 100%; object-fit: cover; opacity: 0.7;">
                                @endif
                            </div>
                            <div class="card-body">
                                <h6 class="card-title fw-bold">{{ Str::limit($product->name, 50) }}</h6>
                                <p class="text-muted small mb-2">{{ Str::limit($product->description, 80) }}</p>
                                <div class="mb-2">
                                    <span class="text-primary fw-bold fs-5">₹{{ number_format($product->price, 2) }}</span>
                                    @if($product->compare_price)
                                        <small class="text-muted"><del>₹{{ number_format($product->compare_price, 2) }}</del></small>
                                    @endif
                                </div>
                                <p class="text-muted small mb-3">
                                    <i class="bi bi-box"></i> MOQ: {{ $product->min_order_quantity }} {{ $product->unit }}
                                    @if($product->stock_quantity > 0)
                                        <span class="badge bg-success ms-2">In Stock</span>
                                    @else
                                        <span class="badge bg-danger ms-2">Out of Stock</span>
                                    @endif
                                </p>
                                <a href="{{ route('products.show', $product->slug) }}" class="btn btn-primary w-100">
                                    <i class="bi bi-eye"></i> View Details
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body text-center py-5">
                                <i class="bi bi-inbox" style="font-size: 4rem; color: #9ca3af;"></i>
                                <h5 class="mt-3">No products found</h5>
                                <p class="text-muted">Try adjusting your search or filters</p>
                            </div>
                        </div>
                    </div>
                @endforelse
            </div>
            <div class="mt-4">
                {{ $products->links() }}
            </div>
        </div>
    </div>
</div>
@endsection



