@extends('layouts.admin')
@section('title', 'Internship Applications')
@section('breadcrumb')
    <li class="breadcrumb-item active">Internship Applications</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">Internship Applications</h1>
        <p class="text-muted mb-0">Manage internship applications from the website</p>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <div class="row align-items-center">
            <div class="col">
                <h5 class="card-header-title mb-0">All Applications</h5>
            </div>
            <div class="col-auto">
                <div class="btn-group" role="group">
                    <a href="{{ route('admin.internship-applications.index', ['status' => 'pending']) }}" 
                       class="btn btn-outline-primary btn-sm {{ request('status') == 'pending' ? 'active' : '' }}">
                        Pending ({{ \App\Models\InternshipApplication::where('status', 'pending')->count() }})
                    </a>
                    <a href="{{ route('admin.internship-applications.index', ['status' => 'reviewed']) }}" 
                       class="btn btn-outline-primary btn-sm {{ request('status') == 'reviewed' ? 'active' : '' }}">
                        Reviewed ({{ \App\Models\InternshipApplication::where('status', 'reviewed')->count() }})
                    </a>
                    <a href="{{ route('admin.internship-applications.index', ['status' => 'accepted']) }}" 
                       class="btn btn-outline-primary btn-sm {{ request('status') == 'accepted' ? 'active' : '' }}">
                        Accepted ({{ \App\Models\InternshipApplication::where('status', 'accepted')->count() }})
                    </a>
                    <a href="{{ route('admin.internship-applications.index', ['status' => 'rejected']) }}" 
                       class="btn btn-outline-primary btn-sm {{ request('status') == 'rejected' ? 'active' : '' }}">
                        Rejected ({{ \App\Models\InternshipApplication::where('status', 'rejected')->count() }})
                    </a>
                    <a href="{{ route('admin.internship-applications.index') }}" 
                       class="btn btn-outline-primary btn-sm {{ !request('status') ? 'active' : '' }}">
                        All ({{ \App\Models\InternshipApplication::count() }})
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Applicant</th>
                    <th>Contact</th>
                    <th>University</th>
                    <th>Program</th>
                    <th>Status</th>
                    <th>Applied</th>
                    <th width="120">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($applications as $application)
                <tr>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2">
                                {{ substr($application->full_name, 0, 1) }}
                            </div>
                            <div>
                                <div class="fw-semibold">{{ $application->full_name }}</div>
                                <small class="text-muted">{{ $application->email }}</small>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="small">{{ $application->phone }}</div>
                    </td>
                    <td>
                        <div class="fw-semibold">{{ $application->university }}</div>
                        <small class="text-muted">Year: {{ $application->year_of_study }}</small>
                    </td>
                    <td>
                        <div>{{ Str::limit($application->course_of_study, 30) }}</div>
                        @if($application->cv_path)
                        <small class="text-success">
                            <i class="bi bi-file-earmark-pdf me-1"></i>CV attached
                        </small>
                        @endif
                    </td>
                    <td>
                        <span class="badge badge-{{ $application->status == 'pending' ? 'warning' : ($application->status == 'accepted' ? 'success' : ($application->status == 'rejected' ? 'danger' : 'info')) }}">
                            {{ ucfirst($application->status) }}
                        </span>
                    </td>
                    <td>
                        <small>{{ $application->created_at->format('M j, Y') }}</small>
                        <div class="text-muted">{{ $application->created_at->diffForHumans() }}</div>
                    </td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('admin.internship-applications.show', $application) }}" class="btn btn-outline-primary">
                                <i class="bi bi-eye"></i>
                            </a>
                            @if($application->status == 'pending')
                            <form action="{{ route('admin.internship-applications.update-status', [$application, 'reviewed']) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-outline-info" title="Mark as reviewed">
                                    <i class="bi bi-check"></i>
                                </button>
                            </form>
                            <form action="{{ route('admin.internship-applications.update-status', [$application, 'accepted']) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-outline-success" title="Accept">
                                    <i class="bi bi-check-circle"></i>
                                </button>
                            </form>
                            <form action="{{ route('admin.internship-applications.update-status', [$application, 'rejected']) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-outline-danger" title="Reject">
                                    <i class="bi bi-x-circle"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4 text-muted">
                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                        No internship applications found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">
        {{ $applications->links() }}
    </div>
</div>
@endsection
