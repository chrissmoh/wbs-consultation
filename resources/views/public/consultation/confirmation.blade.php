@extends('layouts.app')
@section('title', 'Request Submitted – WBS')

@section('content')
<div class="container py-5" style="max-width: 680px;">
    <div class="text-center mb-4">
        <div class="rounded-circle mx-auto d-flex align-items-center justify-content-center mb-3"
             style="width:80px;height:80px;background:#d1fae5;">
            <i class="bi bi-check-circle-fill text-success" style="font-size:2.5rem;"></i>
        </div>
        <h1 class="fw-bold" style="color:#1a3a5c;">Request Submitted!</h1>
        <p class="text-muted">Your consultation request has been received. We will review it and get back to you shortly.</p>
    </div>

    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-body p-4">
            <div class="text-center mb-4">
                <span class="text-muted small d-block">Reference Number</span>
                <h2 class="fw-bold" style="color:#e8a020; letter-spacing:1px;">{{ $request->reference_number }}</h2>
                <p class="text-muted small">Save this reference number to track your request status.</p>
            </div>
            <hr>
            <div class="row g-3 mt-1">
                <div class="col-sm-6">
                    <div class="text-muted small">Student Name</div>
                    <div class="fw-semibold">{{ $request->student->full_name }}</div>
                </div>
                <div class="col-sm-6">
                    <div class="text-muted small">Email</div>
                    <div class="fw-semibold">{{ $request->student->email }}</div>
                </div>
                <div class="col-sm-6">
                    <div class="text-muted small">Research Topic</div>
                    <div class="fw-semibold">{{ $request->researchTopic->name }}</div>
                </div>
                <div class="col-sm-6">
                    <div class="text-muted small">Urgency Level</div>
                    <div>
                        <span class="badge rounded-pill badge-urgency-{{ $request->urgency_level }}">
                            {{ ucfirst($request->urgency_level) }}
                        </span>
                    </div>
                </div>
                <div class="col-12">
                    <div class="text-muted small">Research Title</div>
                    <div class="fw-semibold">{{ $request->research_title }}</div>
                </div>
                @if($request->preferred_date)
                <div class="col-sm-6">
                    <div class="text-muted small">Preferred Date</div>
                    <div class="fw-semibold">{{ $request->preferred_date->format('d M Y') }}</div>
                </div>
                @endif
                @if($request->preferred_time)
                <div class="col-sm-6">
                    <div class="text-muted small">Preferred Time</div>
                    <div class="fw-semibold">{{ ucfirst($request->preferred_time) }}</div>
                </div>
                @endif
                <div class="col-sm-6">
                    <div class="text-muted small">Status</div>
                    <span class="badge rounded-pill badge-{{ $request->status }}">
                        {{ ucfirst(str_replace('_', ' ', $request->status)) }}
                    </span>
                </div>
                <div class="col-sm-6">
                    <div class="text-muted small">Submitted At</div>
                    <div class="fw-semibold">{{ $request->created_at->format('d M Y, h:i A') }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="alert alert-info rounded-3">
        <i class="bi bi-info-circle-fill me-2"></i>
        <strong>What happens next?</strong> Our team will review your request and contact you at
        <strong>{{ $request->student->email }}</strong> to confirm your consultation appointment.
    </div>

    <div class="d-flex gap-3 justify-content-center mt-4">
        <a href="{{ route('consultation.track', $request->reference_number) }}" class="btn btn-outline-primary">
            <i class="bi bi-search me-1"></i>Track Status
        </a>
        <a href="{{ route('consultation.create') }}" class="btn btn-outline-secondary">
            <i class="bi bi-plus-circle me-1"></i>New Request
        </a>
        <a href="{{ route('home') }}" class="btn" style="background:#1a3a5c;color:#fff;">
            <i class="bi bi-house me-1"></i>Go Home
        </a>
    </div>
</div>
@endsection
