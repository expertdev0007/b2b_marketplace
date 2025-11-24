@extends('layouts.admin')

@section('title', 'Customers')

@section('content')
<div class="admin-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold">Customers</h1>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-secondary">
                <i class="bi bi-download"></i> Export
            </button>
            <a href="#" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Create Customer
            </a>
        </div>
    </div>

    <!-- Search and Filters -->
    <div class="admin-card mb-4">
        <div class="admin-card-body">
            <form method="GET" action="{{ route('admin.customers.index') }}" class="row align-items-center">
                <div class="col-md-6">
                    <input type="text" name="search" class="form-control" placeholder="Search" value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        <option value="pending_verification" {{ request('status') === 'pending_verification' ? 'selected' : '' }}>Pending</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search"></i> Search
                    </button>
                </div>
            </form>
            <div class="mt-3 d-flex justify-content-between align-items-center">
                <span class="text-muted">{{ $customers->total() }} Results</span>
                <button class="btn btn-outline-secondary">
                    <i class="bi bi-funnel"></i> Filter
                </button>
            </div>
        </div>
    </div>

    <!-- Customers Table -->
    <div class="admin-card">
        <div class="admin-card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Customer Name / Email / Contact Number</th>
                            <th>Status / Gender / Group / Customer ID</th>
                            <th>Revenue / Order Count / Address Count</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($customers as $customer)
                            <tr>
                                <td>
                                    <div><strong>{{ $customer->name }}</strong></div>
                                    <div class="text-muted small">{{ $customer->email }}</div>
                                    <div class="text-muted small">{{ $customer->phone ?? 'N/A' }}</div>
                                </td>
                                <td>
                                    <div>
                                        <span class="badge bg-{{ $customer->status === 'active' ? 'success' : 'secondary' }}">
                                            {{ ucfirst($customer->status) }}
                                        </span>
                                    </div>
                                    <div class="text-muted small mt-1">N/A</div>
                                    <div class="text-muted small">General</div>
                                    <div class="text-muted small">ID: {{ $customer->id }}</div>
                                </td>
                                <td>
                                    <div><strong>₹{{ number_format($customer->revenue ?? 0, 2) }}</strong></div>
                                    <div class="text-muted small">{{ $customer->order_count ?? 0 }} Order(s)</div>
                                    <div class="text-muted small">{{ $customer->address_count ?? 0 }} Address(s)</div>
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('admin.customers.show', $customer) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5">
                                    <i class="bi bi-inbox" style="font-size: 3rem; color: #9ca3af;"></i>
                                    <p class="text-muted mt-3">No customers found</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($customers->hasPages())
                <div class="mt-4">
                    {{ $customers->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

