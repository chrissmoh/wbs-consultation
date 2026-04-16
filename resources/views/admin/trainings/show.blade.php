@extends('layouts.admin')
@section('title', 'Training Program Details')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.website.trainings.index') }}">Training Programs</a></li>
    <li class="breadcrumb-item active">Training Program Details</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">{{ $training->title }}</h1>
        <p class="text-muted mb-0">Training program details and management</p>
    </div>
    <div>
        <a href="{{ route('admin.website.trainings.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back to Training Programs
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <!-- Training Information -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-header-title mb-0">
                    <i class="bi bi-mortarboard me-2"></i>Training Information
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Title</label>
                            <p class="form-control-plaintext">{{ $training->title }}</p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Slug</label>
                            <p class="form-control-plaintext">{{ $training->slug }}</p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Level</label>
                            <p class="form-control-plaintext">
                                <span class="badge badge-{{ $training->level == 'beginner' ? 'success' : ($training->level == 'intermediate' ? 'warning' : 'danger') }}">
                                    {{ ucfirst($training->level) }}
                                </span>
                            </p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Duration</label>
                            <p class="form-control-plaintext">{{ $training->duration }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Price</label>
                            <p class="form-control-plaintext">${{ number_format($training->price, 2) }}</p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Location</label>
                            <p class="form-control-plaintext">{{ $training->location }}</p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Instructor</label>
                            <p class="form-control-plaintext">
                                <strong>{{ $training->instructor_name }}</strong><br>
                                <small class="text-muted">{{ $training->instructor_bio }}</small>
                            </p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Participants</label>
                            <p class="form-control-plaintext">
                                {{ $training->current_participants }} / {{ $training->max_participants }}
                                <div class="progress mt-1" style="height: 8px;">
                                    <div class="progress-bar" style="width: {{ ($training->current_participants / $training->max_participants) * 100 }}%"></div>
                                </div>
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-semibold">Description</label>
                    <div class="bg-light p-3 rounded">{{ $training->description }}</div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-semibold">Content</label>
                    <div class="bg-light p-3 rounded" style="white-space: pre-wrap;">{{ $training->content }}</div>
                </div>
            </div>
        </div>

        <!-- Training Modules -->
        @if($training->modules)
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-header-title mb-0">
                    <i class="bi bi-list-check me-2"></i>Training Modules
                </h5>
            </div>
            <div class="card-body">
                @foreach($training->modules as $module)
                <div class="border rounded p-3 mb-2">
                    <h6 class="fw-semibold">{{ $module['title'] ?? 'Module Title' }}</h6>
                    <p class="text-muted mb-0">{{ $module['description'] ?? 'Module description' }}</p>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Learning Outcomes -->
        @if($training->outcomes)
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-header-title mb-0">
                    <i class="bi bi-trophy me-2"></i>Learning Outcomes
                </h5>
            </div>
            <div class="card-body">
                @foreach($training->outcomes as $outcome)
                <div class="d-flex align-items-start mb-2">
                    <i class="bi bi-check-circle-fill text-success me-2 mt-1"></i>
                    <div>
                        <h6 class="fw-semibold mb-1">{{ $outcome['title'] ?? 'Outcome Title' }}</h6>
                        <p class="text-muted mb-0">{{ $outcome['description'] ?? 'Outcome description' }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Schedule -->
        @if($training->schedule)
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-header-title mb-0">
                    <i class="bi bi-calendar3 me-2"></i>Training Schedule
                </h5>
            </div>
            <div class="card-body">
                @foreach($training->schedule as $scheduleItem)
                <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-2">
                    <div>
                        <strong>{{ $scheduleItem['day'] ?? 'Day' }}</strong>
                    </div>
                    <div class="text-muted">
                        {{ $scheduleItem['time'] ?? 'Time' }}
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    <div class="col-lg-4">
        <!-- Training Status -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-header-title mb-0">
                    <i class="bi bi-gear me-2"></i>Training Management
                </h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Current Status</label>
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
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Training Dates</label>
                    <div>
                        <div><strong>Start:</strong> {{ $training->start_date->format('M j, Y') }}</div>
                        <div><strong>End:</strong> {{ $training->end_date->format('M j, Y') }}</div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Enrollment Status</label>
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span>{{ $training->current_participants }} enrolled</span>
                            <span>{{ $training->max_participants }} capacity</span>
                        </div>
                        <div class="progress" style="height: 20px;">
                            <div class="progress-bar" style="width: {{ ($training->current_participants / $training->max_participants) * 100 }}%">
                                {{ round(($training->current_participants / $training->max_participants) * 100) }}%
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-grid gap-2">
                    <a href="{{ route('admin.website.trainings.edit', $training) }}" class="btn btn-primary">
                        <i class="bi bi-pencil me-1"></i> Edit Training
                    </a>
                    
                    <form action="{{ route('admin.website.trainings.destroy', $training) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this training program?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger w-100">
                            <i class="bi bi-trash me-1"></i> Delete Training
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Training Image -->
        @if($training->image_url)
        <div class="card">
            <div class="card-header">
                <h5 class="card-header-title mb-0">
                    <i class="bi bi-image me-2"></i>Training Image
                </h5>
            </div>
            <div class="card-body">
                <img src="{{ $training->image_url }}" alt="{{ $training->title }}" 
                     class="img-fluid rounded" style="max-height: 200px; width: 100%; object-fit: cover;">
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
