@extends('layouts.admin')
@section('title', 'Create About Page')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.website.about-pages.index') }}">About Page</a></li>
    <li class="breadcrumb-item active">Create About Page</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">Create About Page</h1>
        <p class="text-muted mb-0">Create a new about page version</p>
    </div>
    <div>
        <a href="{{ route('admin.website.about-pages.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back to About Page
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="card-header-title mb-0">About Page Content</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.website.about-pages.store') }}" method="POST">
            @csrf
            
            <!-- Page Information -->
            <div class="mb-4">
                <h6 class="text-primary mb-3">Page Information</h6>
                <div class="mb-3">
                    <label for="page_title" class="form-label">Page Title *</label>
                    <input type="text" class="form-control @error('page_title') is-invalid @enderror" 
                           id="page_title" name="page_title" value="{{ old('page_title') }}" required>
                    @error('page_title')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Hero Section -->
            <div class="mb-4">
                <h6 class="text-primary mb-3">Hero Section</h6>
                <div class="mb-3">
                    <label for="hero_title" class="form-label">Hero Title *</label>
                    <input type="text" class="form-control @error('hero_title') is-invalid @enderror" 
                           id="hero_title" name="hero_title" value="{{ old('hero_title') }}" required>
                    @error('hero_title')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="hero_content" class="form-label">Hero Content *</label>
                    <textarea class="form-control @error('hero_content') is-invalid @enderror" 
                              id="hero_content" name="hero_content" rows="4" required>{{ old('hero_content') }}</textarea>
                    @error('hero_content')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Mission Section -->
            <div class="mb-4">
                <h6 class="text-primary mb-3">Mission Section</h6>
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="mission_title" class="form-label">Mission Title *</label>
                            <input type="text" class="form-control @error('mission_title') is-invalid @enderror" 
                                   id="mission_title" name="mission_title" value="{{ old('mission_title') }}" required>
                            @error('mission_title')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="mission_content" class="form-label">Mission Content *</label>
                    <textarea class="form-control @error('mission_content') is-invalid @enderror" 
                              id="mission_content" name="mission_content" rows="4" required>{{ old('mission_content') }}</textarea>
                    @error('mission_content')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Vision Section -->
            <div class="mb-4">
                <h6 class="text-primary mb-3">Vision Section</h6>
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="vision_title" class="form-label">Vision Title *</label>
                            <input type="text" class="form-control @error('vision_title') is-invalid @enderror" 
                                   id="vision_title" name="vision_title" value="{{ old('vision_title') }}" required>
                            @error('vision_title')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="vision_content" class="form-label">Vision Content *</label>
                    <textarea class="form-control @error('vision_content') is-invalid @enderror" 
                              id="vision_content" name="vision_content" rows="4" required>{{ old('vision_content') }}</textarea>
                    @error('vision_content')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Team Section -->
            <div class="mb-4">
                <h6 class="text-primary mb-3">Team Section</h6>
                <div class="mb-3">
                    <label for="team_title" class="form-label">Team Title *</label>
                    <input type="text" class="form-control @error('team_title') is-invalid @enderror" 
                           id="team_title" name="team_title" value="{{ old('team_title') }}" required>
                    @error('team_title')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="team_members" class="form-label">Team Members *</label>
                    <textarea class="form-control @error('team_members') is-invalid @enderror" 
                              id="team_members" name="team_members" rows="6" required
                              placeholder="Enter team members as JSON array: [{&quot;name&quot;: &quot;John Doe&quot;, &quot;role&quot;: &quot;CEO&quot;, &quot;bio&quot;: &quot;Bio text&quot;, &quot;image&quot;: &quot;image_url&quot;}]">{{ old('team_members') }}</textarea>
                    <div class="form-text">Enter team members as JSON array with name, role, bio, and image</div>
                    @error('team_members')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- History Section -->
            <div class="mb-4">
                <h6 class="text-primary mb-3">History Section</h6>
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="history_title" class="form-label">History Title *</label>
                            <input type="text" class="form-control @error('history_title') is-invalid @enderror" 
                                   id="history_title" name="history_title" value="{{ old('history_title') }}" required>
                            @error('history_title')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="history_content" class="form-label">History Content *</label>
                    <textarea class="form-control @error('history_content') is-invalid @enderror" 
                              id="history_content" name="history_content" rows="4" required>{{ old('history_content') }}</textarea>
                    @error('history_content')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="key_milestones" class="form-label">Key Milestones *</label>
                    <textarea class="form-control @error('key_milestones') is-invalid @enderror" 
                              id="key_milestones" name="key_milestones" rows="6" required
                              placeholder="Enter milestones as JSON array: [{&quot;year&quot;: &quot;2020&quot;, &quot;title&quot;: &quot;Company Founded&quot;, &quot;description&quot;: &quot;Description&quot;}]">{{ old('key_milestones') }}</textarea>
                    <div class="form-text">Enter key milestones as JSON array with year, title, and description</div>
                    @error('key_milestones')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Status -->
            <div class="mb-4">
                <h6 class="text-primary mb-3">Status</h6>
                <div class="form-check">
                    <input class="form-check-input @error('is_active') is-invalid @enderror" 
                           type="checkbox" id="is_active" name="is_active" value="1" checked>
                    <label class="form-check-label" for="is_active">
                        Active (Visible on website)
                    </label>
                    @error('is_active')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('admin.website.about-pages.index') }}" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i> Create About Page
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
