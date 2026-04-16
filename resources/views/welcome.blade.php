@extends('layouts.app')
@section('title', 'WBS – Master\'s Research Consultation')
@section('main_class', 'p-0')

@push('styles')
<style>
    .hero-section {
        position: relative;
        overflow: hidden;
        min-height: 560px;
        display: flex;
        align-items: center;
        background:
            radial-gradient(ellipse 90% 70% at 10% 20%, rgba(232, 160, 32, 0.18) 0%, transparent 55%),
            radial-gradient(ellipse 60% 50% at 90% 80%, rgba(217, 31, 42, 0.35) 0%, transparent 50%),
            linear-gradient(155deg, #0c1f33 0%, #153a5c 32%, #5c1219 78%, #9b1420 100%);
    }
    .hero-section::before {
        content: '';
        position: absolute;
        inset: 0;
        background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        opacity: 1;
        pointer-events: none;
    }
    .hero-section .container { position: relative; z-index: 1; }
    .hero-kicker {
        display: inline-flex;
        align-items: center;
        gap: .5rem;
        padding: .45rem 1rem;
        border-radius: 100px;
        font-size: .78rem;
        font-weight: 600;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: rgba(255,255,255,.95);
        background: rgba(255,255,255,.1);
        border: 1px solid rgba(255,255,255,.18);
        backdrop-filter: blur(8px);
    }
    .hero-title {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 700;
        font-size: clamp(1.85rem, 4vw, 2.65rem);
        line-height: 1.15;
        color: #fff;
        letter-spacing: -0.02em;
    }
    .hero-title .hero-title-accent {
        color: var(--wbs-accent-soft);
        font-style: italic;
        font-weight: 600;
    }
    .hero-lead {
        font-size: 1.05rem;
        line-height: 1.65;
        color: rgba(255,255,255,.82);
        max-width: 36rem;
    }
    .btn-hero-primary {
        background: #fff !important;
        color: var(--wbs-primary-deep) !important;
        border: none !important;
        font-weight: 700 !important;
        padding: .85rem 1.5rem !important;
        border-radius: .65rem !important;
        box-shadow: 0 8px 28px rgba(0,0,0,.2);
        transition: transform .2s, box-shadow .2s;
    }
    .btn-hero-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 36px rgba(0,0,0,.28);
        color: var(--wbs-navy) !important;
    }
    .btn-hero-outline {
        border: 2px solid rgba(255,255,255,.45) !important;
        color: #fff !important;
        font-weight: 600 !important;
        padding: .8rem 1.45rem !important;
        border-radius: .65rem !important;
        background: rgba(255,255,255,.06) !important;
        backdrop-filter: blur(6px);
    }
    .btn-hero-outline:hover {
        background: rgba(255,255,255,.14) !important;
        border-color: rgba(255,255,255,.65) !important;
        color: #fff !important;
    }
    .hero-trust {
        color: rgba(255,255,255,.75);
        font-size: .88rem;
        font-weight: 500;
    }
    .hero-trust i { color: var(--wbs-accent-soft); }
    .hero-visual {
        border-radius: 1.25rem;
        padding: 2.25rem 1.75rem;
        text-align: center;
        background: linear-gradient(145deg, rgba(255,255,255,.12) 0%, rgba(255,255,255,.04) 100%);
        border: 1px solid rgba(255,255,255,.16);
        box-shadow: 0 20px 50px rgba(0,0,0,.25);
        backdrop-filter: blur(12px);
        max-width: 320px;
        margin: 0 auto;
    }
    .hero-visual i {
        font-size: 4.5rem;
        color: var(--wbs-accent-soft);
        filter: drop-shadow(0 4px 12px rgba(0,0,0,.2));
    }

    .section-heading {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 700;
        color: var(--wbs-navy);
        letter-spacing: -0.02em;
    }
    .feature-card {
        border: 1px solid rgba(15, 39, 68, 0.08);
        border-radius: 1.1rem;
        box-shadow: 0 4px 24px rgba(12, 31, 51, 0.06);
        transition: transform .22s ease, box-shadow .22s ease, border-color .22s ease;
        height: 100%;
        background: #fff;
    }
    .feature-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 16px 40px rgba(217, 31, 42, 0.12);
        border-color: rgba(232, 160, 32, 0.35);
    }
    .feature-icon {
        width: 56px; height: 56px;
        border-radius: .85rem;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.45rem;
        margin-bottom: 1rem;
    }
    .fi-1 { background: linear-gradient(135deg, #fff5eb, #fde8d4); color: #c41e2a; }
    .fi-2 { background: linear-gradient(135deg, #eef4ff, #dce8ff); color: #153a5c; }
    .fi-3 { background: linear-gradient(135deg, #fdf2f2, #fad4d6); color: #b01018; }
    .fi-4 { background: linear-gradient(135deg, #f0fdf4, #d9f5e3); color: #166534; }
    .fi-5 { background: linear-gradient(135deg, #faf5ff, #ede4ff); color: #5b21b6; }
    .fi-6 { background: linear-gradient(135deg, #fffbeb, #fef3c7); color: #b45309; }

    .step-circle {
        width: 50px; height: 50px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-weight: 800;
        font-size: 1.15rem;
        flex-shrink: 0;
        font-family: 'Fraunces', Georgia, serif;
    }
    .step-circle-1 { background: linear-gradient(135deg, var(--wbs-accent), #d4920e); color: #1a1204; }
    .step-circle-2 { background: linear-gradient(135deg, var(--wbs-navy-mid), var(--wbs-navy)); color: #fff; }
    .step-circle-3 { background: linear-gradient(135deg, var(--wbs-primary), var(--wbs-primary-deep)); color: #fff; }

    .contact-card {
        border: 1px solid rgba(15, 39, 68, 0.08);
        border-radius: 1.1rem;
        padding: 1.35rem 1.25rem;
        height: 100%;
        background: #fff;
        box-shadow: 0 4px 20px rgba(12, 31, 51, 0.05);
        transition: box-shadow .2s, border-color .2s;
    }
    .contact-card:hover {
        box-shadow: 0 12px 32px rgba(12, 31, 51, 0.08);
        border-color: rgba(232, 160, 32, 0.3);
    }
    .contact-card .cc-icon {
        width: 48px; height: 48px;
        border-radius: .75rem;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.25rem;
        margin-bottom: .85rem;
        background: linear-gradient(135deg, #fff5eb, #fde8d4);
        color: var(--wbs-primary-deep);
    }

    /* ── Home announcements band ─────────────────────────────────── */
    .home-announcements {
        position: relative;
        overflow: hidden;
        background:
            radial-gradient(ellipse 85% 55% at 92% 8%, rgba(217, 31, 42, 0.09) 0%, transparent 52%),
            radial-gradient(ellipse 70% 45% at 5% 95%, rgba(21, 58, 92, 0.1) 0%, transparent 48%),
            radial-gradient(ellipse 50% 35% at 50% 50%, rgba(232, 160, 32, 0.06) 0%, transparent 55%),
            linear-gradient(168deg, #fffcf8 0%, #f0f3f8 42%, #faf6f1 100%);
        border-bottom: 1px solid rgba(15, 39, 68, 0.07);
    }
    .home-announcements::before {
        content: '';
        position: absolute;
        inset: 0;
        background-image: url("data:image/svg+xml,%3Csvg width='72' height='72' viewBox='0 0 72 72' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath fill='%230c1f33' fill-opacity='0.035' d='M36 0L45 18h18l-14 11 5 18-18-11-18 11 5-18L9 18h18L36 0z'/%3E%3C/svg%3E");
        background-size: 72px 72px;
        pointer-events: none;
    }
    .home-announcements .container { position: relative; z-index: 1; }
    .home-announcements-intro {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-start;
        gap: 1rem 1.5rem;
        margin-bottom: 2rem;
        padding-bottom: 1.25rem;
        border-bottom: 1px solid rgba(15, 39, 68, 0.08);
    }
    .home-announcements-intro .ann-intro-icon {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.35rem;
        flex-shrink: 0;
        background: linear-gradient(135deg, #fff 0%, #fff5eb 45%, #fde8d4 100%);
        color: var(--wbs-primary-deep);
        border: 1px solid rgba(217, 31, 42, 0.15);
        box-shadow: 0 8px 24px rgba(12, 31, 51, 0.08), inset 0 1px 0 rgba(255,255,255,.9);
    }
    .home-announcements-intro h2 {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 700;
        font-size: clamp(1.35rem, 2.5vw, 1.75rem);
        color: var(--wbs-navy);
        letter-spacing: -0.02em;
        margin: 0 0 .35rem;
        line-height: 1.2;
    }
    .home-announcements-intro .ann-intro-lead {
        font-size: .9rem;
        color: var(--wbs-muted);
        margin: 0;
        max-width: 36rem;
        line-height: 1.5;
    }
    .ann-count-pill {
        margin-left: auto;
        align-self: center;
        font-size: .72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .1em;
        padding: .45rem .85rem;
        border-radius: 100px;
        background: rgba(12, 31, 51, 0.06);
        color: var(--wbs-navy);
        border: 1px solid rgba(15, 39, 68, 0.1);
    }
    @media (max-width: 575.98px) {
        .ann-count-pill { margin-left: 0; }
    }

    .ann-cards-row { --ann-stagger: 0.07s; }
    @keyframes ann-rise {
        from { opacity: 0; transform: translateY(18px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @media (prefers-reduced-motion: reduce) {
        @keyframes ann-rise {
            from { opacity: 0; }
            to { opacity: 1; }
        }
    }

    .home-announcement-card {
        position: relative;
        height: 100%;
        border-radius: 1.15rem;
        border: 1px solid rgba(15, 39, 68, 0.09);
        background: #fff;
        padding: 0;
        overflow: hidden;
        box-shadow:
            0 4px 6px rgba(12, 31, 51, 0.03),
            0 12px 32px rgba(12, 31, 51, 0.07);
        transition: transform .28s ease, box-shadow .28s ease, border-color .28s ease;
        animation: ann-rise .58s cubic-bezier(.22, 1, .36, 1) backwards;
    }
    .ann-cards-row .col:nth-child(1) .home-announcement-card { animation-delay: calc(var(--ann-stagger) * 1); }
    .ann-cards-row .col:nth-child(2) .home-announcement-card { animation-delay: calc(var(--ann-stagger) * 2); }
    .ann-cards-row .col:nth-child(3) .home-announcement-card { animation-delay: calc(var(--ann-stagger) * 3); }
    .ann-cards-row .col:nth-child(4) .home-announcement-card { animation-delay: calc(var(--ann-stagger) * 4); }
    .ann-cards-row .col:nth-child(5) .home-announcement-card { animation-delay: calc(var(--ann-stagger) * 5); }
    .ann-cards-row .col:nth-child(6) .home-announcement-card { animation-delay: calc(var(--ann-stagger) * 6); }
    @media (prefers-reduced-motion: reduce) {
        .home-announcement-card { animation: none; }
    }
    .home-announcement-card:hover {
        transform: translateY(-4px);
        box-shadow:
            0 8px 12px rgba(12, 31, 51, 0.05),
            0 20px 48px rgba(217, 31, 42, 0.1);
        border-color: rgba(217, 31, 42, 0.18);
    }
    .home-announcement-card .ann-card-accent {
        height: 4px;
        width: 100%;
        background: linear-gradient(90deg, var(--wbs-accent) 0%, #e8a020 50%, var(--wbs-primary) 100%);
    }
    .home-announcement-card.ann-cat-general .ann-card-accent {
        background: linear-gradient(90deg, #e8a020 0%, #f59e0b 40%, #d91f2a 100%);
    }
    .home-announcement-card.ann-cat-academic .ann-card-accent {
        background: linear-gradient(90deg, #1d4ed8 0%, #3b82f6 50%, #60a5fa 100%);
    }
    .home-announcement-card.ann-cat-deadline .ann-card-accent {
        background: linear-gradient(90deg, #c2410c 0%, #ea580c 55%, #fb923c 100%);
    }
    .home-announcement-card.ann-cat-event .ann-card-accent {
        background: linear-gradient(90deg, #5b21b6 0%, #7c3aed 50%, #a78bfa 100%);
    }
    .home-announcement-card.ann-cat-system .ann-card-accent {
        background: linear-gradient(90deg, #334155 0%, #64748b 55%, #94a3b8 100%);
    }
    .home-announcement-card .ann-card-inner {
        padding: 1.15rem 1.35rem 1.35rem;
    }
    .home-announcement-card .ann-card-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: .75rem;
        margin-bottom: .85rem;
        flex-wrap: wrap;
    }
    .home-announcement-card .ann-category {
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        font-size: .62rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .1em;
        color: var(--wbs-primary-deep);
        background: rgba(217, 31, 42, 0.08);
        padding: .28rem .65rem;
        border-radius: 100px;
        border: 1px solid rgba(217, 31, 42, 0.12);
    }
    .home-announcement-card.ann-cat-academic .ann-category { color: #1e40af; background: rgba(37, 99, 235, 0.1); border-color: rgba(37, 99, 235, 0.15); }
    .home-announcement-card.ann-cat-deadline .ann-category { color: #9a3412; background: rgba(234, 88, 12, 0.1); border-color: rgba(234, 88, 12, 0.18); }
    .home-announcement-card.ann-cat-event .ann-category { color: #5b21b6; background: rgba(124, 58, 237, 0.1); border-color: rgba(124, 58, 237, 0.18); }
    .home-announcement-card.ann-cat-system .ann-category { color: #475569; background: rgba(100, 116, 139, 0.12); border-color: rgba(100, 116, 139, 0.2); }
    .home-announcement-card .ann-index {
        font-family: 'Fraunces', Georgia, serif;
        font-size: .95rem;
        font-weight: 700;
        color: rgba(15, 39, 68, 0.2);
        letter-spacing: 0.02em;
        line-height: 1;
        user-select: none;
    }
    .home-announcement-card h3 {
        font-family: 'Fraunces', Georgia, serif;
        font-size: clamp(1.05rem, 2vw, 1.2rem);
        font-weight: 700;
        color: var(--wbs-navy);
        margin: 0 0 .65rem;
        line-height: 1.35;
        letter-spacing: -0.02em;
    }
    .home-announcement-card .ann-body {
        font-size: .9rem;
        color: var(--wbs-muted);
        line-height: 1.6;
        margin: 0;
        white-space: pre-wrap;
    }
    /* Featured single card: slightly larger type */
    .ann-cards-row.ann-single .home-announcement-card .ann-card-inner { padding: 1.35rem 1.5rem 1.55rem; }
    .ann-cards-row.ann-single .home-announcement-card h3 { font-size: clamp(1.2rem, 2.4vw, 1.45rem); }
    .ann-cards-row.ann-single .home-announcement-card .ann-body { font-size: .95rem; }

    .home-section-muted { background: var(--wbs-cream) !important; }
    .home-cta-section {
        background: linear-gradient(120deg, #0c1f33 0%, #153a5c 40%, #8f1520 88%, #d91f2a 100%) !important;
        position: relative;
        overflow: hidden;
    }
    .home-cta-section::after {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 55%;
        height: 200%;
        background: radial-gradient(circle, rgba(232,160,32,0.15) 0%, transparent 65%);
        pointer-events: none;
    }
    .home-cta-section .container { position: relative; z-index: 1; }
    .btn-cta-home {
        background: var(--wbs-accent) !important;
        color: #1a1204 !important;
        font-weight: 700 !important;
        border: none !important;
        border-radius: .65rem !important;
        padding: .9rem 2rem !important;
        box-shadow: 0 8px 28px rgba(0,0,0,.25);
    }
    .btn-cta-home:hover { filter: brightness(1.08); color: #0c0a06 !important; }
</style>
@endpush

@php
    $contact = config('wbs_contact', []);
    $cPhone = $contact['phone'] ?? '';
    $cEmail = $contact['email'] ?? '';
    $cAddress = $contact['address'] ?? '';
    $cHours = $contact['hours'] ?? '';
    $cTelHref = $cPhone !== '' && $cPhone !== null
        ? 'tel:'.preg_replace('/[^0-9+]/', '', $cPhone)
        : '';
@endphp

@section('content')
{{-- Hero --}}
<section class="hero-section text-white px-4">
    <div class="container py-5">
        <div class="row align-items-center gy-5">
            <div class="col-lg-7">
                <p class="hero-kicker mb-3">
                    <i class="bi bi-star-fill" style="color: var(--wbs-accent-soft);"></i>
                    Professional research consultation
                </p>
                <h1 class="hero-title mb-4">
                    Master’s research consultation visits, planned with care.<br>
                    <span class="hero-title-accent">Writing and Business Solutions (WBS)</span>
                </h1>
                <p class="hero-lead mb-4">
                    Thank you for choosing WBS. Use this site to submit your details and request a physical consultation visit
                    for your concept note, proposal, dissertation, data analysis, and more—so we can plan efficiently and serve you better.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="/" class="btn btn-lg btn-hero-primary">
                        <i class="bi bi-pencil-square me-2"></i>Research consultation
                    </a>
                    <a href="{{ route('consultation.create') }}" class="btn btn-lg btn-hero-primary">
                        <i class="bi bi-calendar-check me-2"></i>Request consultation
                    </a>
                    <a href="{{ route('consultation.track.form') }}" class="btn btn-lg btn-hero-outline">
                        <i class="bi bi-search me-2"></i>Track my request
                    </a>
                </div>
                <div class="d-flex flex-wrap gap-4 mt-4 hero-trust">
                    <span><i class="bi bi-check-circle-fill me-1"></i>Free consultation</span>
                    <span><i class="bi bi-check-circle-fill me-1"></i>Expert advisors</span>
                    <span><i class="bi bi-check-circle-fill me-1"></i>Fast response</span>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-flex justify-content-center">
                <div class="hero-visual">
                    <i class="bi bi-mortarboard-fill d-block"></i>
                    <p class="mt-4 mb-0 small" style="color: rgba(255,255,255,.85); line-height: 1.5;">
                        Dedicated to supporting Master’s research excellence across every stage of your journey.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

@if($announcements->isNotEmpty())
@php
    $annCount = $announcements->count();
    $annCategoryIcons = [
        'general' => 'megaphone-fill',
        'academic' => 'journal-bookmark-fill',
        'deadline' => 'calendar2-event-fill',
        'event' => 'calendar2-week',
        'system' => 'gear-fill',
    ];
@endphp
<section class="home-announcements" id="announcements" aria-labelledby="home-ann-heading">
    <div class="container py-5 px-3 px-md-4">
        <header class="home-announcements-intro">
            <span class="ann-intro-icon" aria-hidden="true"><i class="bi bi-megaphone-fill"></i></span>
            <div class="flex-grow-1 min-w-0">
                <h2 id="home-ann-heading">Announcements</h2>
                <p class="ann-intro-lead">
                    @if($annCount === 1)
                        The latest notice from WBS for your Master’s research journey.
                    @else
                        Deadlines, events, and notices from WBS—ordered for quick scanning. Use the grid below to read each update.
                    @endif
                </p>
            </div>
            @if($annCount > 1)
                <span class="ann-count-pill">{{ $annCount }} updates</span>
            @endif
        </header>

        <div class="row g-4 ann-cards-row {{ $annCount === 1 ? 'justify-content-center ann-single' : '' }}">
            @foreach($announcements as $ann)
                @php
                    $annCat = $ann->category ?: 'general';
                    $annIcon = $annCategoryIcons[$annCat] ?? 'megaphone-fill';
                @endphp
                <div class="col-12 {{ $annCount === 1 ? 'col-lg-10 col-xl-8' : 'col-lg-6' }}">
                    <article class="home-announcement-card ann-cat-{{ $annCat }}"
                             aria-labelledby="ann-title-{{ $ann->id }}">
                        <div class="ann-card-accent" aria-hidden="true"></div>
                        <div class="ann-card-inner">
                            <div class="ann-card-head">
                                <span class="ann-category">
                                    <i class="bi bi-{{ $annIcon }}" aria-hidden="true"></i>{{ $ann->categoryLabel() }}
                                </span>
                                @if($annCount > 1)
                                    <span class="ann-index" aria-hidden="true">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                @endif
                            </div>
                            <h3 id="ann-title-{{ $ann->id }}">{{ $ann->title }}</h3>
                            <p class="ann-body">{{ $ann->body }}</p>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Features --}}
<section class="py-5 bg-white">
    <div class="container py-3">
        <div class="text-center mb-5">
            <h2 class="section-heading display-6 mb-2">How we help you succeed</h2>
            <p class="text-muted mb-0 mx-auto" style="max-width: 32rem;">Comprehensive support for every stage of your Master’s research journey.</p>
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
                    <h5 class="fw-bold mb-2" style="color: var(--wbs-navy);">{{ $feature['title'] }}</h5>
                    <p class="small mb-0" style="color: var(--wbs-muted);">{{ $feature['desc'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- How it Works --}}
<section class="py-5 home-section-muted">
    <div class="container py-3">
        <div class="text-center mb-5">
            <h2 class="section-heading display-6 mb-2">How it works</h2>
            <p class="text-muted mb-0">A simple three-step path to expert research consultation.</p>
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
                        <h5 class="fw-bold mb-2" style="color: var(--wbs-navy);">{{ $item['title'] }}</h5>
                        <p class="small mb-0" style="color: var(--wbs-muted);">{{ $item['desc'] }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Contact --}}
<section class="py-5 bg-white border-top border-bottom">
    <div class="container py-3">
        <div class="text-center mb-5">
            <h2 class="section-heading display-6 mb-2">Contact us</h2>
            <p class="text-muted mb-0 mx-auto" style="max-width: 28rem;">Reach WBS for questions about research consultation visits.</p>
        </div>
        <div class="row g-4 justify-content-center">
            @if($cPhone)
            <div class="col-md-6 col-lg-3">
                <div class="contact-card">
                    <div class="cc-icon"><i class="bi bi-telephone-fill"></i></div>
                    <h6 class="fw-semibold mb-2">Phone / WhatsApp</h6>
                    @if($cTelHref)
                        <a href="{{ $cTelHref }}" class="text-decoration-none text-dark fw-medium">{{ $cPhone }}</a>
                    @else
                        <p class="mb-0 small text-muted">{{ $cPhone }}</p>
                    @endif
                </div>
            </div>
            @endif
            @if($cEmail)
            <div class="col-md-6 col-lg-3">
                <div class="contact-card">
                    <div class="cc-icon"><i class="bi bi-envelope-fill"></i></div>
                    <h6 class="fw-semibold mb-2">Email</h6>
                    <a href="mailto:{{ $cEmail }}" class="text-decoration-none text-dark fw-medium small text-break">{{ $cEmail }}</a>
                </div>
            </div>
            @endif
            @if($cAddress)
            <div class="col-md-6 col-lg-3">
                <div class="contact-card">
                    <div class="cc-icon"><i class="bi bi-geo-alt-fill"></i></div>
                    <h6 class="fw-semibold mb-2">Location</h6>
                    <p class="mb-0 small text-muted">{{ $cAddress }}</p>
                </div>
            </div>
            @endif
            @if($cHours)
            <div class="col-md-6 col-lg-3">
                <div class="contact-card">
                    <div class="cc-icon"><i class="bi bi-clock-fill"></i></div>
                    <h6 class="fw-semibold mb-2">Office hours</h6>
                    <p class="mb-0 small text-muted">{{ $cHours }}</p>
                </div>
            </div>
            @endif
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="py-5 text-white text-center home-cta-section">
    <div class="container py-3">
        <h2 class="mb-3 section-heading text-white" style="font-size: clamp(1.5rem, 3vw, 2rem);">Ready for expert help?</h2>
        <p class="mb-4 mx-auto" style="max-width: 26rem; color: rgba(255,255,255,.82);">Submit your consultation request and take the next step in your research journey.</p>
        <a href="/" class="btn btn-lg btn-cta-home px-5 me-3">
            <i class="bi bi-pencil-square me-2"></i>Book your consultation
        </a>
        <a href="{{ route('consultation.create') }}" class="btn btn-lg btn-outline-light px-5">
            <i class="bi bi-calendar-check me-2"></i>Request consultation
        </a>
    </div>
</section>
@endsection