@extends('layouts.admin')

@section('title', 'Locales')

@section('content')
<div class="admin-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold">Locales</h1>
        <a href="{{ route('admin.settings.locales.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Create Locale
        </a>
    </div>

    <!-- Search -->
    <div class="admin-card mb-4">
        <div class="admin-card-body">
            <form method="GET" action="{{ route('admin.settings.locales.index') }}" class="d-flex gap-2">
                <input type="text" name="search" class="form-control" placeholder="Search" value="{{ request('search') }}">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search"></i>
                </button>
            </form>
            <div class="mt-3">
                <span class="text-muted">{{ $locales->total() }} Results</span>
            </div>
        </div>
    </div>

    <!-- Locales Table -->
    <div class="admin-card">
        <div class="admin-card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Code</th>
                            <th>Name</th>
                            <th>Direction</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($locales as $locale)
                            <tr>
                                <td>{{ $locale->id }}</td>
                                <td><strong>{{ $locale->code }}</strong></td>
                                <td>{{ $locale->name }}</td>
                                <td>{{ $locale->direction }}</td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('admin.settings.locales.edit', $locale) }}" class="btn btn-sm btn-outline-secondary">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form method="POST" action="{{ route('admin.settings.locales.destroy', $locale) }}" onsubmit="return confirm('Are you sure?')">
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
                                    <p class="text-muted mt-3">No locales found</p>
                                    <a href="{{ route('admin.settings.locales.create') }}" class="btn btn-primary mt-2">
                                        <i class="bi bi-plus-circle"></i> Create Locale
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($locales->hasPages())
                <div class="mt-4">
                    {{ $locales->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

