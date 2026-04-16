@extends('layouts.app')
@section('title', 'Payment Successful - WBS Consultation')

@section('content')
<div class="container py-5" style="max-width: 600px;">
    <div class="text-center">
        <div class="mb-4">
            <div class="rounded-circle bg-success bg-opacity-10 d-inline-flex align-items-center justify-content-center" 
                 style="width: 80px; height: 80px;">
                <i class="bi bi-check-circle-fill text-success" style="font-size: 3rem;"></i>
            </div>
        </div>
        
        <h1 class="fw-bold mb-3" style="color: #1e3a8a;">Payment Successful!</h1>
        <p class="text-muted mb-4">Thank you for choosing WBS Research Consultation</p>
        
        <div class="alert alert-success border-0">
            <i class="bi bi-check-circle-fill me-2"></i>
            <strong>Process Complete!</strong> Your consultation request has been successfully submitted and payment processed.
        </div>
        
        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="text-start">
                            <small class="text-muted d-block">Payment ID</small>
                            <strong>{{ $payment->id }}</strong>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-start">
                            <small class="text-muted d-block">Amount Paid</small>
                            <strong class="text-success">${{ number_format($payment->amount, 2) }}</strong>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-start">
                            <small class="text-muted d-block">Plan</small>
                            <strong>{{ $payment->paymentPlan->name }}</strong>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-start">
                            <small class="text-muted d-block">Payment Date</small>
                            <strong>{{ $payment->paid_at->format('M j, Y H:i') }}</strong>
                        </div>
                    </div>
                </div>
                
                @if($payment->consultationRequest)
                    <div class="border-top pt-3 mt-3">
                        <small class="text-muted d-block">Consultation Request</small>
                        <strong>{{ $payment->consultationRequest->reference_number }}</strong>
                    </div>
                @endif
            </div>
        </div>

        <div class="alert bg-light border-0 rounded-3 mb-4">
            <h5 class="fw-bold mb-3">What happens next?</h5>
            <div class="text-start">
                <div class="d-flex align-items-center mb-2">
                    <span class="badge bg-success rounded-circle me-3" style="width: 24px; height: 24px;">1</span>
                    <span>Confirmation email sent with payment receipt</span>
                </div>
                <div class="d-flex align-items-center mb-2">
                    <span class="badge bg-primary rounded-circle me-3" style="width: 24px; height: 24px;">2</span>
                    <span>Our team will review your consultation request</span>
                </div>
                <div class="d-flex align-items-center mb-2">
                    <span class="badge bg-primary rounded-circle me-3" style="width: 24px; height: 24px;">3</span>
                    <span>You'll receive scheduling details within 24 hours</span>
                </div>
                <div class="d-flex align-items-center">
                    <span class="badge bg-primary rounded-circle me-3" style="width: 24px; height: 24px;">4</span>
                    <span>Attend your consultation and get expert help!</span>
                </div>
            </div>
        </div>

        <div class="text-center mb-4">
            <div class="bg-primary bg-opacity-10 rounded-3 p-3">
                <h6 class="fw-bold text-primary mb-2">Process Complete!</h6>
                <p class="text-muted mb-0">You have successfully completed the consultation request process. No further action is required from your side.</p>
            </div>
        </div>

        <div class="d-flex gap-3 justify-content-center">
            <a href="{{ route('consultation.track.form') }}" class="btn btn-primary">
                <i class="bi bi-search me-2"></i>Track Your Request
            </a>
            <a href="/" class="btn btn-outline-primary">
                <i class="bi bi-house me-2"></i>Back to Home
            </a>
        </div>
    </div>
</div>
@endsection
