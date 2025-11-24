@extends('layouts.admin')

@section('title', 'Create Locale')

@section('content')
<div class="admin-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold">Create Locale</h1>
        <a href="{{ route('admin.settings.locales.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>

    <div class="admin-card">
        <div class="admin-card-body">
            <form method="POST" action="{{ route('admin.settings.locales.store') }}">
                @csrf
                
                <div class="mb-3">
                    <label class="form-label">Code *</label>
                    <input type="text" name="code" class="form-control @error('code') is-invalid @enderror" value="{{ old('code') }}" required maxlength="10">
                    <small class="text-muted">e.g., en, hi, ar</small>
                    @error('code')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Name *</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                    <small class="text-muted">e.g., English, Hindi, Arabic</small>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Direction *</label>
                    <select name="direction" class="form-select @error('direction') is-invalid @enderror" required>
                        <option value="LTR" {{ old('direction') === 'LTR' ? 'selected' : '' }}>LTR (Left to Right)</option>
                        <option value="RTL" {{ old('direction') === 'RTL' ? 'selected' : '' }}>RTL (Right to Left)</option>
                    </select>
                    @error('direction')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle"></i> Create Locale
                    </button>
                    <a href="{{ route('admin.settings.locales.index') }}" class="btn btn-outline-secondary">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

