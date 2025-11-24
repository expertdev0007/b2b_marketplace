@extends('layouts.admin')

@section('title', 'Edit Locale')

@section('content')
<div class="admin-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold">Edit Locale</h1>
        <a href="{{ route('admin.settings.locales.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>

    <div class="admin-card">
        <div class="admin-card-body">
            <form method="POST" action="{{ route('admin.settings.locales.update', $locale) }}">
                @csrf
                @method('PUT')
                
                <div class="mb-3">
                    <label class="form-label">Code *</label>
                    <input type="text" name="code" class="form-control @error('code') is-invalid @enderror" value="{{ old('code', $locale->code) }}" required maxlength="10">
                    @error('code')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Name *</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $locale->name) }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Direction *</label>
                    <select name="direction" class="form-select @error('direction') is-invalid @enderror" required>
                        <option value="LTR" {{ old('direction', $locale->direction) === 'LTR' ? 'selected' : '' }}>LTR (Left to Right)</option>
                        <option value="RTL" {{ old('direction', $locale->direction) === 'RTL' ? 'selected' : '' }}>RTL (Right to Left)</option>
                    </select>
                    @error('direction')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle"></i> Update Locale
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

