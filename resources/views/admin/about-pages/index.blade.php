@extends('layouts.admin')
@section('title', 'About Page')
@section('breadcrumb')
    <li class="breadcrumb-item active">About Page</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">About Page</h1>
        <p class="text-muted mb-0">Manage about page content and sections</p>
    </div>
    <div>
        <a href="{{ route('admin.website.about-pages.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i> Create About Page
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="card-header-title mb-0">About Page Versions</h5>
    </div>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Page Title</th>
                    <th>Hero Title</th>
                    <th>Team Title</th>
                    <th>History Title</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th width="120">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($aboutPages as $aboutPage)
                <tr>
                    <td>
                        <div class="fw-semibold">{{ $aboutPage->page_title }}</div>
                    </td>
                    <td>
                        <small class="text-muted">{{ Str::limit($aboutPage->hero_title, 50) }}</small>
                    </td>
                    <td>{{ $aboutPage->team_title }}</td>
                    <td>{{ $aboutPage->history_title }}</td>
                    <td>
                        @if($aboutPage->is_active)
                        <span class="badge bg-success">Active</span>
                        @else
                        <span class="badge bg-secondary">Inactive</span>
                        @endif
                    </td>
                    <td>
                        <div>{{ $aboutPage->created_at->format('M j, Y') }}</div>
                        <small class="text-muted">{{ $aboutPage->created_at->diffForHumans() }}</small>
                    </td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('admin.website.about-pages.show', $aboutPage) }}" class="btn btn-outline-primary">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('admin.website.about-pages.edit', $aboutPage) }}" class="btn btn-outline-secondary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.website.about-pages.destroy', $aboutPage) }}" method="POST" class="d-inline">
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
                        <i class="bi bi-building fs-1 d-block mb-2"></i>
                        No about page versions found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
