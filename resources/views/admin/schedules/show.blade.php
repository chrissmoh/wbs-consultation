@extends('layouts.admin')
@section('title', 'Schedule Details')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.schedules.index') }}">Schedules</a></li>
    <li class="breadcrumb-item active">{{ $schedule->consultationRequest->reference_number }}</li>
@endsection

@section('content')
<div class="page-header d-flex justify-content-between align-items-start flex-wrap gap-3">
    <div>
        <h1>Schedule: {{ $schedule->consultationRequest->reference_number }}</h1>
        <span class="badge rounded-pill badge-{{ $schedule->status }}">{{ ucfirst(str_replace('_',' ',$schedule->status)) }}</span>
    </div>
    @if($schedule->status === 'scheduled')
    <div class="d-flex gap-2 flex-wrap">
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#completeModal">
            <i class="bi bi-check-circle me-1"></i>Mark Completed
        </button>
        <form method="POST" action="{{ route('admin.schedules.no-show', $schedule) }}"
              onsubmit="return confirm('Mark as no-show?')">
            @csrf @method('PATCH')
            <button class="btn btn-outline-secondary">
                <i class="bi bi-person-dash me-1"></i>No Show
            </button>
        </form>
    </div>
    @endif
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                <h6 class="fw-bold"><i class="bi bi-calendar3 me-2 text-primary"></i>Session Details</h6>
            </div>
            <div class="card-body px-4 pb-4">
                <dl class="row mb-0 small">
                    <dt class="col-5 text-muted">Date</dt>
                    <dd class="col-7 fw-semibold">{{ $schedule->slot->slot_date->format('l, d F Y') }}</dd>
                    <dt class="col-5 text-muted">Time</dt>
                    <dd class="col-7 fw-semibold">{{ $schedule->slot->time_range }}</dd>
                    @if($schedule->slot->location)
                    <dt class="col-5 text-muted">Location</dt>
                    <dd class="col-7">{{ $schedule->slot->location }}</dd>
                    @endif
                    @if($schedule->consultant_name)
                    <dt class="col-5 text-muted">Consultant</dt>
                    <dd class="col-7">{{ $schedule->consultant_name }}</dd>
                    @endif
                    @if($schedule->meeting_link)
                    <dt class="col-5 text-muted">Meeting Link</dt>
                    <dd class="col-7"><a href="{{ $schedule->meeting_link }}" target="_blank">Open Link</a></dd>
                    @endif
                    <dt class="col-5 text-muted">Scheduled By</dt>
                    <dd class="col-7">{{ $schedule->scheduledBy->name }}</dd>
                    @if($schedule->completed_at)
                    <dt class="col-5 text-muted">Completed At</dt>
                    <dd class="col-7">{{ $schedule->completed_at->format('d M Y, h:i A') }}</dd>
                    @endif
                </dl>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                <h6 class="fw-bold"><i class="bi bi-person-circle me-2 text-primary"></i>Student & Request</h6>
            </div>
            <div class="card-body px-4 pb-4">
                <dl class="row mb-0 small">
                    <dt class="col-5 text-muted">Student</dt>
                    <dd class="col-7 fw-semibold">{{ $schedule->consultationRequest->student->full_name }}</dd>
                    <dt class="col-5 text-muted">Email</dt>
                    <dd class="col-7">{{ $schedule->consultationRequest->student->email }}</dd>
                    <dt class="col-5 text-muted">Program</dt>
                    <dd class="col-7">{{ $schedule->consultationRequest->student->program }}</dd>
                    <dt class="col-5 text-muted">Topic</dt>
                    <dd class="col-7">{{ $schedule->consultationRequest->researchTopic->name }}</dd>
                    <dt class="col-5 text-muted">Title</dt>
                    <dd class="col-7">{{ $schedule->consultationRequest->research_title }}</dd>
                </dl>
                <div class="mt-3">
                    <a href="{{ route('admin.requests.show', $schedule->consultationRequest) }}"
                       class="btn btn-sm btn-outline-primary">View Full Request</a>
                </div>
            </div>
        </div>
    </div>

    @if($schedule->session_notes || $schedule->outcome)
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                <h6 class="fw-bold"><i class="bi bi-journal-check me-2 text-success"></i>Session Outcome</h6>
            </div>
            <div class="card-body px-4 pb-4 small">
                @if($schedule->session_notes)
                <div class="mb-3">
                    <div class="text-muted fw-semibold mb-1">Session Notes</div>
                    <div class="p-3 rounded-2" style="background:#f8f9fb;">{{ $schedule->session_notes }}</div>
                </div>
                @endif
                @if($schedule->outcome)
                <div>
                    <div class="text-muted fw-semibold mb-1">Outcome & Recommendations</div>
                    <div class="p-3 rounded-2" style="background:#f0fdf4;">{{ $schedule->outcome }}</div>
                </div>
                @endif
            </div>
        </div>
    </div>
    @endif
</div>

{{-- Complete Modal --}}
<div class="modal fade" id="completeModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" action="{{ route('admin.schedules.complete', $schedule) }}">
                @csrf @method('PATCH')
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Complete Consultation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Session Notes</label>
                        <textarea name="session_notes" rows="4" class="form-control"
                                  placeholder="What was discussed during the session…"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Outcome & Recommendations</label>
                        <textarea name="outcome" rows="4" class="form-control"
                                  placeholder="Key recommendations and next steps for the student…"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success fw-semibold">
                        <i class="bi bi-check-circle me-1"></i>Mark as Completed
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
