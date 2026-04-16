@extends('layouts.admin')
@section('title', 'Training Programs')
@section('breadcrumb')
    <li class="breadcrumb-item active">Training Programs</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">Training Programs</h1>
        <p class="text-muted mb-0">Manage training programs and courses</p>
    </div>
    <div>
        <a href="{{ route('admin.website.trainings.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i> Add Training Program
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <div class="row align-items-center">
            <div class="col">
                <h5 class="card-header-title mb-0">All Training Programs</h5>
            </div>
            <div class="col-auto">
                <div class="btn-group" role="group">
                    <a href="{{ route('admin.website.trainings.index', ['status' => 'active']) }}" 
                       class="btn btn-outline-primary btn-sm">
                        Active ({{ \App\Models\Training::where('is_active', true)->count() }})
                    </a>
                    <a href="{{ route('admin.website.trainings.index', ['status' => 'featured']) }}" 
                       class="btn btn-outline-primary btn-sm">
                        Featured ({{ \App\Models\Training::where('is_featured', true)->count() }})
                    </a>
                    <a href="{{ route('admin.website.trainings.index') }}" 
                       class="btn btn-outline-primary btn-sm">
                        All ({{ \App\Models\Training::count() }})
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Level</th>
                    <th>Duration</th>
                    <th>Price</th>
                    <th>Instructor</th>
                    <th>Start Date</th>
                    <th>Participants</th>
                    <th>Status</th>
                    <th width="120">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($trainings as $training)
                <tr>
                    <td>
                        <div class="d-flex align-items-center">
                            @if($training->image_url)
                            <img src="{{ $training->image_url }}" alt="{{ $training->title }}" 
                                 class="rounded me-2" style="width: 40px; height: 40px; object-fit: cover;">
                            @endif
                            <div>
                                <div class="fw-semibold">{{ $training->title }}</div>
                                <small class="text-muted">{{ Str::limit($training->description, 50) }}</small>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="badge badge-{{ $training->level == 'beginner' ? 'success' : ($training->level == 'intermediate' ? 'warning' : 'danger') }}">
                            {{ ucfirst($training->level) }}
                        </span>
                    </td>
                    <td>{{ $training->duration }}</td>
                    <td>${{ number_format($training->price, 2) }}</td>
                    <td>
                        <div class="fw-semibold">{{ $training->instructor_name }}</div>
                        <small class="text-muted">{{ $training->location }}</small>
                    </td>
                    <td>
                        <div>{{ $training->start_date->format('M j, Y') }}</div>
                        <small class="text-muted">{{ $training->end_date->format('M j, Y') }}</small>
                    </td>
                    <td>
                        <div class="d-flex align-items-center">
                            <span>{{ $training->current_participants }}/{{ $training->max_participants }}</span>
                            <div class="progress ms-2" style="width: 60px; height: 6px;">
                                <div class="progress-bar" style="width: {{ ($training->current_participants / $training->max_participants) * 100 }}%"></div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div>
                            @if($training->is_active)
                            <span class="badge bg-success">Active</span>
                            @else
                            <span class="badge bg-secondary">Inactive</span>
                            @endif
                            @if($training->is_featured)
                            <span class="badge bg-warning">Featured</span>
                            @endif
                        </div>
                    </td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('admin.website.trainings.show', $training) }}" class="btn btn-outline-primary">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('admin.website.trainings.edit', $training) }}" class="btn btn-outline-secondary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.website.trainings.destroy', $training) }}" method="POST" class="d-inline">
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
                    <td colspan="9" class="text-center py-4 text-muted">
                        <i class="bi bi-mortarboard fs-1 d-block mb-2"></i>
                        No training programs found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
