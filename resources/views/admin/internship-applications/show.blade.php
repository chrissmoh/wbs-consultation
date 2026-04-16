@extends('layouts.admin')
@section('title', 'Internship Application Details')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.internship-applications.index') }}">Internship Applications</a></li>
    <li class="breadcrumb-item active">Application Details</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">Internship Application</h1>
        <p class="text-muted mb-0">Application details and management</p>
    </div>
    <div>
        <a href="{{ route('admin.internship-applications.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back to Applications
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <!-- Applicant Information -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-header-title mb-0">
                    <i class="bi bi-person me-2"></i>Applicant Information
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Full Name</label>
                            <p class="form-control-plaintext">{{ $application->full_name }}</p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email Address</label>
                            <p class="form-control-plaintext">
                                <a href="mailto:{{ $application->email }}">{{ $application->email }}</a>
                            </p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Phone Number</label>
                            <p class="form-control-plaintext">
                                <a href="tel:{{ $application->phone }}">{{ $application->phone }}</a>
                            </p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">University</label>
                            <p class="form-control-plaintext">{{ $application->university }}</p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Course of Study</label>
                            <p class="form-control-plaintext">{{ $application->course_of_study }}</p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Year of Study</label>
                            <p class="form-control-plaintext">{{ $application->year_of_study }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Cover Message -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-header-title mb-0">
                    <i class="bi bi-file-text me-2"></i>Cover Message
                </h5>
            </div>
            <div class="card-body">
                @if($application->cover_message)
                <div class="bg-light p-3 rounded" style="white-space: pre-wrap;">{{ $application->cover_message }}</div>
                @else
                <p class="text-muted">No cover message provided.</p>
                @endif
            </div>
        </div>

        <!-- CV File -->
        @if($application->cv_path)
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-header-title mb-0">
                    <i class="bi bi-file-earmark-pdf me-2"></i>CV Document
                </h5>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="avatar-sm bg-danger text-white rounded-circle d-flex align-items-center justify-content-center me-3">
                        <i class="bi bi-file-earmark-pdf"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="fw-semibold">Curriculum Vitae</div>
                        <small class="text-muted">Click to download or view the CV</small>
                    </div>
                    <a href="{{ asset('storage/' . $application->cv_path) }}" 
                       target="_blank" 
                       class="btn btn-primary">
                        <i class="bi bi-download me-1"></i> Download CV
                    </a>
                </div>
            </div>
        </div>
        @endif
    </div>

    <div class="col-lg-4">
        <!-- Application Status -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-header-title mb-0">
                    <i class="bi bi-gear me-2"></i>Application Management
                </h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Current Status</label>
                    <div>
                        <span class="badge badge-{{ $application->status == 'pending' ? 'warning' : ($application->status == 'accepted' ? 'success' : ($application->status == 'rejected' ? 'danger' : 'info')) }} fs-6">
                            {{ ucfirst($application->status) }}
                        </span>
                    </div>
                </div>

                @if($application->status == 'pending')
                <div class="d-grid gap-2">
                    <form action="{{ route('admin.internship-applications.update-status', [$application, 'reviewed']) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-info">
                            <i class="bi bi-check me-1"></i> Mark as Reviewed
                        </button>
                    </form>
                    <form action="{{ route('admin.internship-applications.update-status', [$application, 'accepted']) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check-circle me-1"></i> Accept Application
                        </button>
                    </form>
                    <form action="{{ route('admin.internship-applications.update-status', [$application, 'rejected']) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-x-circle me-1"></i> Reject Application
                        </button>
                    </form>
                </div>
                @endif

                <hr>

                <form action="{{ route('admin.internship-applications.destroy', $application) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this application?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger w-100">
                        <i class="bi bi-trash me-1"></i> Delete Application
                    </button>
                </form>
            </div>
        </div>

        <!-- Application Timeline -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-header-title mb-0">
                    <i class="bi bi-clock-history me-2"></i>Application Timeline
                </h5>
            </div>
            <div class="card-body">
                <div class="timeline">
                    <div class="timeline-item">
                        <div class="timeline-marker bg-primary"></div>
                        <div class="timeline-content">
                            <div class="fw-semibold">Application Submitted</div>
                            <small class="text-muted">{{ $application->created_at->format('M j, Y g:i A') }}</small>
                        </div>
                    </div>
                    @if($application->updated_at->gt($application->created_at))
                    <div class="timeline-item">
                        <div class="timeline-marker bg-info"></div>
                        <div class="timeline-content">
                            <div class="fw-semibold">Last Updated</div>
                            <small class="text-muted">{{ $application->updated_at->format('M j, Y g:i A') }}</small>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.timeline {
    position: relative;
    padding-left: 20px;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 8px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #e9ecef;
}

.timeline-item {
    position: relative;
    margin-bottom: 20px;
}

.timeline-marker {
    position: absolute;
    left: -12px;
    top: 0;
    width: 16px;
    height: 16px;
    border-radius: 50%;
    border: 2px solid #fff;
}

.timeline-content {
    margin-left: 10px;
}
</style>
@endsection
