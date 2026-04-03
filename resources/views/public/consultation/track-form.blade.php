@extends('layouts.app')
@section('title', 'Track Your Request – WBS')

@section('content')
<div class="container py-5" style="max-width: 520px;">
    <div class="text-center mb-4">
        <i class="bi bi-search" style="font-size:3rem;color:#ed1b24e6;"></i>
        <h1 class="fw-bold mt-2" style="color:#ed1b24e6;">Track Your Request</h1>
        <p class="text-muted">Enter your reference number to check the status of your consultation request.</p>
    </div>
    <div class="card border-0 shadow-sm rounded-3 p-4">
        {{-- POST to the lookup route which redirects to the proper track URL --}}
        <form action="{{ route('consultation.track.lookup') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold">Reference Number</label>
                <input type="text" name="reference" class="form-control form-control-lg @error('reference') is-invalid @enderror"
                       placeholder="e.g. WBS-2026-0001" value="{{ old('reference') }}" required>
                @error('reference')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <button type="submit" class="btn btn-lg w-100 fw-semibold" style="background:#ed1b24e6;color:#fff;">
                <i class="bi bi-search me-2"></i>Track Request
            </button>
        </form>
    </div>
    <div class="text-center mt-4">
        <span class="text-muted small">Don't have a reference number? </span>
        <a href="{{ route('consultation.create') }}" class="small">Submit a new request</a>
    </div>
</div>
@endsection
