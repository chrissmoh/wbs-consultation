@extends('layouts.admin')
@section('title', $consultationRequest->reference_number)
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.requests.index') }}">Requests</a></li>
    <li class="breadcrumb-item active">{{ $consultationRequest->reference_number }}</li>
@endsection

@section('content')
<div class="page-header d-flex justify-content-between align-items-start flex-wrap gap-3">
    <div>
        <h1>{{ $consultationRequest->reference_number }}</h1>
        <div class="d-flex align-items-center gap-2 mt-1">
            <span class="badge rounded-pill badge-{{ $consultationRequest->status }}">
                {{ ucfirst(str_replace('_', ' ', $consultationRequest->status)) }}
            </span>
            <span class="badge rounded-pill badge-urgency-{{ $consultationRequest->urgency_level }}">
                {{ ucfirst($consultationRequest->urgency_level) }} Urgency
            </span>
        </div>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        @if(!$consultationRequest->schedule && !in_array($consultationRequest->status, ['completed','cancelled','no_show']))
        <a href="{{ route('admin.schedules.create', $consultationRequest) }}"
           class="btn btn-success">
            <i class="bi bi-calendar-plus me-1"></i>Schedule Visit
        </a>
        @endif
        <button class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#statusModal">
            <i class="bi bi-pencil me-1"></i>Update Status
        </button>
        <form method="POST" action="{{ route('admin.requests.destroy', $consultationRequest) }}"
              onsubmit="return confirm('Delete this request?')">
            @csrf @method('DELETE')
            <button class="btn btn-outline-danger"><i class="bi bi-trash"></i></button>
        </form>
    </div>
</div>

