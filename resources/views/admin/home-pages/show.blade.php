@extends('layouts.admin')
@section('title', 'Home Page Details')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.website.home-pages.index') }}">Home Page</a></li>
    <li class="breadcrumb-item active">Home Page Details</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">Home Page Details</h1>
        <p class="text-muted mb-0">Home page content and management</p>
    </div>
    <div>
        <a href="{{ route('admin.website.home-pages.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back to Home Page
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <!-- Hero Section -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-header-title mb-0">
                    <i class="bi bi-house me-2"></i>Hero Section
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Hero Title</label>
                            <p class="form-control-plaintext">{{ $homePage->hero_title }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Hero Button Text</label>
                            <p class="form-control-plaintext">{{ $homePage->hero_button_text }}</p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Hero Subtitle</label>
                            <div class="bg-light p-3 rounded">{{ $homePage->hero_subtitle }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Hero Button Link</label>
                            <p class="form-control-plaintext">{{ $homePage->hero_button_link }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- About Section -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-header-title mb-0">
                    <i class="bi bi-info-circle me-2"></i>About Section
                </h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">About Section Title</label>
                    <p class="form-control-plaintext">{{ $homePage->about_section_title }}</p>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">About Section Content</label>
                    <div class="bg-light p-3 rounded" style="white-space: pre-wrap;">{{ $homePage->about_section_content }}</div>
                </div>
            </div>
        </div>

        <!-- Services Section -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-header-title mb-0">
                    <i class="bi bi-gear me-2"></i>Services Section
                </h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Services Title</label>
                    <p class="form-control-plaintext">{{ $homePage->services_title }}</p>
                </div>
                @if($homePage->services_items)
                <div class="mb-3">
                    <label class="form-label fw-semibold">Services Items</label>
                    <div class="row">
                        @foreach($homePage->services_items as $service)
                        <div class="col-md-6 mb-3">
                            <div class="border rounded p-3">
                                <h6 class="fw-semibold">{{ $service['title'] ?? 'Service Title' }}</h6>
                                <p class="text-muted mb-0">{{ $service['description'] ?? 'Service description' }}</p>
                                @if(isset($service['icon']))
                                <small class="text-muted">Icon: {{ $service['icon'] }}</small>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- Testimonials Section -->
        @if($homePage->testimonials)
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-header-title mb-0">
                    <i class="bi bi-chat-quote me-2"></i>Testimonials Section
                </h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Testimonials Title</label>
                    <p class="form-control-plaintext">{{ $homePage->testimonials_title }}</p>
                </div>
                <div class="row">
                    @foreach($homePage->testimonials as $testimonial)
                    <div class="col-md-6 mb-3">
                        <div class="border rounded p-3">
                            <p class="fst-italic mb-2">{{ $testimonial['content'] ?? 'Testimonial content' }}</p>
                            <div class="d-flex align-items-center">
                                <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2">
                                    {{ substr($testimonial['name'] ?? 'A', 0, 1) }}
                                </div>
                                <div>
                                    <div class="fw-semibold">{{ $testimonial['name'] ?? 'Name' }}</div>
                                    <small class="text-muted">{{ $testimonial['role'] ?? 'Role' }}</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        <!-- Statistics Section -->
        @if($homePage->stats_items)
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-header-title mb-0">
                    <i class="bi bi-bar-chart me-2"></i>Statistics Section
                </h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Statistics Title</label>
                    <p class="form-control-plaintext">{{ $homePage->stats_title }}</p>
                </div>
                <div class="row">
                    @foreach($homePage->stats_items as $stat)
                    <div class="col-md-3 text-center mb-3">
                        <div class="border rounded p-3">
                            <h3 class="text-primary fw-bold">{{ $stat['number'] ?? '0' }}</h3>
                            <p class="text-muted mb-0">{{ $stat['label'] ?? 'Label' }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        <!-- CTA Section -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-header-title mb-0">
                    <i class="bi bi-megaphone me-2"></i>Call to Action Section
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">CTA Title</label>
                            <p class="form-control-plaintext">{{ $homePage->cta_title }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">CTA Button Text</label>
                            <p class="form-control-plaintext">{{ $homePage->cta_button_text }}</p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">CTA Content</label>
                            <div class="bg-light p-3 rounded">{{ $homePage->cta_content }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">CTA Button Link</label>
                            <p class="form-control-plaintext">{{ $homePage->cta_button_link }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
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
                        @if($homePage->is_active)
                        <span class="badge bg-success">Active</span>
                        @else
                        <span class="badge bg-secondary">Inactive</span>
                        @endif
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Created</label>
                    <div>
                        <div>{{ $homePage->created_at->format('M j, Y g:i A') }}</div>
                        <small class="text-muted">{{ $homePage->created_at->diffForHumans() }}</small>
                    </div>
                </div>

                @if($homePage->updated_at->gt($homePage->created_at))
                <div class="mb-3">
                    <label class="form-label fw-semibold">Last Updated</label>
                    <div>
                        <div>{{ $homePage->updated_at->format('M j, Y g:i A') }}</div>
                        <small class="text-muted">{{ $homePage->updated_at->diffForHumans() }}</small>
                    </div>
                </div>
                @endif

                <div class="d-grid gap-2">
                    <a href="{{ route('admin.website.home-pages.edit', $homePage) }}" class="btn btn-primary">
                        <i class="bi bi-pencil me-1"></i> Edit Home Page
                    </a>
                    
                    <form action="{{ route('admin.website.home-pages.destroy', $homePage) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this home page version?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger w-100">
                            <i class="bi bi-trash me-1"></i> Delete Home Page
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
                    <label class="form-label fw-semibold">Services Items</label>
                    <p class="form-control-plaintext">{{ count($homePage->services_items ?? []) }}</p>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-semibold">Testimonials</label>
                    <p class="form-control-plaintext">{{ count($homePage->testimonials ?? []) }}</p>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-semibold">Statistics Items</label>
                    <p class="form-control-plaintext">{{ count($homePage->stats_items ?? []) }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
