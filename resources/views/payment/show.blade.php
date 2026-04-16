@extends('layouts.app')
@section('title', 'Payment Details - WBS Consultation')

@section('content')
<div class="container py-5" style="max-width: 800px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold mb-0" style="color: #1e3a8a;">Payment Details</h1>
        <a href="{{ route('payment.history') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Back to History
        </a>
    </div>

    <div class="row g-4">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0 fw-bold">Payment Information</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="text-muted small">Payment ID</label>
                            <div class="fw-semibold">#{{ str_pad($payment->id, 6, '0', STR_PAD_LEFT) }}</div>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">Status</label>
                            <div>
                                @php
                                    $statusColors = [
                                        'pending' => 'warning',
                                        'processing' => 'info',
                                        'completed' => 'success',
                                        'failed' => 'danger',
                                        'refunded' => 'secondary'
                                    ];
                                    $color = $statusColors[$payment->status] ?? 'secondary';
                                @endphp
                                <span class="badge bg-{{ $color }} fs-6">
                                    {{ ucfirst($payment->status) }}
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">Amount</label>
                            <div class="fw-bold text-success fs-5">${{ number_format($payment->amount, 2) }}</div>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">Payment Method</label>
                            <div class="fw-semibold">{{ ucfirst($payment->payment_method) }}</div>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">Created Date</label>
                            <div class="fw-semibold">{{ $payment->created_at->format('M j, Y H:i') }}</div>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">Paid Date</label>
                            <div class="fw-semibold">{{ $payment->paid_at?->format('M j, Y H:i') ?? 'Not paid yet' }}</div>
                        </div>
                    </div>
                </div>
            </div>

            @if($payment->consultationRequest)
                <div class="card border-0 shadow-sm rounded-3 mb-4">
                    <div class="card-header bg-light">
                        <h5 class="mb-0 fw-bold">Consultation Request</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="text-muted small">Reference Number</label>
                                <div class="fw-semibold">{{ $payment->consultationRequest->reference_number }}</div>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted small">Service Type</label>
                                <div class="fw-semibold">{{ $payment->consultationRequest->service_type }}</div>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted small">Client Name</label>
                                <div class="fw-semibold">{{ $payment->consultationRequest->name }}</div>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted small">Request Status</label>
                                <div>
                                    <span class="badge bg-info">{{ ucfirst($payment->consultationRequest->status) }}</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-3">
                            <a href="{{ route('consultation.track', $payment->consultationRequest->public_token) }}" 
                               class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-search me-2"></i>Track Request
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0 fw-bold">Plan Details</h5>
                </div>
                <div class="card-body">
                    @if($payment->paymentPlan)
                        <h6 class="fw-bold text-primary">{{ $payment->paymentPlan->name }}</h6>
                        <p class="text-muted small">{{ $payment->paymentPlan->description }}</p>
                        
                        <div class="mb-3">
                            <label class="text-muted small">Duration</label>
                            <div class="fw-semibold">{{ $payment->paymentPlan->duration_minutes }} minutes</div>
                        </div>
                        
                        @if($payment->paymentPlan->features)
                            <label class="text-muted small d-block">Features</label>
                            <ul class="list-unstyled small">
                                @foreach($payment->paymentPlan->features as $feature)
                                    <li class="mb-1">
                                        <i class="bi bi-check-circle-fill text-success me-2"></i>
                                        {{ $feature }}
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    @else
                        <p class="text-muted">No plan associated with this payment</p>
                    @endif
                </div>
            </div>

            @if($payment->notes)
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-header bg-light">
                        <h5 class="mb-0 fw-bold">Notes</h5>
                    </div>
                    <div class="card-body">
                        <p class="text-muted small">{{ $payment->notes }}</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
