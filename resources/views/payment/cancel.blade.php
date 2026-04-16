@extends('layouts.app')
@section('title', 'Payment Cancelled - WBS Consultation')

@section('content')
<div class="container py-5" style="max-width: 600px;">
    <div class="text-center">
        <div class="mb-4">
            <div class="rounded-circle bg-warning bg-opacity-10 d-inline-flex align-items-center justify-content-center" 
                 style="width: 80px; height: 80px;">
                <i class="bi bi-x-circle-fill text-warning" style="font-size: 3rem;"></i>
            </div>
        </div>
        
        <h1 class="fw-bold mb-3" style="color: #1e3a8a;">Payment Cancelled</h1>
        <p class="text-muted mb-4">Your payment was cancelled. No charges were made.</p>
        
        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">Don't worry!</h5>
                <p class="text-muted mb-3">
                    You can try again anytime. Your consultation request is still saved and you can complete the payment later.
                </p>
                
                <div class="d-flex gap-3 justify-content-center">
                    <a href="{{ route('payment.select-plan') }}" class="btn btn-primary">
                        <i class="bi bi-credit-card me-2"></i>Try Payment Again
                    </a>
                    <a href="{{ route('consultation.track.form') }}" class="btn btn-outline-primary">
                        <i class="bi bi-search me-2"></i>Track Your Request
                    </a>
                </div>
            </div>
        </div>

        <div class="text-center">
            <p class="text-muted small mb-3">
                <i class="bi bi-question-circle me-1"></i>
                Need help? Contact our support team
            </p>
            <div class="d-flex justify-content-center gap-3">
                <a href="mailto:support@wbsresearch.com" class="text-primary text-decoration-none">
                    <i class="bi bi-envelope me-1"></i>support@wbsresearch.com
                </a>
                <a href="tel:+255123456789" class="text-primary text-decoration-none">
                    <i class="bi bi-telephone me-1"></i>+255 123 456 789
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
