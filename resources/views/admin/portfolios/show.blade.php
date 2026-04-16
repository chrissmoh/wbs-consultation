@extends('layouts.admin')
@section('title', 'Portfolio Item Details')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.website.portfolios.index') }}">Portfolio</a></li>
    <li class="breadcrumb-item active">Portfolio Item Details</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">{{ $portfolio->title }}</h1>
        <p class="text-muted mb-0">Portfolio project details and management</p>
    </div>
    <div>
        <a href="{{ route('admin.website.portfolios.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back to Portfolio
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <!-- Project Information -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-header-title mb-0">
                    <i class="bi bi-briefcase me-2"></i>Project Information
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Title</label>
                            <p class="form-control-plaintext">{{ $portfolio->title }}</p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Slug</label>
                            <p class="form-control-plaintext">{{ $portfolio->slug }}</p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Category</label>
                            <p class="form-control-plaintext">
                                <span class="badge badge-{{ $portfolio->category == 'research' ? 'primary' : ($portfolio->category == 'consulting' ? 'success' : ($portfolio->category == 'training' ? 'info' : 'warning')) }}">
                                    {{ ucfirst($portfolio->category) }}
                                </span>
                            </p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Client</label>
                            <p class="form-control-plaintext">{{ $portfolio->client_name }}</p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Project Date</label>
                            <p class="form-control-plaintext">{{ $portfolio->project_date }}</p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Sort Order</label>
                            <p class="form-control-plaintext">{{ $portfolio->sort_order }}</p>
                        </div>
                    </div>
                </div>
                
                @if($portfolio->project_url)
                <div class="mb-3">
                    <label class="form-label fw-semibold">Project URL</label>
                    <p class="form-control-plaintext">
                        <a href="{{ $portfolio->project_url }}" target="_blank" rel="noopener noreferrer">
                            {{ $portfolio->project_url }}
                        </a>
                    </p>
                </div>
                @endif
                
                <div class="mb-3">
                    <label class="form-label fw-semibold">Description</label>
                    <div class="bg-light p-3 rounded">{{ $portfolio->description }}</div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-semibold">Content</label>
                    <div class="bg-light p-3 rounded" style="white-space: pre-wrap;">{{ $portfolio->content }}</div>
                </div>
            </div>
        </div>

        <!-- Technologies -->
        @if($portfolio->technologies)
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-header-title mb-0">
                    <i class="bi bi-gear me-2"></i>Technologies Used
                </h5>
            </div>
            <div class="card-body">
                <div class="d-flex flex-wrap gap-2">
                    @foreach($portfolio->technologies as $technology)
                    <span class="badge bg-light text-dark">{{ $technology }}</span>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        <!-- Project Images -->
        @if($portfolio->images && count($portfolio->images) > 0)
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-header-title mb-0">
                    <i class="bi bi-images me-2"></i>Project Images
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($portfolio->images as $index => $image)
                    <div class="col-md-4 mb-3">
                        <img src="{{ $image }}" alt="Project image {{ $index + 1 }}" 
                             class="img-fluid rounded" style="height: 200px; width: 100%; object-fit: cover;">
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
    </div>

    <div class="col-lg-4">
        <!-- Project Status -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-header-title mb-0">
                    <i class="bi bi-gear me-2"></i>Project Management
                </h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Current Status</label>
                    <div>
                        @if($portfolio->is_active)
                        <span class="badge bg-success">Active</span>
                        @else
                        <span class="badge bg-secondary">Inactive</span>
                        @endif
                        @if($portfolio->is_featured)
                        <span class="badge bg-warning">Featured</span>
                        @endif
                    </div>
                </div>

                <div class="d-grid gap-2">
                    <a href="{{ route('admin.website.portfolios.edit', $portfolio) }}" class="btn btn-primary">
                        <i class="bi bi-pencil me-1"></i> Edit Project
                    </a>
                    
                    <form action="{{ route('admin.website.portfolios.destroy', $portfolio) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this portfolio item?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger w-100">
                            <i class="bi bi-trash me-1"></i> Delete Project
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-header-title mb-0">
                    <i class="bi bi-bar-chart me-2"></i>Project Stats
                </h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Category</label>
                    <p class="form-control-plaintext">
                        <span class="badge badge-{{ $portfolio->category == 'research' ? 'primary' : ($portfolio->category == 'consulting' ? 'success' : ($portfolio->category == 'training' ? 'info' : 'warning')) }}">
                            {{ ucfirst($portfolio->category) }}
                        </span>
                    </p>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-semibold">Technologies Count</label>
                    <p class="form-control-plaintext">{{ count($portfolio->technologies ?? []) }}</p>
                </div>
                
                @if($portfolio->images)
                <div class="mb-3">
                    <label class="form-label fw-semibold">Images Count</label>
                    <p class="form-control-plaintext">{{ count($portfolio->images) }}</p>
                </div>
                @endif
                
                <div class="mb-3">
                    <label class="form-label fw-semibold">Sort Order</label>
                    <p class="form-control-plaintext">{{ $portfolio->sort_order }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
