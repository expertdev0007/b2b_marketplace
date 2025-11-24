@extends('layouts.admin')

@section('title', 'Catalog Rules')

@section('content')
<div class="admin-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <ul class="nav nav-tabs">
                <li class="nav-item">
                    <a class="nav-link active" href="{{ route('admin.marketing.promotions.catalog-rules.index') }}">Catalog Rules</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Cart Rules</a>
                </li>
            </ul>
        </div>
        <a href="{{ route('admin.marketing.promotions.catalog-rules.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Create Catalog Rule
        </a>
    </div>

    <div class="admin-card mb-4">
        <div class="admin-card-body">
            <form method="GET" class="d-flex gap-2">
                <input type="text" name="search" class="form-control" placeholder="Search" value="{{ request('search') }}">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search"></i>
                </button>
            </form>
            <div class="mt-3 d-flex justify-content-between align-items-center">
                <span class="text-muted">{{ $rules->total() }} Results</span>
                <button class="btn btn-outline-secondary">
                    <i class="bi bi-funnel"></i> Filter
                </button>
            </div>
        </div>
    </div>

    <div class="admin-card">
        <div class="admin-card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Start</th>
                            <th>End</th>
                            <th>Status</th>
                            <th>Priority</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rules as $rule)
                            <tr>
                                <td>{{ $rule->id }}</td>
                                <td><strong>{{ $rule->name }}</strong></td>
                                <td>{{ $rule->start_date ? $rule->start_date->format('Y-m-d') : 'N/A' }}</td>
                                <td>{{ $rule->end_date ? $rule->end_date->format('Y-m-d') : 'N/A' }}</td>
                                <td>
                                    <span class="badge bg-{{ $rule->status === 'active' ? 'success' : 'secondary' }}">
                                        {{ ucfirst($rule->status) }}
                                    </span>
                                </td>
                                <td>{{ $rule->priority }}</td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="#" class="btn btn-sm btn-outline-secondary">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form method="POST" action="#" onsubmit="return confirm('Are you sure?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="bi bi-inbox" style="font-size: 3rem; color: #9ca3af;"></i>
                                    <p class="text-muted mt-3">No Records Available</p>
                                    <a href="{{ route('admin.marketing.promotions.catalog-rules.create') }}" class="btn btn-primary mt-2">
                                        <i class="bi bi-plus-circle"></i> Create Catalog Rule
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($rules->hasPages())
                <div class="mt-4">
                    {{ $rules->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

