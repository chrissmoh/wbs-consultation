@extends('layouts.admin')
@section('title', 'News')
@section('breadcrumb')
    <li class="breadcrumb-item active">News</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">News</h1>
        <p class="text-muted mb-0">Manage news articles and announcements</p>
    </div>
    <div>
        <a href="{{ route('admin.website.news.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i> Add News Article
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <div class="row align-items-center">
            <div class="col">
                <h5 class="card-header-title mb-0">All News Articles</h5>
            </div>
            <div class="col-auto">
                <div class="btn-group" role="group">
                    <a href="{{ route('admin.website.news.index', ['category' => 'research']) }}" 
                       class="btn btn-outline-primary btn-sm">
                        Research ({{ \App\Models\News::where('category', 'research')->count() }})
                    </a>
                    <a href="{{ route('admin.website.news.index', ['category' => 'company news']) }}" 
                       class="btn btn-outline-primary btn-sm">
                        Company News ({{ \App\Models\News::where('category', 'company news')->count() }})
                    </a>
                    <a href="{{ route('admin.website.news.index', ['category' => 'events']) }}" 
                       class="btn btn-outline-primary btn-sm">
                        Events ({{ \App\Models\News::where('category', 'events')->count() }})
                    </a>
                    <a href="{{ route('admin.website.news.index', ['category' => 'announcements']) }}" 
                       class="btn btn-outline-primary btn-sm">
                        Announcements ({{ \App\Models\News::where('category', 'announcements')->count() }})
                    </a>
                    <a href="{{ route('admin.website.news.index') }}" 
                       class="btn btn-outline-primary btn-sm">
                        All ({{ \App\Models\News::count() }})
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Article</th>
                    <th>Author</th>
                    <th>Category</th>
                    <th>Published</th>
                    <th>Views</th>
                    <th>Status</th>
                    <th width="120">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($news as $article)
                <tr>
                    <td>
                        <div class="d-flex align-items-center">
                            @if($article->image_url)
                            <img src="{{ $article->image_url }}" alt="{{ $article->title }}" 
                                 class="rounded me-2" style="width: 40px; height: 40px; object-fit: cover;">
                            @endif
                            <div>
                                <div class="fw-semibold">{{ $article->title }}</div>
                                <small class="text-muted">{{ Str::limit($article->excerpt, 50) }}</small>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="fw-semibold">{{ $article->author_name }}</div>
                        <small class="text-muted">{{ $article->author_title }}</small>
                    </td>
                    <td>
                        <span class="badge badge-{{ $article->category == 'research' ? 'primary' : ($article->category == 'company news' ? 'success' : ($article->category == 'events' ? 'info' : 'warning')) }}">
                            {{ ucfirst($article->category) }}
                        </span>
                    </td>
                    <td>
                        @if($article->published_at)
                        <div>{{ $article->published_at->format('M j, Y') }}</div>
                        <small class="text-muted">{{ $article->published_at->diffForHumans() }}</small>
                        @else
                        <span class="text-muted">Not published</span>
                        @endif
                    </td>
                    <td>{{ $article->view_count }}</td>
                    <td>
                        <div>
                            @if($article->is_active)
                            <span class="badge bg-success">Active</span>
                            @else
                            <span class="badge bg-secondary">Inactive</span>
                            @endif
                            @if($article->is_published)
                            <span class="badge bg-primary">Published</span>
                            @else
                            <span class="badge bg-warning">Draft</span>
                            @endif
                            @if($article->is_featured)
                            <span class="badge bg-info">Featured</span>
                            @endif
                        </div>
                    </td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('admin.website.news.show', $article) }}" class="btn btn-outline-primary">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('admin.website.news.edit', $article) }}" class="btn btn-outline-secondary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.website.news.destroy', $article) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger" onclick="return confirm('Are you sure?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4 text-muted">
                        <i class="bi bi-newspaper fs-1 d-block mb-2"></i>
                        No news articles found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
