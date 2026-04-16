@extends('layouts.app')
@section('title', 'Select Payment Plan - WBS Consultation')

@section('content')
<div class="container py-5" style="max-width: 900px;">
    <div class="text-center mb-5">
        <h1 class="fw-bold mb-3" style="color: #1e3a8a;">Choose Your Consultation Plan</h1>
        <p class="text-muted">Select the perfect plan for your research consultation needs</p>
    </div>

    @if($consultationRequest)
        <div class="alert alert-info mb-4">
            <i class="bi bi-info-circle me-2"></i>
            <strong>Consultation Request:</strong> {{ $consultationRequest->reference_number }} - 
            {{ $consultationRequest->service_type }}
        </div>
    @endif

    <div class="row g-4">
        @foreach($plans as $plan)
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm {{ $plan->is_featured ? 'border-primary border-2' : '' }}">
                    @if($plan->is_featured)
                        <div class="card-header bg-primary text-white text-center py-2">
                            <small class="fw-bold">MOST POPULAR</small>
                        </div>
                    @endif
                    
                    <div class="card-body d-flex flex-column">
                        <div class="text-center mb-4">
                            <h3 class="card-title fw-bold">{{ $plan->name }}</h3>
                            <div class="mb-2">
                                <span class="display-4 fw-bold text-primary">${{ number_format($plan->price, 0) }}</span>
                                <span class="text-muted">/ {{ $plan->duration_minutes }} min</span>
                            </div>
                            <p class="text-muted small">{{ $plan->description }}</p>
                        </div>

                        @if($plan->features)
                            <ul class="list-unstyled mb-4 flex-grow-1">
                                @foreach($plan->features as $feature)
                                    <li class="mb-2">
                                        <i class="bi bi-check-circle-fill text-success me-2"></i>
                                        {{ $feature }}
                                    </li>
                                @endforeach
                            </ul>
                        @endif

                        <form action="{{ route('payment.checkout') }}" method="POST" class="mt-auto">
                            @csrf
                            <input type="hidden" name="payment_plan_id" value="{{ $plan->id }}">
                            @if($consultationRequest)
                                <input type="hidden" name="consultation_request_id" value="{{ $consultationRequest->id }}">
                            @endif
                            
                            <button type="submit" class="btn {{ $plan->is_featured ? 'btn-primary' : 'btn-outline-primary' }} w-100 fw-semibold">
                                <i class="bi bi-credit-card me-2"></i>
                                Pay {{ $plan->formatted_price }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="text-center mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="bg-light rounded-3 p-4">
                    <h5 class="fw-bold mb-3">Why Choose WBS Consultation?</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="d-flex align-start">
                                <i class="bi bi-shield-check text-primary me-3 mt-1"></i>
                                <div>
                                    <h6 class="fw-semibold">Expert Consultants</h6>
                                    <small class="text-muted">PhD-level researchers with years of experience</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-start">
                                <i class="bi bi-clock text-primary me-3 mt-1"></i>
                                <div>
                                    <h6 class="fw-semibold">Flexible Scheduling</h6>
                                    <small class="text-muted">Book sessions at your convenience</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-start">
                                <i class="bi bi-graph-up text-primary me-3 mt-1"></i>
                                <div>
                                    <h6 class="fw-semibold">Guaranteed Results</h6>
                                    <small class="text-muted">Proven track record of success</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-start">
                                <i class="bi bi-headset text-primary me-3 mt-1"></i>
                                <div>
                                    <h6 class="fw-semibold">Ongoing Support</h6>
                                    <small class="text-muted">Follow-up assistance included</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        transition: all 0.3s ease;
    }
    .display-4 {
        font-size: 2.5rem;
    }
</style>
@endpush
