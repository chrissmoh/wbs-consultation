@extends('layouts.admin')
@section('title', 'News Article Details')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.website.news.index') }}">News</a></li>
    <li class="breadcrumb-item active">News Article Details</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">{{ $news->title }}</h1>
        <p class="text-muted mb-0">News article details and management</p>
    </div>
    <div>
        <a href="{{ route('admin.website.news.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back to News
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <!-- Article Information -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-header-title mb-0">
                    <i class="bi bi-newspaper me-2"></i>Article Information
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Title</label>
                            <p class="form-control-plaintext">{{ $news->title }}</p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Slug</label>
                            <p class="form-control-plaintext">{{ $news->slug }}</p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Category</label>
                            <p class="form-control-plaintext">
                                <span class="badge badge-{{ $news->category == 'research' ? 'primary' : ($news->category == 'company news' ? 'success' : ($news->category == 'events' ? 'info' : 'warning')) }}">
                                    {{ ucfirst($news->category) }}
                                </span>
                            </p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Author</label>
                            <p class="form-control-plaintext">
                                <strong>{{ $news->author_name }}</strong><br>
                                <small class="text-muted">{{ $news->author_title }}</small>
                            </p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Published Date</label>
                            <p class="form-control-plaintext">
                                @if($news->published_at)
                                {{ $news->published_at->format('M j, Y g:i A') }}
                                @else
                                <span class="text-muted">Not published</span>
                                @endif
                            </p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">View Count</label>
                            <p class="form-control-plaintext">{{ $news->view_count }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-semibold">Excerpt</label>
                    <div class="bg-light p-3 rounded">{{ $news->excerpt }}</div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-semibold">Content</label>
                    <div class="bg-light p-3 rounded" style="white-space: pre-wrap;">{{ $news->content }}</div>
                </div>
            </div>
        </div>

        <!-- Article Image -->
        @if($news->image_url)
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-header-title mb-0">
                    <i class="bi bi-image me-2"></i>Article Image
                </h5>
            </div>
            <div class="card-body">
                <img src="{{ $news->image_url }}" alt="{{ $news->image_alt ?? $news->title }}" 
                     class="img-fluid rounded" style="max-height: 400px; width: 100%; object-fit: cover;">
                @if($news->image_alt)
                <div class="mt-2">
                    <small class="text-muted">Alt text: {{ $news->image_alt }}</small>
                </div>
                @endif
            </div>
        </div>
        @endif

        <!-- Tags -->
        @if($news->tags && count($news->tags) > 0)
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-header-title mb-0">
                    <i class="bi bi-tags me-2"></i>Tags
                </h5>
            </div>
            <div class="card-body">
                <div class="d-flex flex-wrap gap-2">
                    @foreach($news->tags as $tag)
                    <span class="badge bg-light text-dark">{{ $tag }}</span>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
    </div>

    <div class="col-lg-4">
        <!-- Article Status -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-header-title mb-0">
                    <i class="bi bi-gear me-2"></i>Article Management
                </h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Current Status</label>
                    <div>
                        @if($news->is_active)
                        <span class="badge bg-success">Active</span>
                        @else
                        <span class="badge bg-secondary">Inactive</span>
                        @endif
                        @if($news->is_published)
                        <span class="badge bg-primary">Published</span>
                        @else
                        <span class="badge bg-warning">Draft</span>
                        @endif
                        @if($news->is_featured)
                        <span class="badge bg-info">Featured</span>
                        @endif
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Publishing Status</label>
                    <div>
                        @if($news->published_at)
                        <div><strong>Published:</strong> {{ $news->published_at->format('M j, Y g:i A') }}</div>
                        <div><strong>Time ago:</strong> {{ $news->published_at->diffForHumans() }}</div>
                        @else
                        <span class="text-muted">Not published yet</span>
                        @endif
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Article Statistics</label>
                    <div>
                        <div><strong>Views:</strong> {{ $news->view_count }}</div>
                        <div><strong>Category:</strong> {{ ucfirst($news->category) }}</div>
                        @if($news->tags)
                        <div><strong>Tags:</strong> {{ count($news->tags) }}</div>
                        @endif
                    </div>
                </div>

                <div class="d-grid gap-2">
                    <a href="{{ route('admin.website.news.edit', $news) }}" class="btn btn-primary">
                        <i class="bi bi-pencil me-1"></i> Edit Article
                    </a>
                    
                    <form action="{{ route('admin.website.news.destroy', $news) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this news article?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger w-100">
                            <i class="bi bi-trash me-1"></i> Delete Article
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- SEO Meta Data -->
        @if($news->meta_data)
        <div class="card">
            <div class="card-header">
                <h5 class="card-header-title mb-0">
                    <i class="bi bi-search me-2"></i>SEO Meta Data
                </h5>
            </div>
            <div class="card-body">
                @foreach($news->meta_data as $key => $value)
                <div class="mb-2">
                    <label class="form-label fw-semibold">{{ ucfirst($key) }}</label>
                    <p class="form-control-plaintext text-muted">{{ $value }}</p>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
