@extends('layouts.app')
@section('title', 'Request Status – WBS')

@push('styles')
<style>
    /* Progress timeline — node colour states (avoids Blade expressions inside style="") */
    .tl-node-done    { background: #1a3a5c; color: #fff; }
    .tl-node-active  { background: #e8a020; color: #fff; }
    .tl-node-pending { background: #e5e7eb; color: #9ca3af; }
    /* Connector line colour states */
    .tl-line-done    { background: #1a3a5c; }
    .tl-line-pending { background: #e5e7eb; }
    /* Label colour states */
    .tl-label-done    { color: #1a3a5c; }
    .tl-label-pending { color: #9ca3af; }
</style>
@endpush

@section('content')
<div class="container py-5" style="max-width: 720px;">
    <div class="mb-4 d-flex align-items-center gap-2">
        <a href="{{ route('consultation.track.form') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div>
            <h1 class="fw-bold mb-0" style="color:#1a3a5c;">Request Status</h1>
            <span class="text-muted small">Reference: <strong>{{ $request->reference_number }}</strong></span>
        </div>
    </div>

    {{-- Status Card --}}
    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-body p-4">
            <div class="d-flex align-items-start justify-content-between flex-wrap gap-3">
                <div>
                    <div class="text-muted small">Current Status</div>
                    <span class="badge rounded-pill fs-6 mt-1 badge-{{ $request->status }}">
                        <i class="bi bi-circle-fill me-1" style="font-size:.5rem;"></i>
                        {{ ucfirst(str_replace('_', ' ', $request->status)) }}
                    </span>
                </div>
                <div class="text-end">
                    <div class="text-muted small">Submitted</div>
                    <div class="fw-semibold">{{ $request->created_at->format('d M Y') }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Progress Timeline --}}
    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-3">Progress Timeline</h6>
            @php
                $steps = [
                    'pending'      => ['label' => 'Request Submitted', 'icon' => 'bi-send-check'],
                    'under_review' => ['label' => 'Under Review', 'icon' => 'bi-eye'],
                    'approved'     => ['label' => 'Approved', 'icon' => 'bi-check-circle'],
                    'scheduled'    => ['label' => 'Scheduled', 'icon' => 'bi-calendar-check'],
                    'completed'    => ['label' => 'Completed', 'icon' => 'bi-award'],
                ];
                $order  = array_keys($steps);
                $current = array_search($request->status, $order);
                if ($request->status === 'cancelled') $current = -1;
                if ($request->status === 'no_show') $current = -1;
            @endphp
            <div class="d-flex align-items-center gap-0">
                @foreach($steps as $key => $step)
                @php
                    $idx  = array_search($key, $order);
                    $done = ($current !== false && $current !== -1 && $idx <= $current);
                    $active = ($idx === $current);
                @endphp
                <div class="d-flex align-items-center flex-fill {{ !$loop->last ? 'me-0' : '' }}">
                    <div class="text-center" style="flex-shrink:0;">
                        <div @class([
                                 'rounded-circle mx-auto d-flex align-items-center justify-content-center mb-1',
                                 'tl-node-active'  => $active,
                                 'tl-node-done'    => $done && !$active,
                                 'tl-node-pending' => !$done && !$active,
                             ])
                             style="width:40px;height:40px;font-size:.9rem;">
                            <i class="bi {{ $step['icon'] }}"></i>
                        </div>
                        <div @class(['small', 'tl-label-done' => $done, 'tl-label-pending' => !$done])
                             style="font-size:.65rem;white-space:nowrap;">
                            {{ $step['label'] }}
                        </div>
                    </div>
                    @if(!$loop->last)
                        <div @class([
                                 'flex-fill mx-1',
                                 'tl-line-done'    => $done && $idx < $current,
                                 'tl-line-pending' => !($done && $idx < $current),
                             ])
                             style="height:2px;"></div>
                    @endif
                </div>
                @endforeach
            </div>

            @if($request->status === 'cancelled')
                <div class="alert alert-danger mt-3 mb-0">
                    <i class="bi bi-x-circle-fill me-2"></i>This request has been <strong>cancelled</strong>.
                    @if($request->admin_notes) Reason: {{ $request->admin_notes }} @endif
                </div>
            @elseif($request->status === 'no_show')
                <div class="alert alert-secondary mt-3 mb-0">
                    <i class="bi bi-person-dash-fill me-2"></i>This consultation was marked as <strong>no-show</strong>.
                </div>
            @endif
        </div>
    </div>

    {{-- Details --}}
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-person me-2" style="color:#1a3a5c;"></i>Student Info</h6>
                    <dl class="row mb-0 small">
                        <dt class="col-5 text-muted">Name</dt>
                        <dd class="col-7">{{ $request->student->full_name }}</dd>
                        <dt class="col-5 text-muted">Program</dt>
                        <dd class="col-7">{{ $request->student->program }}</dd>
                        @if($request->student->university)
                        <dt class="col-5 text-muted">University</dt>
                        <dd class="col-7">{{ $request->student->university }}</dd>
                        @endif
                    </dl>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-journal me-2" style="color:#1a3a5c;"></i>Research Info</h6>
                    <dl class="row mb-0 small">
                        <dt class="col-5 text-muted">Topic</dt>
                        <dd class="col-7">{{ $request->researchTopic->name }}</dd>
                        <dt class="col-5 text-muted">Title</dt>
                        <dd class="col-7">{{ $request->research_title }}</dd>
                        <dt class="col-5 text-muted">Urgency</dt>
                        <dd class="col-7">
                            <span class="badge badge-urgency-{{ $request->urgency_level }}">{{ ucfirst($request->urgency_level) }}</span>
                        </dd>
                    </dl>
                </div>
            </div>
        </div>

        @if($request->schedule)
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-3" style="border-left:4px solid #1a3a5c !important;">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-calendar-check me-2" style="color:#1a3a5c;"></i>Consultation Schedule</h6>
                    <div class="row g-3 small">
                        <div class="col-sm-4">
                            <div class="text-muted">Date</div>
                            <div class="fw-semibold">{{ $request->schedule->slot->slot_date->format('D, d M Y') }}</div>
                        </div>
                        <div class="col-sm-4">
                            <div class="text-muted">Time</div>
                            <div class="fw-semibold">{{ $request->schedule->slot->time_range }}</div>
                        </div>
                        @if($request->schedule->slot->location)
                        <div class="col-sm-4">
                            <div class="text-muted">Location</div>
                            <div class="fw-semibold">{{ $request->schedule->slot->location }}</div>
                        </div>
                        @endif
                        @if($request->schedule->consultant_name)
                        <div class="col-sm-4">
                            <div class="text-muted">Consultant</div>
                            <div class="fw-semibold">{{ $request->schedule->consultant_name }}</div>
                        </div>
                        @endif
                        @if($request->schedule->meeting_link)
                        <div class="col-12">
                            <div class="text-muted">Meeting Link</div>
                            <a href="{{ $request->schedule->meeting_link }}" target="_blank" class="fw-semibold">
                                {{ $request->schedule->meeting_link }}
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>

    <div class="text-center mt-4">
        <a href="{{ route('consultation.create') }}" class="btn btn-outline-primary">
            <i class="bi bi-plus-circle me-1"></i>Submit Another Request
        </a>
    </div>
</div>
@endsection
