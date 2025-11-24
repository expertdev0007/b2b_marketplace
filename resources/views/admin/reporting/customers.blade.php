@extends('layouts.admin')

@section('title', 'Customers Report')

@section('content')
<div class="admin-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold">Customers</h1>
        <div class="d-flex gap-2">
            <input type="date" class="form-control" value="{{ $startDate }}" style="width: 150px;">
            <input type="date" class="form-control" value="{{ $endDate }}" style="width: 150px;">
        </div>
    </div>

    <div class="admin-card">
        <div class="admin-card-body">
            <h5>Total Customers</h5>
            <h2 class="text-primary">{{ $totalCustomers }}</h2>
        </div>
    </div>
</div>
@endsection

