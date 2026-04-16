@extends('layouts.admin')
@section('title', 'Edit Portfolio Item')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.website.portfolios.index') }}">Portfolio</a></li>
    <li class="breadcrumb-item active">Edit Portfolio Item</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">Edit Portfolio Item</h1>
        <p class="text-muted mb-0">Update portfolio project information</p>
    </div>
    <div>
        <a href="{{ route('admin.website.portfolios.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back to Portfolio
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="card-header-title mb-0">Edit Portfolio Item Details</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.website.portfolios.update', $portfolio) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label for="title" class="form-label">Title *</label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" 
                               id="title" name="title" value="{{ old('title', $portfolio->title) }}" required>
                        @error('title')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="slug" class="form-label">Slug *</label>
                        <input type="text" class="form-control @error('slug') is-invalid @enderror" 
                               id="slug" name="slug" value="{{ old('slug', $portfolio->slug) }}" required>
                        <div class="form-text">URL-friendly version of the title (e.g., "data-analysis-project")</div>
                        @error('slug')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description *</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" name="description" rows="3" required>{{ old('description', $portfolio->description) }}</textarea>
                        @error('description')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="content" class="form-label">Content *</label>
                        <textarea class="form-control @error('content') is-invalid @enderror" 
                                  id="content" name="content" rows="6" required>{{ old('content', $portfolio->content) }}</textarea>
                        @error('content')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="client_name" class="form-label">Client Name *</label>
                                <input type="text" class="form-control @error('client_name') is-invalid @enderror" 
                                       id="client_name" name="client_name" value="{{ old('client_name', $portfolio->client_name) }}" required>
                                @error('client_name')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="project_date" class="form-label">Project Date *</label>
                                <input type="text" class="form-control @error('project_date') is-invalid @enderror" 
                                       id="project_date" name="project_date" value="{{ old('project_date', $portfolio->project_date) }}" 
                                       placeholder="e.g., January 2024" required>
                                @error('project_date')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="category" class="form-label">Category *</label>
                                <select class="form-select @error('category') is-invalid @enderror" 
                                        id="category" name="category" required>
                                    <option value="">Select Category</option>
                                    <option value="research" {{ old('category', $portfolio->category) == 'research' ? 'selected' : '' }}>Research</option>
                                    <option value="consulting" {{ old('category', $portfolio->category) == 'consulting' ? 'selected' : '' }}>Consulting</option>
                                    <option value="training" {{ old('category', $portfolio->category) == 'training' ? 'selected' : '' }}>Training</option>
                                    <option value="publication" {{ old('category', $portfolio->category) == 'publication' ? 'selected' : '' }}>Publication</option>
                                </select>
                                @error('category')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="sort_order" class="form-label">Sort Order</label>
                                <input type="number" class="form-control @error('sort_order') is-invalid @enderror" 
                                       id="sort_order" name="sort_order" value="{{ old('sort_order', $portfolio->sort_order) }}" min="0">
                                <div class="form-text">Lower numbers appear first</div>
                                @error('sort_order')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="project_url" class="form-label">Project URL</label>
                        <input type="url" class="form-control @error('project_url') is-invalid @enderror" 
                               id="project_url" name="project_url" value="{{ old('project_url', $portfolio->project_url) }}" 
                               placeholder="https://example.com/project">
                        @error('project_url')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <div class="form-check">
                            <input class="form-check-input @error('is_active') is-invalid @enderror" 
                                   type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $portfolio->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">
                                Active (Visible on website)
                            </label>
                            @error('is_active')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-check">
                            <input class="form-check-input @error('is_featured') is-invalid @enderror" 
                                   type="checkbox" id="is_featured" name="is_featured" value="1" {{ old('is_featured', $portfolio->is_featured) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_featured">
                                Featured (Show on homepage)
                            </label>
                            @error('is_featured')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="technologies" class="form-label">Technologies *</label>
                        <textarea class="form-control @error('technologies') is-invalid @enderror" 
                                  id="technologies" name="technologies" rows="6" required
                                  placeholder="Enter project technologies">{{ old('technologies', json_encode($portfolio->technologies ?? [])) }}</textarea>
                        @error('technologies')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="images" class="form-label">Project Images</label>
                        <textarea class="form-control @error('images') is-invalid @enderror" 
                                  id="images" name="images" rows="4"
                                  placeholder="Enter project image URLs">{{ old('images', json_encode($portfolio->images ?? [])) }}</textarea>
                        @error('images')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('admin.website.portfolios.show', $portfolio) }}" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i> Update Portfolio Item
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
