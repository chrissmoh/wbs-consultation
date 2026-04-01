@extends('layouts.admin')
@section('title', 'Add Research Topic')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.topics.index') }}">Topics</a></li>
    <li class="breadcrumb-item active">Add Topic</li>
@endsection

@section('content')
<div class="page-header"><h1><i class="bi bi-plus-circle me-2"></i>Add Research Topic</h1></div>
<div style="max-width:540px;">
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('admin.topics.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold">Topic Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name') }}" placeholder="e.g. Research Methodology" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Description</label>
                    <textarea name="description" rows="3" class="form-control"
                              placeholder="Brief description of this topic area…">{{ old('description') }}</textarea>
                </div>
                <div class="mb-4">
                    <div class="form-check form-switch">
                        <input type="hidden" name="is_active" value="0">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1"
                               id="isActive" checked>
                        <label class="form-check-label" for="isActive">Active (visible to students)</label>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary fw-semibold px-4">
                        <i class="bi bi-check-circle me-1"></i>Create Topic
                    </button>
                    <a href="{{ route('admin.topics.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
