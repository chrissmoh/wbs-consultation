@extends('layouts.admin')
@section('title', 'Edit News Article')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.website.news.index') }}">News</a></li>
    <li class="breadcrumb-item active">Edit News Article</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">Edit News Article</h1>
        <p class="text-muted mb-0">Update news article information</p>
    </div>
    <div>
        <a href="{{ route('admin.website.news.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back to News
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="card-header-title mb-0">Edit News Article Details</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.website.news.update', $news) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label for="title" class="form-label">Title *</label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" 
                               id="title" name="title" value="{{ old('title', $news->title) }}" required>
                        @error('title')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="slug" class="form-label">Slug *</label>
                        <input type="text" class="form-control @error('slug') is-invalid @enderror" 
                               id="slug" name="slug" value="{{ old('slug', $news->slug) }}" required>
                        <div class="form-text">URL-friendly version of the title (e.g., "company-announcement")</div>
                        @error('slug')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="excerpt" class="form-label">Excerpt *</label>
                        <textarea class="form-control @error('excerpt') is-invalid @enderror" 
                                  id="excerpt" name="excerpt" rows="3" required>{{ old('excerpt', $news->excerpt) }}</textarea>
                        <div class="form-text">Brief summary of the article (shown in listings)</div>
                        @error('excerpt')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="content" class="form-label">Content *</label>
                        <textarea class="form-control @error('content') is-invalid @enderror" 
                                  id="content" name="content" rows="8" required>{{ old('content', $news->content) }}</textarea>
                        @error('content')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="author_name" class="form-label">Author Name *</label>
                                <input type="text" class="form-control @error('author_name') is-invalid @enderror" 
                                       id="author_name" name="author_name" value="{{ old('author_name', $news->author_name) }}" required>
                                @error('author_name')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="author_title" class="form-label">Author Title *</label>
                                <input type="text" class="form-control @error('author_title') is-invalid @enderror" 
                                       id="author_title" name="author_title" value="{{ old('author_title', $news->author_title) }}" required>
                                @error('author_title')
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
                                    <option value="research" {{ old('category', $news->category) == 'research' ? 'selected' : '' }}>Research</option>
                                    <option value="company news" {{ old('category', $news->category) == 'company news' ? 'selected' : '' }}>Company News</option>
                                    <option value="events" {{ old('category', $news->category) == 'events' ? 'selected' : '' }}>Events</option>
                                    <option value="announcements" {{ old('category', $news->category) == 'announcements' ? 'selected' : '' }}>Announcements</option>
                                </select>
                                @error('category')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="published_at" class="form-label">Published Date</label>
                                <input type="datetime-local" class="form-control @error('published_at') is-invalid @enderror" 
                                       id="published_at" name="published_at" value="{{ old('published_at', $news->published_at ? $news->published_at->format('Y-m-d\TH:i') : '') }}">
                                <div class="form-text">Leave empty to save as draft</div>
                                @error('published_at')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="image_url" class="form-label">Image URL</label>
                                <input type="url" class="form-control @error('image_url') is-invalid @enderror" 
                                       id="image_url" name="image_url" value="{{ old('image_url', $news->image_url) }}" 
                                       placeholder="https://example.com/image.jpg">
                                @error('image_url')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="image_alt" class="form-label">Image Alt Text</label>
                                <input type="text" class="form-control @error('image_alt') is-invalid @enderror" 
                                       id="image_alt" name="image_alt" value="{{ old('image_alt', $news->image_alt) }}" 
                                       placeholder="Description of the image">
                                @error('image_alt')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <div class="form-check">
                            <input class="form-check-input @error('is_active') is-invalid @enderror" 
                                   type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $news->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">
                                Active (Visible on website)
                            </label>
                            @error('is_active')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-check">
                            <input class="form-check-input @error('is_published') is-invalid @enderror" 
                                   type="checkbox" id="is_published" name="is_published" value="1" {{ old('is_published', $news->is_published) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_published">
                                Published (Visible to public)
                            </label>
                            @error('is_published')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-check">
                            <input class="form-check-input @error('is_featured') is-invalid @enderror" 
                                   type="checkbox" id="is_featured" name="is_featured" value="1" {{ old('is_featured', $news->is_featured) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_featured">
                                Featured (Show on homepage)
                            </label>
                            @error('is_featured')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="view_count" class="form-label">View Count</label>
                        <input type="number" class="form-control @error('view_count') is-invalid @enderror" 
                               id="view_count" name="view_count" value="{{ old('view_count', $news->view_count) }}" min="0">
                        <div class="form-text">Current view count</div>
                        @error('view_count')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="tags" class="form-label">Tags</label>
                        <textarea class="form-control @error('tags') is-invalid @enderror" 
                                  id="tags" name="tags" rows="4"
                                  placeholder="Enter news tags">{{ old('tags', json_encode($news->tags ?? [])) }}</textarea>
                        @error('tags')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="meta_data" class="form-label">SEO Meta Data</label>
                        <textarea class="form-control @error('meta_data') is-invalid @enderror" 
                                  id="meta_data" name="meta_data" rows="4"
                                  placeholder="Enter SEO meta data">{{ old('meta_data', json_encode($news->meta_data ?? [])) }}</textarea>
                        @error('meta_data')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('admin.website.news.show', $news) }}" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i> Update News Article
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
