@extends('layouts.app')
@section('title', 'Payment History - WBS Consultation')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold mb-0" style="color: #1e3a8a;">Payment History</h1>
        <a href="{{ route('payment.select-plan') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i>New Payment
        </a>
    </div>

    @if($payments->count() > 0)
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>ID</th>
                                <th>Plan</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($payments as $payment)
                                <tr>
                                    <td>
                                        <span class="fw-semibold">#{{ str_pad($payment->id, 6, '0', STR_PAD_LEFT) }}</span>
                                    </td>
                                    <td>
                                        <div>
                                            <strong>{{ $payment->paymentPlan?->name ?? 'N/A' }}</strong>
                                            @if($payment->consultationRequest)
                                                <br><small class="text-muted">{{ $payment->consultationRequest->reference_number }}</small>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <span class="fw-bold">${{ number_format($payment->amount, 2) }}</span>
                                    </td>
                                    <td>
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
                                        <span class="badge bg-{{ $color }}">
                                            {{ ucfirst($payment->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <small>{{ $payment->created_at->format('M j, Y') }}</small>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('payment.show', $payment) }}" class="btn btn-outline-primary">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            @if($payment->isCompleted() && $payment->consultationRequest)
                                                <a href="{{ route('consultation.track', $payment->consultationRequest->public_token) }}" 
                                                   class="btn btn-outline-info">
                                                    <i class="bi bi-search"></i>
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-center mt-4">
            {{ $payments->links() }}
        </div>
    @else
        <div class="text-center py-5">
            <div class="mb-4">
                <i class="bi bi-credit-card text-muted" style="font-size: 4rem;"></i>
            </div>
            <h3 class="fw-bold text-muted mb-3">No Payments Yet</h3>
            <p class="text-muted mb-4">You haven't made any payments yet. Start by selecting a consultation plan.</p>
            <a href="{{ route('payment.select-plan') }}" class="btn btn-primary">
                <i class="bi bi-credit-card me-2"></i>Select a Plan
            </a>
        </div>
    @endif
</div>
@endsection
