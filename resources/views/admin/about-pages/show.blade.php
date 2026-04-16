@extends('layouts.admin')
@section('title', 'About Page Details')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.website.about-pages.index') }}">About Page</a></li>
    <li class="breadcrumb-item active">About Page Details</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">About Page Details</h1>
        <p class="text-muted mb-0">About page content and management</p>
    </div>
    <div>
        <a href="{{ route('admin.website.about-pages.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back to About Page
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <!-- Page Information -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-header-title mb-0">
                    <i class="bi bi-building me-2"></i>Page Information
                </h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Page Title</label>
                    <p class="form-control-plaintext">{{ $aboutPage->page_title }}</p>
                </div>
            </div>
        </div>

        <!-- Hero Section -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-header-title mb-0">
                    <i class="bi bi-house me-2"></i>Hero Section
                </h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Hero Title</label>
                    <p class="form-control-plaintext">{{ $aboutPage->hero_title }}</p>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Hero Content</label>
                    <div class="bg-light p-3 rounded" style="white-space: pre-wrap;">{{ $aboutPage->hero_content }}</div>
                </div>
            </div>
        </div>

        <!-- Mission Section -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-header-title mb-0">
                    <i class="bi bi-bullseye me-2"></i>Mission Section
                </h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Mission Title</label>
                    <p class="form-control-plaintext">{{ $aboutPage->mission_title }}</p>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Mission Content</label>
                    <div class="bg-light p-3 rounded" style="white-space: pre-wrap;">{{ $aboutPage->mission_content }}</div>
                </div>
            </div>
        </div>

        <!-- Vision Section -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-header-title mb-0">
                    <i class="bi bi-eye me-2"></i>Vision Section
                </h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Vision Title</label>
                    <p class="form-control-plaintext">{{ $aboutPage->vision_title }}</p>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Vision Content</label>
                    <div class="bg-light p-3 rounded" style="white-space: pre-wrap;">{{ $aboutPage->vision_content }}</div>
                </div>
            </div>
        </div>

        <!-- Team Section -->
        @if($aboutPage->team_members)
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-header-title mb-0">
                    <i class="bi bi-people me-2"></i>Team Section
                </h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Team Title</label>
                    <p class="form-control-plaintext">{{ $aboutPage->team_title }}</p>
                </div>
                <div class="row">
                    @foreach($aboutPage->team_members as $member)
                    <div class="col-md-6 mb-3">
                        <div class="border rounded p-3">
                            <div class="d-flex align-items-center mb-2">
                                @if(isset($member['image']))
                                <img src="{{ $member['image'] }}" alt="{{ $member['name'] }}" 
                                     class="rounded-circle me-2" style="width: 50px; height: 50px; object-fit: cover;">
                                @else
                                <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2">
                                    {{ substr($member['name'] ?? 'A', 0, 1) }}
                                </div>
                                @endif
                                <div>
                                    <div class="fw-semibold">{{ $member['name'] ?? 'Name' }}</div>
                                    <small class="text-muted">{{ $member['role'] ?? 'Role' }}</small>
                                </div>
                            </div>
                            <p class="text-muted mb-0">{{ $member['bio'] ?? 'Bio text' }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        <!-- History Section -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-header-title mb-0">
                    <i class="bi bi-clock-history me-2"></i>History Section
                </h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">History Title</label>
                    <p class="form-control-plaintext">{{ $aboutPage->history_title }}</p>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">History Content</label>
                    <div class="bg-light p-3 rounded" style="white-space: pre-wrap;">{{ $aboutPage->history_content }}</div>
                </div>
            </div>
        </div>

        <!-- Key Milestones -->
        @if($aboutPage->key_milestones)
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-header-title mb-0">
                    <i class="bi bi-flag me-2"></i>Key Milestones
                </h5>
            </div>
            <div class="card-body">
                <div class="timeline">
                    @foreach($aboutPage->key_milestones as $milestone)
                    <div class="timeline-item">
                        <div class="timeline-marker bg-primary"></div>
                        <div class="timeline-content">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="fw-semibold">{{ $milestone['title'] ?? 'Milestone Title' }}</h6>
                                    <p class="text-muted mb-0">{{ $milestone['description'] ?? 'Milestone description' }}</p>
                                </div>
                                <span class="badge bg-primary">{{ $milestone['year'] ?? 'Year' }}</span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
    </div>

    <div class="col-lg-4">
        <!-- Page Status -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-header-title mb-0">
                    <i class="bi bi-gear me-2"></i>Page Management
                </h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Current Status</label>
                    <div>
                        @if($aboutPage->is_active)
                        <span class="badge bg-success">Active</span>
                        @else
                        <span class="badge bg-secondary">Inactive</span>
                        @endif
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Created</label>
                    <div>
                        <div>{{ $aboutPage->created_at->format('M j, Y g:i A') }}</div>
                        <small class="text-muted">{{ $aboutPage->created_at->diffForHumans() }}</small>
                    </div>
                </div>

                @if($aboutPage->updated_at->gt($aboutPage->created_at))
                <div class="mb-3">
                    <label class="form-label fw-semibold">Last Updated</label>
                    <div>
                        <div>{{ $aboutPage->updated_at->format('M j, Y g:i A') }}</div>
                        <small class="text-muted">{{ $aboutPage->updated_at->diffForHumans() }}</small>
                    </div>
                </div>
                @endif

                <div class="d-grid gap-2">
                    <a href="{{ route('admin.website.about-pages.edit', $aboutPage) }}" class="btn btn-primary">
                        <i class="bi bi-pencil me-1"></i> Edit About Page
                    </a>
                    
                    <form action="{{ route('admin.website.about-pages.destroy', $aboutPage) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this about page version?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger w-100">
                            <i class="bi bi-trash me-1"></i> Delete About Page
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-header-title mb-0">
                    <i class="bi bi-info-circle me-2"></i>Page Statistics
                </h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Sections Count</label>
                    <p class="form-control-plaintext">6 sections configured</p>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-semibold">Team Members</label>
                    <p class="form-control-plaintext">{{ count($aboutPage->team_members ?? []) }}</p>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-semibold">Key Milestones</label>
                    <p class="form-control-plaintext">{{ count($aboutPage->key_milestones ?? []) }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.timeline {
    position: relative;
    padding-left: 20px;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 8px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #e9ecef;
}

.timeline-item {
    position: relative;
    margin-bottom: 20px;
}

.timeline-marker {
    position: absolute;
    left: -12px;
    top: 0;
    width: 16px;
    height: 16px;
    border-radius: 50%;
    border: 2px solid #fff;
}

.timeline-content {
    margin-left: 10px;
}
</style>
@endsection
