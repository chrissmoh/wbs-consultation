@extends('layouts.admin')
@section('title', 'Portfolio')
@section('breadcrumb')
    <li class="breadcrumb-item active">Portfolio</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">Portfolio</h1>
        <p class="text-muted mb-0">Manage portfolio projects and case studies</p>
    </div>
    <div>
        <a href="{{ route('admin.website.portfolios.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i> Add Portfolio Item
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <div class="row align-items-center">
            <div class="col">
                <h5 class="card-header-title mb-0">All Portfolio Items</h5>
            </div>
            <div class="col-auto">
                <div class="btn-group" role="group">
                    <a href="{{ route('admin.website.portfolios.index', ['category' => 'research']) }}" 
                       class="btn btn-outline-primary btn-sm">
                        Research ({{ \App\Models\Portfolio::where('category', 'research')->count() }})
                    </a>
                    <a href="{{ route('admin.website.portfolios.index', ['category' => 'consulting']) }}" 
                       class="btn btn-outline-primary btn-sm">
                        Consulting ({{ \App\Models\Portfolio::where('category', 'consulting')->count() }})
                    </a>
                    <a href="{{ route('admin.website.portfolios.index', ['category' => 'training']) }}" 
                       class="btn btn-outline-primary btn-sm">
                        Training ({{ \App\Models\Portfolio::where('category', 'training')->count() }})
                    </a>
                    <a href="{{ route('admin.website.portfolios.index', ['category' => 'publication']) }}" 
                       class="btn btn-outline-primary btn-sm">
                        Publications ({{ \App\Models\Portfolio::where('category', 'publication')->count() }})
                    </a>
                    <a href="{{ route('admin.website.portfolios.index') }}" 
                       class="btn btn-outline-primary btn-sm">
                        All ({{ \App\Models\Portfolio::count() }})
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Project</th>
                    <th>Client</th>
                    <th>Category</th>
                    <th>Date</th>
                    <th>Technologies</th>
                    <th>Status</th>
                    <th width="120">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($portfolios as $portfolio)
                <tr>
                    <td>
                        <div class="d-flex align-items-center">
                            @if($portfolio->images && count($portfolio->images) > 0)
                            <img src="{{ $portfolio->images[0] }}" alt="{{ $portfolio->title }}" 
                                 class="rounded me-2" style="width: 40px; height: 40px; object-fit: cover;">
                            @endif
                            <div>
                                <div class="fw-semibold">{{ $portfolio->title }}</div>
                                <small class="text-muted">{{ Str::limit($portfolio->description, 50) }}</small>
                            </div>
                        </div>
                    </td>
                    <td>{{ $portfolio->client_name }}</td>
                    <td>
                        <span class="badge badge-{{ $portfolio->category == 'research' ? 'primary' : ($portfolio->category == 'consulting' ? 'success' : ($portfolio->category == 'training' ? 'info' : 'warning')) }}">
                            {{ ucfirst($portfolio->category) }}
                        </span>
                    </td>
                    <td>{{ $portfolio->project_date }}</td>
                    <td>
                        @if($portfolio->technologies)
                        <div class="d-flex flex-wrap gap-1">
                            @foreach(array_slice($portfolio->technologies, 0, 3) as $tech)
                            <span class="badge bg-light text-dark">{{ $tech }}</span>
                            @endforeach
                            @if(count($portfolio->technologies) > 3)
                            <span class="badge bg-light text-dark">+{{ count($portfolio->technologies) - 3 }}</span>
                            @endif
                        </div>
                        @endif
                    </td>
                    <td>
                        <div>
                            @if($portfolio->is_active)
                            <span class="badge bg-success">Active</span>
                            @else
                            <span class="badge bg-secondary">Inactive</span>
                            @endif
                            @if($portfolio->is_featured)
                            <span class="badge bg-warning">Featured</span>
                            @endif
                        </div>
                    </td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('admin.website.portfolios.show', $portfolio) }}" class="btn btn-outline-primary">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('admin.website.portfolios.edit', $portfolio) }}" class="btn btn-outline-secondary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.website.portfolios.destroy', $portfolio) }}" method="POST" class="d-inline">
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
                        <i class="bi bi-briefcase fs-1 d-block mb-2"></i>
                        No portfolio items found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
