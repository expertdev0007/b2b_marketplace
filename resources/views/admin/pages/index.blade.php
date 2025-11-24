@extends('layouts.admin')

@section('title', 'Pages')

@section('content')
<div class="admin-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold">Pages</h1>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-secondary">
                <i class="bi bi-download"></i> Export
            </button>
            <a href="{{ route('admin.pages.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Create Page
            </a>
        </div>
    </div>

    <!-- Search -->
    <div class="admin-card mb-4">
        <div class="admin-card-body">
            <form method="GET" action="{{ route('admin.pages.index') }}" class="d-flex gap-2">
                <input type="text" name="search" class="form-control" placeholder="Search" value="{{ request('search') }}">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search"></i>
                </button>
            </form>
            <div class="mt-3">
                <span class="text-muted">{{ $pages->total() }} Results</span>
            </div>
        </div>
    </div>

    <!-- Pages Table -->
    <div class="admin-card">
        <div class="admin-card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Page Title</th>
                            <th>URL Key</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pages as $page)
                            <tr>
                                <td>{{ $page->id }}</td>
                                <td><strong>{{ $page->title }}</strong></td>
                                <td>{{ $page->url_key }}</td>
                                <td>
                                    <span class="badge bg-{{ $page->is_active ? 'success' : 'secondary' }}">
                                        {{ $page->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="#" class="btn btn-sm btn-outline-primary" target="_blank">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.pages.edit', $page) }}" class="btn btn-sm btn-outline-secondary">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form method="POST" action="{{ route('admin.pages.destroy', $page) }}" onsubmit="return confirm('Are you sure?')">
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
                                <td colspan="5" class="text-center py-5">
                                    <i class="bi bi-inbox" style="font-size: 3rem; color: #9ca3af;"></i>
                                    <p class="text-muted mt-3">No pages found</p>
                                    <a href="{{ route('admin.pages.create') }}" class="btn btn-primary mt-2">
                                        <i class="bi bi-plus-circle"></i> Create Page
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($pages->hasPages())
                <div class="mt-4">
                    {{ $pages->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

