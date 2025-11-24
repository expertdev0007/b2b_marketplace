@extends('layouts.admin')

@section('title', 'Products Report')

@section('content')
<div class="admin-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold">Top Selling Products</h1>
        <div class="d-flex gap-2">
            <input type="date" class="form-control" value="{{ $startDate }}" style="width: 150px;">
            <input type="date" class="form-control" value="{{ $endDate }}" style="width: 150px;">
        </div>
    </div>

    <div class="admin-card">
        <div class="admin-card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Total Sold</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($topProducts as $product)
                            <tr>
                                <td>{{ $product->name }}</td>
                                <td>{{ $product->total_sold ?? 0 }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="text-center text-muted">No data available</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

