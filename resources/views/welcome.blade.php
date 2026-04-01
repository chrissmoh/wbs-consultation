@extends('layouts.app')
@section('title', 'WBS – Master\'s Research Consultation')

@push('styles')
<style>
    .hero-section {
        background: linear-gradient(135deg, #1a3a5c 0%, #0f2540 60%, #1a3a5c 100%);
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
    .feature-card:hover { transform: translateY(-4px); box-shadow: 0 8px 24px rgba(0,0,0,.13); }
    .feature-icon {
        width: 56px; height: 56px;
        border-radius: .75rem;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 1rem;
    }
    /* Per-feature icon colour variants — avoids Blade expressions inside style="" */
    .fi-1 { background: #e3f2fd; color: #1565c0; }
    .fi-2 { background: #f3e5f5; color: #6a1b9a; }
    .fi-3 { background: #e8f5e9; color: #2e7d32; }
    .fi-4 { background: #fff3e0; color: #e65100; }
    .fi-5 { background: #fce4ec; color: #880e4f; }
    .fi-6 { background: #e0f7fa; color: #006064; }
    .step-circle {
        width: 48px; height: 48px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-weight: 700;
        font-size: 1.2rem;
        flex-shrink: 0;
    }
    /* Per-step circle colour variants */
    .step-circle-1 { background: #1a3a5c; }
    .step-circle-2 { background: #e8a020; }
    .step-circle-3 { background: #198754; }
</style>
@endpush

@section('content')
{{-- Hero --}}
<section class="hero-section text-white px-4">
    <div class="container py-5">
        <div class="row align-items-center gy-5">
            <div class="col-lg-7">
                <span class="badge mb-3 px-3 py-2 rounded-pill" style="background: rgba(232,160,32,.2); color: #e8a020; font-size: .8rem;">
                    <i class="bi bi-star-fill me-1"></i>Professional Research Consultation
                </span>
                <h1 class="display-5 fw-bold lh-sm mb-4">
                    Expert Guidance for<br>
                    <span style="color: #e8a020;">Master's Research</span>
                </h1>
                <p class="lead opacity-75 mb-4">
                    Writing and Business Solutions (WBS) provides personalised, face-to-face research consultation
                    visits to help Master's students overcome academic challenges and complete their research successfully.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('consultation.create') }}" class="btn btn-lg px-4 fw-semibold"
                       style="background: #e8a020; color: #000;">
                        <i class="bi bi-pencil-square me-2"></i>Book a Consultation
                    </a>
                    <a href="{{ route('consultation.track.form') }}" class="btn btn-lg btn-outline-light px-4">
                        <i class="bi bi-search me-2"></i>Track My Request
                    </a>
                </div>
                <div class="d-flex gap-4 mt-4 opacity-75 small">
                    <span><i class="bi bi-check-circle-fill me-1" style="color:#e8a020;"></i>Free Consultation</span>
                    <span><i class="bi bi-check-circle-fill me-1" style="color:#e8a020;"></i>Expert Advisors</span>
                    <span><i class="bi bi-check-circle-fill me-1" style="color:#e8a020;"></i>Fast Response</span>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-flex justify-content-center">
                <div class="p-4 rounded-3 text-center" style="background: rgba(255,255,255,.08); max-width: 340px;">
                    <i class="bi bi-mortarboard-fill" style="font-size: 5rem; color: #e8a020;"></i>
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
                ['icon' => 'bi-search',           'title' => 'Literature Review',       'desc' => 'Guidance on finding, evaluating, and synthesising academic sources for your research.'],
                ['icon' => 'bi-graph-up',          'title' => 'Research Methodology',    'desc' => 'Expert advice on choosing and applying the right research methods for your study.'],
                ['icon' => 'bi-file-earmark-text', 'title' => 'Thesis Writing',          'desc' => 'Support with structuring, writing, and editing your thesis chapters effectively.'],
                ['icon' => 'bi-bar-chart',         'title' => 'Data Analysis',           'desc' => 'Assistance with SPSS, STATA, NVivo, and other statistical analysis tools.'],
                ['icon' => 'bi-shield-check',      'title' => 'Plagiarism & Ethics',     'desc' => 'Guidance on academic integrity, proper citation, and research ethics compliance.'],
                ['icon' => 'bi-people',            'title' => 'Proposal Development',    'desc' => 'Help crafting compelling research proposals that meet institutional standards.'],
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
<section class="py-5" style="background: #f8f9fb;">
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
<section class="py-5 text-white text-center" style="background: linear-gradient(135deg, #1a3a5c, #0f2540);">
    <div class="container py-3">
        <h2 class="fw-bold mb-3">Ready to Get Expert Help?</h2>
        <p class="opacity-75 mb-4">Submit your consultation request today and take the next step in your research journey.</p>
        <a href="{{ route('consultation.create') }}" class="btn btn-lg px-5 fw-semibold"
           style="background: #e8a020; color: #000;">
            <i class="bi bi-pencil-square me-2"></i>Book Your Consultation
        </a>
    </div>
</section>
@endsection
