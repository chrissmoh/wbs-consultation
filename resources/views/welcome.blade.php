@extends('layouts.app')
@section('title', 'WBS – Master\'s Research Consultation')

@push('styles')
<style>
    .hero-section {
        background: linear-gradient(135deg, #ed1b24 0%, #c4121a 60%, #f5f5f5 100%);
        min-height: 520px;
        display: flex;
        align-items: center;
    }
    .feature-card {
        border: none;
        border-radius: 1rem;
        box-shadow: 0 2px 12px rgba(0,0,0,.07);
        transition: transform .2s, box-shadow .2s;
        height: 100%;
    }
    .feature-card:hover { 
        transform: translateY(-4px); 
        box-shadow: 0 8px 24px rgba(237,27,36,.2); 
    }
    .feature-icon {
        width: 56px; height: 56px;
        border-radius: .75rem;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 1rem;
    }
    /* Red-based icon variants */
    .fi-1 { background: #fdecea; color: #ed1b24; }
    .fi-2 { background: #fdecea; color: #c4121a; }
    .fi-3 { background: #fdecea; color: #b71c1c; }
    .fi-4 { background: #fdecea; color: #ed1b24; }
    .fi-5 { background: #fdecea; color: #c4121a; }
    .fi-6 { background: #fdecea; color: #b71c1c; }

    .step-circle {
        width: 48px; height: 48px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-weight: 700;
        font-size: 1.2rem;
        flex-shrink: 0;
    }
    /* Red step variants */
    .step-circle-1 { background: #ed1b24; }
    .step-circle-2 { background: #c4121a; }
    .step-circle-3 { background: #b71c1c; }
</style>
@endpush

@section('content')
{{-- Hero --}}
<section class="hero-section text-white px-4">
    <div class="container py-5">
        <div class="row align-items-center gy-5">
            <div class="col-lg-7">
                <span class="badge mb-3 px-3 py-2 rounded-pill" style="background: rgba(255,255,255,.15); color: #fff; font-size: .8rem;">
                    <i class="bi bi-star-fill me-1"></i>Professional Research Consultation
                </span>
                <h1 class="display-5 fw-bold lh-sm mb-4">
                    Master’s Research Consultation Visit Client <br>
                    <span style="color: #ffffff;">Writing and Business Solutions (WBS)</span>
                </h1>
                <p class="lead opacity-75 mb-4">
                 Thank you for choosing Writing and Business Solutions (WBS).
                 This system is designed to collect your details so we can schedule a physical visit for research consultation
                 (Concept Note, Proposal, Dissertation, Data Analysis, etc.).
                 Please provide accurate information to help us plan efficiently and serve you better.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('consultation.create') }}" class="btn btn-lg px-4 fw-semibold"
                       style="background: #ffffff; color: #ed1b24; border: 2px solid #ed1b24;">
                        <i class="bi bi-pencil-square me-2"></i>Research Consultation
                    </a>
                    <a href="{{ route('consultation.track.form') }}" class="btn btn-lg btn-outline-light px-4">
                        <i class="bi bi-search me-2"></i>Track My Request
                    </a>
                </div>
                <div class="d-flex gap-4 mt-4 opacity-75 small">
                    <span><i class="bi bi-check-circle-fill me-1" style="color:#fff;"></i>Free Consultation</span>
                    <span><i class="bi bi-check-circle-fill me-1" style="color:#fff;"></i>Expert Advisors</span>
                    <span><i class="bi bi-check-circle-fill me-1" style="color:#fff;"></i>Fast Response</span>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-flex justify-content-center">
                <div class="p-4 rounded-3 text-center" style="background: rgba(255,255,255,.1); max-width: 340px;">
                    <i class="bi bi-mortarboard-fill" style="font-size: 5rem; color: #ffffff;"></i>
                    <p class="mt-3 opacity-75 small">Dedicated to supporting Master's research excellence</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Features --}}
<section class="py-5 bg-white">
    <div class="container py-3">
        <div class="text-center mb-5">
            <h2 class="fw-bold">How We Help You Succeed</h2>
            <p class="text-muted">Comprehensive support for every stage of your Master's research journey</p>
        </div>
        <div class="row g-4">
          @foreach([
    [
        'icon' => 'bi-journal-text',
        'title' => 'Assignment',
        'desc' => 'Support with researching, structuring, and writing high-quality academic assignments.'
    ],
    [
        'icon' => 'bi-lightbulb',
        'title' => 'Concept Note',
        'desc' => 'Guidance on developing clear, focused, and compelling concept notes for your research.'
    ],
    [
        'icon' => 'bi-file-earmark-richtext',
        'title' => 'Research',
        'desc' => 'Assistance with conducting research, organizing findings, and writing academic papers.'
    ],
    [
        'icon' => 'bi-bar-chart-line',
        'title' => 'Data Analysis',
        'desc' => 'Help with analyzing data using tools like SPSS, STATA, and other statistical software.'
    ],
    [
        'icon' => 'bi-printer',
        'title' => 'Printing Service',
        'desc' => 'Reliable printing, formatting, and document preparation for academic and professional work.'
    ],
    [
        'icon' => 'bi-chat-dots',
        'title' => 'Proposal Consultation',
        'desc' => 'Expert advice on writing strong research proposals that meet academic standards.'
    ],
] as $feature)
            <div class="col-md-6 col-lg-4">
                <div class="card feature-card p-4">
                    <div class="feature-icon fi-{{ $loop->iteration }}">
                        <i class="bi {{ $feature['icon'] }}"></i>
                    </div>
                    <h5 class="fw-semibold">{{ $feature['title'] }}</h5>
                    <p class="text-muted small mb-0">{{ $feature['desc'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- How it Works --}}
<section class="py-5" style="background: #f5f5f5;">
    <div class="container py-3">
        <div class="text-center mb-5">
            <h2 class="fw-bold">How It Works</h2>
            <p class="text-muted">Simple three-step process to get expert research consultation</p>
        </div>
        <div class="row g-4 justify-content-center">
            @foreach([
                ['step' => '1', 'title' => 'Submit Your Request', 'desc' => 'Fill out our online consultation form with your research details, preferred date, and what assistance you need.'],
                ['step' => '2', 'title' => 'Get Scheduled',       'desc' => 'Our team reviews your request, assigns an expert consultant, and confirms your appointment via email.'],
                ['step' => '3', 'title' => 'Attend & Succeed',    'desc' => 'Meet with your consultant at the scheduled time for a focused, productive research consultation session.'],
            ] as $item)
            <div class="col-md-4">
                <div class="d-flex gap-3">
                    <div class="step-circle text-white step-circle-{{ $item['step'] }}">{{ $item['step'] }}</div>
                    <div>
                        <h5 class="fw-semibold">{{ $item['title'] }}</h5>
                        <p class="text-muted small">{{ $item['desc'] }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="py-5 text-white text-center" style="background: linear-gradient(135deg, #ed1b24, #c4121a);">
    <div class="container py-3">
        <h2 class="fw-bold mb-3">Ready to Get Expert Help?</h2>
        <p class="opacity-75 mb-4">Submit your consultation request today and take the next step in your research journey.</p>
        <a href="{{ route('consultation.create') }}" class="btn btn-lg px-5 fw-semibold"
           style="background: #ffffff; color: #ed1b24;">
            <i class="bi bi-pencil-square me-2"></i>Book Your Consultation
        </a>
    </div>
</section>
@endsection