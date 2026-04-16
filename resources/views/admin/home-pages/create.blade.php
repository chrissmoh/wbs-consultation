@extends('layouts.admin')
@section('title', 'Create Home Page')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.website.home-pages.index') }}">Home Page</a></li>
    <li class="breadcrumb-item active">Create Home Page</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">Create Home Page</h1>
        <p class="text-muted mb-0">Create a new home page version</p>
    </div>
    <div>
        <a href="{{ route('admin.website.home-pages.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back to Home Page
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="card-header-title mb-0">Home Page Content</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.website.home-pages.store') }}" method="POST">
            @csrf
            
            <!-- Hero Section -->
            <div class="mb-4">
                <h6 class="text-primary mb-3">Hero Section</h6>
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="hero_title" class="form-label">Hero Title *</label>
                            <input type="text" class="form-control @error('hero_title') is-invalid @enderror" 
                                   id="hero_title" name="hero_title" value="{{ old('hero_title') }}" required>
                            @error('hero_title')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="hero_button_text" class="form-label">Hero Button Text *</label>
                            <input type="text" class="form-control @error('hero_button_text') is-invalid @enderror" 
                                   id="hero_button_text" name="hero_button_text" value="{{ old('hero_button_text') }}" required>
                            @error('hero_button_text')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="hero_subtitle" class="form-label">Hero Subtitle *</label>
                            <textarea class="form-control @error('hero_subtitle') is-invalid @enderror" 
                                      id="hero_subtitle" name="hero_subtitle" rows="3" required>{{ old('hero_subtitle') }}</textarea>
                            @error('hero_subtitle')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="hero_button_link" class="form-label">Hero Button Link *</label>
                            <input type="text" class="form-control @error('hero_button_link') is-invalid @enderror" 
                                   id="hero_button_link" name="hero_button_link" value="{{ old('hero_button_link') }}" required>
                            @error('hero_button_link')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- About Section -->
            <div class="mb-4">
                <h6 class="text-primary mb-3">About Section</h6>
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="about_section_title" class="form-label">About Section Title *</label>
                            <input type="text" class="form-control @error('about_section_title') is-invalid @enderror" 
                                   id="about_section_title" name="about_section_title" value="{{ old('about_section_title') }}" required>
                            @error('about_section_title')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="about_section_content" class="form-label">About Section Content *</label>
                    <textarea class="form-control @error('about_section_content') is-invalid @enderror" 
                              id="about_section_content" name="about_section_content" rows="4" required>{{ old('about_section_content') }}</textarea>
                    @error('about_section_content')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Services Section -->
            <div class="mb-4">
                <h6 class="text-primary mb-3">Services Section</h6>
                <div class="mb-3">
                    <label for="services_title" class="form-label">Services Title *</label>
                    <input type="text" class="form-control @error('services_title') is-invalid @enderror" 
                           id="services_title" name="services_title" value="{{ old('services_title') }}" required>
                    @error('services_title')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="services_items" class="form-label">Services Items *</label>
                    <textarea class="form-control @error('services_items') is-invalid @enderror" 
                              id="services_items" name="services_items" rows="6" required
                              placeholder="Enter services as JSON array: [{&quot;title&quot;: &quot;Service 1&quot;, &quot;description&quot;: &quot;Description&quot;, &quot;icon&quot;: &quot;bi-graph&quot;}]">{{ old('services_items') }}</textarea>
                    <div class="form-text">Enter services as JSON array with title, description, and icon</div>
                    @error('services_items')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Testimonials Section -->
            <div class="mb-4">
                <h6 class="text-primary mb-3">Testimonials Section</h6>
                <div class="mb-3">
                    <label for="testimonials_title" class="form-label">Testimonials Title *</label>
                    <input type="text" class="form-control @error('testimonials_title') is-invalid @enderror" 
                           id="testimonials_title" name="testimonials_title" value="{{ old('testimonials_title') }}" required>
                    @error('testimonials_title')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="testimonials" class="form-label">Testimonials *</label>
                    <textarea class="form-control @error('testimonials') is-invalid @enderror" 
                              id="testimonials" name="testimonials" rows="6" required
                              placeholder="Enter testimonials as JSON array: [{&quot;name&quot;: &quot;John Doe&quot;, &quot;content&quot;: &quot;Great service!&quot;, &quot;role&quot;: &quot;CEO&quot;}]">{{ old('testimonials') }}</textarea>
                    <div class="form-text">Enter testimonials as JSON array with name, content, and role</div>
                    @error('testimonials')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Statistics Section -->
            <div class="mb-4">
                <h6 class="text-primary mb-3">Statistics Section</h6>
                <div class="mb-3">
                    <label for="stats_title" class="form-label">Statistics Title *</label>
                    <input type="text" class="form-control @error('stats_title') is-invalid @enderror" 
                           id="stats_title" name="stats_title" value="{{ old('stats_title') }}" required>
                    @error('stats_title')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="stats_items" class="form-label">Statistics Items *</label>
                    <textarea class="form-control @error('stats_items') is-invalid @enderror" 
                              id="stats_items" name="stats_items" rows="6" required
                              placeholder="Enter stats as JSON array: [{&quot;number&quot;: &quot;100+&quot;, &quot;label&quot;: &quot;Projects Completed&quot;}]">{{ old('stats_items') }}</textarea>
                    <div class="form-text">Enter statistics as JSON array with number and label</div>
                    @error('stats_items')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- CTA Section -->
            <div class="mb-4">
                <h6 class="text-primary mb-3">Call to Action Section</h6>
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="cta_title" class="form-label">CTA Title *</label>
                            <input type="text" class="form-control @error('cta_title') is-invalid @enderror" 
                                   id="cta_title" name="cta_title" value="{{ old('cta_title') }}" required>
                            @error('cta_title')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="cta_button_text" class="form-label">CTA Button Text *</label>
                            <input type="text" class="form-control @error('cta_button_text') is-invalid @enderror" 
                                   id="cta_button_text" name="cta_button_text" value="{{ old('cta_button_text') }}" required>
                            @error('cta_button_text')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="cta_content" class="form-label">CTA Content *</label>
                            <textarea class="form-control @error('cta_content') is-invalid @enderror" 
                                      id="cta_content" name="cta_content" rows="3" required>{{ old('cta_content') }}</textarea>
                            @error('cta_content')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="cta_button_link" class="form-label">CTA Button Link *</label>
                            <input type="text" class="form-control @error('cta_button_link') is-invalid @enderror" 
                                   id="cta_button_link" name="cta_button_link" value="{{ old('cta_button_link') }}" required>
                            @error('cta_button_link')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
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
                <a href="{{ route('admin.website.home-pages.index') }}" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i> Create Home Page
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