<div class="row g-4">
    {{-- Student Info --}}
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                <h6 class="fw-bold"><i class="bi bi-person-circle me-2 text-primary"></i>Student Details</h6>
            </div>
            <div class="card-body px-4 pb-4">
                <dl class="row mb-0 small">
                    <dt class="col-5 text-muted">Full Name</dt>
                    <dd class="col-7 fw-semibold">
                        <a href="{{ route('admin.students.show', $consultationRequest->student) }}"
                           class="text-decoration-none">{{ $consultationRequest->student->full_name }}</a>
                    </dd>
                    <dt class="col-5 text-muted">Email</dt>
                    <dd class="col-7">{{ $consultationRequest->student->email }}</dd>
                    @if($consultationRequest->student->phone)
                    <dt class="col-5 text-muted">Phone</dt>
                    <dd class="col-7">{{ $consultationRequest->student->phone }}</dd>
                    @endif
                    @if($consultationRequest->student->matric_number)
                    <dt class="col-5 text-muted">Matric No.</dt>
                    <dd class="col-7">{{ $consultationRequest->student->matric_number }}</dd>
                    @endif
                    <dt class="col-5 text-muted">Program</dt>
                    <dd class="col-7">{{ $consultationRequest->student->program }}</dd>
                    <dt class="col-5 text-muted">Region</dt>
                    <dd class="col-7">{{ $consultationRequest->student->region ?: '—' }}</dd>
                    <dt class="col-5 text-muted">District</dt>
                    <dd class="col-7">{{ $consultationRequest->student->district ?: '—' }}</dd>
                    @if($consultationRequest->student->faculty)
                    <dt class="col-5 text-muted">Faculty</dt>
                    <dd class="col-7">{{ $consultationRequest->student->faculty }}</dd>
                    @endif
                    @if($consultationRequest->student->university)
                    <dt class="col-5 text-muted">University</dt>
                    <dd class="col-7">{{ $consultationRequest->student->university }}</dd>
                    @endif
                    @if($consultationRequest->student->supervisor_name)
                    <dt class="col-5 text-muted">Supervisor</dt>
                    <dd class="col-7">{{ $consultationRequest->student->supervisor_name }}</dd>
                    @endif
                    @if($consultationRequest->student->enrollment_year)
                    <dt class="col-5 text-muted">Year</dt>
                    <dd class="col-7">{{ $consultationRequest->student->enrollment_year }}</dd>
                    @endif
                    <dt class="col-12 text-muted mt-2 mb-1">Exact location (landmark)</dt>
                    <dd class="col-12 mb-0">
                        <div class="p-2 rounded-2 small" style="background:#f8f9fb;">
                            {{ $consultationRequest->student->location_description ?: '—' }}
                        </div>
                    </dd>
                </dl>
            </div>
        </div>

        {{-- Admin Notes --}}
        @if($consultationRequest->admin_notes)
        <div class="card border-0 shadow-sm rounded-3 mb-4 border-start border-warning border-3">
            <div class="card-body p-3">
                <h6 class="fw-bold small mb-1"><i class="bi bi-sticky me-1 text-warning"></i>Admin Notes</h6>
                <p class="small mb-0">{{ $consultationRequest->admin_notes }}</p>
            </div>
        </div>
        @endif

        {{-- Notification Log --}}
        @if($consultationRequest->notificationLogs->count())
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white border-0 pt-3 px-4 pb-0">
                <h6 class="fw-bold small"><i class="bi bi-bell me-2 text-secondary"></i>Notifications Sent</h6>
            </div>
            <div class="card-body px-4 pb-3">
                @foreach($consultationRequest->notificationLogs as $log)
                <div class="d-flex align-items-center gap-2 py-1 border-bottom small">
                    <i class="bi bi-envelope text-muted"></i>
                    <div class="flex-fill">
                        <div class="fw-semibold">{{ ucfirst(str_replace('_', ' ', $log->type)) }}</div>
                        <div class="text-muted" style="font-size:.7rem;">
                            {{ $log->created_at->format('d M Y H:i') }}
                            <span class="badge ms-1 {{ $log->status === 'sent' ? 'bg-success' : ($log->status === 'failed' ? 'bg-danger' : 'bg-secondary') }}">
                                {{ $log->status }}
                            </span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    {{-- Main Details --}}
    <div class="col-lg-8">
        {{-- Research Details --}}
        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                <h6 class="fw-bold"><i class="bi bi-journal-text me-2 text-primary"></i>Research & Consultation Details</h6>
            </div>
            <div class="card-body px-4 pb-4">
                <div class="row g-3 small">
                    <div class="col-md-6">
                        <div class="text-muted">Research Topic</div>
                        <div class="fw-semibold">{{ $consultationRequest->researchTopic?->name ?? '—' }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-muted">Research Title</div>
                        <div class="fw-semibold">{{ $consultationRequest->research_title }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-muted">Research Stage</div>
                        <div class="fw-semibold">{{ $consultationRequest->research_stage ?: '—' }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-muted">Urgency</div>
                        <div class="fw-semibold text-capitalize">{{ $consultationRequest->urgency_level ?: '—' }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-muted">Cover physical consultation charges</div>
                        <div class="fw-semibold">{{ $consultationRequest->cover_charges ?: '—' }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-muted">Preferred communication</div>
                        <div class="fw-semibold">{{ $consultationRequest->communication_mode ?: '—' }}</div>
                    </div>
                    @if($consultationRequest->current_chapter)
                    <div class="col-md-6">
                        <div class="text-muted">Current Chapter/Stage</div>
                        <div class="fw-semibold">{{ $consultationRequest->current_chapter }}</div>
                    </div>
                    @endif
                    @if($consultationRequest->preferred_date)
                    <div class="col-md-3">
                        <div class="text-muted">Preferred Date</div>
                        <div class="fw-semibold">{{ $consultationRequest->preferred_date->format('d M Y') }}</div>
                    </div>
                    @endif
                    @if($consultationRequest->preferred_time)
                    <div class="col-md-3">
                        <div class="text-muted">Preferred Time</div>
                        <div class="fw-semibold">{{ ucfirst($consultationRequest->preferred_time) }}</div>
                    </div>
                    @endif
                    <div class="col-12">
                        <div class="text-muted mb-1">Consultation Purpose</div>
                        <div class="p-3 rounded-2" style="background:#f8f9fb;">{{ $consultationRequest->consultation_purpose }}</div>
                    </div>
                    @if($consultationRequest->student_message)
                    <div class="col-12">
                        <div class="text-muted mb-1">Student's Message</div>
                        <div class="p-3 rounded-2" style="background:#f8f9fb;">{{ $consultationRequest->student_message }}</div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Schedule --}}
        @if($consultationRequest->schedule)
        <div class="card border-0 shadow-sm rounded-3 mb-4" style="border-left:4px solid #1a3a5c !important;">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold"><i class="bi bi-calendar-check me-2 text-primary"></i>Scheduled Visit</h6>
                <a href="{{ route('admin.schedules.show', $consultationRequest->schedule) }}"
                   class="btn btn-sm btn-outline-primary">View Details</a>
            </div>
            <div class="card-body px-4 pb-4">
                @php $sched = $consultationRequest->schedule; @endphp
                <div class="row g-3 small">
                    <div class="col-md-3">
                        <div class="text-muted">Date</div>
                        <div class="fw-semibold">{{ $sched->slot->slot_date->format('D, d M Y') }}</div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-muted">Time</div>
                        <div class="fw-semibold">{{ $sched->slot->time_range }}</div>
                    </div>
                    @if($sched->slot->location)
                    <div class="col-md-3">
                        <div class="text-muted">Location</div>
                        <div class="fw-semibold">{{ $sched->slot->location }}</div>
                    </div>
                    @endif
                    @if($sched->consultant_name)
                    <div class="col-md-3">
                        <div class="text-muted">Consultant</div>
                        <div class="fw-semibold">{{ $sched->consultant_name }}</div>
                    </div>
                    @endif
                    @if($sched->meeting_link)
                    <div class="col-12">
                        <div class="text-muted">Meeting link</div>
                        <a href="{{ $sched->meeting_link }}" target="_blank" rel="noopener noreferrer" class="fw-semibold small text-break">{{ $sched->meeting_link }}</a>
                    </div>
                    @endif
                    @if($sched->scheduledBy)
                    <div class="col-md-4">
                        <div class="text-muted">Scheduled by</div>
                        <div class="fw-semibold">{{ $sched->scheduledBy->name }}</div>
                    </div>
                    @endif
                    <div class="col-md-3">
                        <div class="text-muted">Schedule Status</div>
                        <span class="badge badge-{{ $sched->status }}">{{ ucfirst($sched->status) }}</span>
                    </div>
                </div>
            </div>
        </div>
        @endif

        {{-- Meta Info --}}
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body px-4 py-3">
                <div class="row g-3 small">
                    <div class="col-md-4">
                        <div class="text-muted">Submitted</div>
                        <div class="fw-semibold">{{ $consultationRequest->created_at->format('d M Y, h:i A') }}</div>
                    </div>
                    @if($consultationRequest->reviewer)
                    <div class="col-md-4">
                        <div class="text-muted">Reviewed By</div>
                        <div class="fw-semibold">{{ $consultationRequest->reviewer->name }}</div>
                    </div>
                    @endif
                    @if($consultationRequest->reviewed_at)
                    <div class="col-md-4">
                        <div class="text-muted">Reviewed At</div>
                        <div class="fw-semibold">{{ $consultationRequest->reviewed_at->format('d M Y, h:i A') }}</div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Status Update Modal --}}
<div class="modal fade" id="statusModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('admin.requests.update-status', $consultationRequest) }}">
                @csrf @method('PATCH')
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Update Request Status</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">New Status</label>
                        <select name="status" class="form-select" required>
                            @foreach(['pending','under_review','approved','scheduled','completed','cancelled','no_show'] as $s)
                            <option value="{{ $s }}" {{ $consultationRequest->status === $s ? 'selected' : '' }}>
                                {{ ucfirst(str_replace('_',' ',$s)) }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Admin Notes</label>
                        <textarea name="admin_notes" rows="3" class="form-control"
                                  placeholder="Optional: reason for status change…">{{ $consultationRequest->admin_notes }}</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary fw-semibold">
                        <i class="bi bi-check-circle me-1"></i>Update Status
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
