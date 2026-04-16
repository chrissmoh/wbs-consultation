@extends('layouts.admin')
@section('title', 'Home Page')
@section('breadcrumb')
    <li class="breadcrumb-item active">Home Page</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">Home Page</h1>
        <p class="text-muted mb-0">Manage home page content and sections</p>
    </div>
    <div>
        <a href="{{ route('admin.website.home-pages.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i> Create Home Page
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="card-header-title mb-0">Home Page Versions</h5>
    </div>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Hero Title</th>
                    <th>Hero Subtitle</th>
                    <th>Services Title</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th width="120">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($homePages as $homePage)
                <tr>
                    <td>
                        <div class="fw-semibold">{{ $homePage->hero_title }}</div>
                    </td>
                    <td>
                        <small class="text-muted">{{ Str::limit($homePage->hero_subtitle, 50) }}</small>
                    </td>
                    <td>{{ $homePage->services_title }}</td>
                    <td>
                        @if($homePage->is_active)
                        <span class="badge bg-success">Active</span>
                        @else
                        <span class="badge bg-secondary">Inactive</span>
                        @endif
                    </td>
                    <td>
                        <div>{{ $homePage->created_at->format('M j, Y') }}</div>
                        <small class="text-muted">{{ $homePage->created_at->diffForHumans() }}</small>
                    </td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('admin.website.home-pages.show', $homePage) }}" class="btn btn-outline-primary">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('admin.website.home-pages.edit', $homePage) }}" class="btn btn-outline-secondary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.website.home-pages.destroy', $homePage) }}" method="POST" class="d-inline">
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
                    <td colspan="6" class="text-center py-4 text-muted">
                        <i class="bi bi-house fs-1 d-block mb-2"></i>
                        No home page versions found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
