@extends('layouts.admin')
@section('title', 'Schedule Consultation')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.requests.index') }}">Requests</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.requests.show', $consultationRequest) }}">{{ $consultationRequest->reference_number }}</a></li>
    <li class="breadcrumb-item active">Schedule</li>
@endsection

@section('content')
<div class="page-header">
    <h1><i class="bi bi-calendar-plus me-2"></i>Schedule Consultation</h1>
    <p class="text-muted small mb-0">Assign a time slot for: <strong>{{ $consultationRequest->reference_number }}</strong></p>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                <h6 class="fw-bold">Request Summary</h6>
            </div>
            <div class="card-body px-4 pb-4 small">
                <dl class="row mb-0">
                    <dt class="col-5 text-muted">Student</dt>
                    <dd class="col-7 fw-semibold">{{ $consultationRequest->student->full_name }}</dd>
                    <dt class="col-5 text-muted">Program</dt>
                    <dd class="col-7">{{ $consultationRequest->student->program }}</dd>
                    <dt class="col-5 text-muted">Topic</dt>
                    <dd class="col-7">{{ $consultationRequest->researchTopic->name }}</dd>
                    <dt class="col-5 text-muted">Urgency</dt>
                    <dd class="col-7">
                        <span class="badge badge-urgency-{{ $consultationRequest->urgency_level }}">
                            {{ ucfirst($consultationRequest->urgency_level) }}
                        </span>
                    </dd>
                    @if($consultationRequest->preferred_date)
                    <dt class="col-5 text-muted">Preferred</dt>
                    <dd class="col-7">{{ $consultationRequest->preferred_date->format('d M Y') }}
                        ({{ ucfirst($consultationRequest->preferred_time ?? '') }})</dd>
                    @endif
                </dl>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                <h6 class="fw-bold">Assign Slot & Consultant</h6>
            </div>
            <div class="card-body px-4 pb-4">
                <form method="POST" action="{{ route('admin.schedules.store') }}">
                    @csrf
                    <input type="hidden" name="consultation_request_id" value="{{ $consultationRequest->id }}">

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Select Available Slot <span class="text-danger">*</span></label>
                        @if($availableSlots->isEmpty())
                            <div class="alert alert-warning">
                                <i class="bi bi-exclamation-triangle me-2"></i>
                                No available slots. <a href="{{ route('admin.slots.create') }}">Create a new slot</a>.
                            </div>
                        @else
                        <div class="row g-2">
                            @foreach($availableSlots->groupBy(fn($s) => $s->slot_date->format('Y-m-d')) as $date => $slots)
                            <div class="col-12">
                                <div class="fw-semibold text-muted small mb-1">
                                    {{ \Carbon\Carbon::parse($date)->format('l, d F Y') }}
                                </div>
                                @foreach($slots as $slot)
                                <div class="form-check border rounded-2 p-3 mb-2">
                                    <input class="form-check-input" type="radio" name="consultation_slot_id"
                                           id="slot{{ $slot->id }}" value="{{ $slot->id }}"
                                           {{ old('consultation_slot_id') == $slot->id ? 'checked' : '' }} required>
                                    <label class="form-check-label w-100" for="slot{{ $slot->id }}">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <strong>{{ $slot->time_range }}</strong>
                                                @if($slot->location)
                                                    <span class="text-muted ms-2 small">
                                                        <i class="bi bi-geo-alt"></i> {{ $slot->location }}
                                                    </span>
                                                @endif
                                            </div>
                                            <span class="badge bg-light text-muted small">
                                                {{ $slot->remaining_capacity }} spot(s) left
                                            </span>
                                        </div>
                                    </label>
                                </div>
                                @endforeach
                            </div>
                            @endforeach
                        </div>
                        @error('consultation_slot_id')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                        @endif
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Consultant Name</label>
                        <input type="text" name="consultant_name" class="form-control"
                               value="{{ old('consultant_name') }}" placeholder="Assigned consultant's name">
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Meeting Link (optional)</label>
                        <input type="url" name="meeting_link" class="form-control"
                               value="{{ old('meeting_link') }}" placeholder="https://meet.google.com/…">
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary fw-semibold px-4" {{ $availableSlots->isEmpty() ? 'disabled' : '' }}>
                            <i class="bi bi-calendar-check me-2"></i>Confirm Schedule
                        </button>
                        <a href="{{ route('admin.requests.show', $consultationRequest) }}" class="btn btn-outline-secondary">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
