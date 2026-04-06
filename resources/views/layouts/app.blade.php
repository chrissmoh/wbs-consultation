<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'WBS Consultation System')</title>

    {{-- Bootstrap 5 + Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,600;0,9..144,700;1,9..144,600&family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;1,500&display=swap" rel="stylesheet">

    <style>
        :root {
            --wbs-primary: #d91f2a;
            --wbs-primary-deep: #9b1420;
            --wbs-navy: #0c1f33;
            --wbs-navy-mid: #153a5c;
            --wbs-accent: #e8a020;
            --wbs-accent-soft: #f5d48a;
            --wbs-cream: #faf7f2;
            --wbs-light: #f4f6f9;
            --wbs-text: #1e293b;
            --wbs-muted: #64748b;
        }
        body.layout-public {
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            background: var(--wbs-light);
            color: var(--wbs-text);
        }

        /* Brand: W circle + single wordmark (logo2.png) */
        .public-navbar-brand {
            gap: .65rem !important;
            padding: .25rem 0;
        }
        .public-brand-mark {
            display: inline-flex;
            align-items: center;
            gap: .65rem;
            background: transparent !important;
            padding: 0;
            border: none;
            box-shadow: none;
        }
        .public-brand-w-circle {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-family: 'Fraunces', Georgia, serif;
            font-weight: 700;
            font-size: 1.2rem;
            color: #fff;
            flex-shrink: 0;
            background: linear-gradient(145deg, var(--wbs-primary) 0%, var(--wbs-primary-deep) 100%);
            border: 2px solid rgba(255, 255, 255, 0.4);
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.28);
            line-height: 1;
        }
        @media (min-width: 992px) {
            .public-brand-w-circle {
                width: 48px;
                height: 48px;
                font-size: 1.3rem;
            }
        }
        .public-brand-wordmark {
            height: 40px;
            width: auto;
            max-width: min(200px, 42vw);
            object-fit: contain;
            object-position: left center;
            filter: drop-shadow(0 2px 10px rgba(0, 0, 0, 0.25));
        }
        @media (min-width: 992px) {
            .public-brand-wordmark { height: 46px; max-width: 240px; }
        }
        /* Public site navbar only — not used in admin (admin uses #admin-topbar + sidebar) */
        .public-site-navbar {
            background: linear-gradient(105deg, var(--wbs-navy) 0%, var(--wbs-navy-mid) 42%, #6f0f18 88%, var(--wbs-primary-deep) 100%) !important;
            border-bottom: 2px solid rgba(232, 160, 32, 0.65);
            box-shadow: 0 8px 32px rgba(12, 31, 51, 0.35);
            backdrop-filter: blur(8px);
        }
        .public-site-navbar .navbar-toggler { border-color: rgba(255,255,255,.35); }
        .public-site-navbar .nav-link {
            color: rgba(255,255,255,.92) !important;
            font-weight: 500;
            border-radius: .4rem;
            padding: .5rem .85rem !important;
        }
        .public-site-navbar .nav-link:hover,
        .public-site-navbar .nav-link:focus {
            color: #fff !important;
            background: rgba(255,255,255,.12);
        }
        /* Bootstrap-style generic badges */
        .badge-warning   { background: #ffc107; color: #000; }
        .badge-info      { background:#ed1b24; color: #fff; }
        .badge-primary   { background: #0d6efd; color: #fff; }
        .badge-success   { background: #198754; color: #fff; }
        .badge-danger    { background: #dc3545; color: #fff; }
        .badge-dark      { background: #212529; color: #fff; }
        .badge-secondary { background: #6c757d; color: #fff; }
        /* Consultation status / urgency badges (public views) */
        .badge-pending      { background: #fef3c7; color: #92400e; }
        .badge-under_review { background: #dbeafe; color: #1e40af; }
        .badge-approved     { background: #d1fae5; color: #065f46; }
        .badge-scheduled    { background: #ede9fe; color: #4c1d95; }
        .badge-completed    { background: #dcfce7; color: #14532d; }
        .badge-cancelled    { background: #fee2e2; color: #7f1d1d; }
        .badge-no_show      { background: #f3f4f6; color: #374151; }
        /* Urgency badges */
        .badge-urgency-high   { background: #fee2e2; color: #991b1b; }
        .badge-urgency-medium { background: #fef3c7; color: #78350f; }
        .badge-urgency-low    { background: #dcfce7; color: #166534; }
    </style>

    @stack('styles')
</head>
<body class="layout-public">

{{-- Public site chrome only — no admin sidebar; admin uses layouts.admin --}}
<header id="public-site-header">
<nav class="navbar navbar-expand-lg navbar-dark sticky-top public-site-navbar" style="z-index: 1030;" aria-label="Public site">
    <div class="container-fluid px-3 px-lg-4">
        <a class="navbar-brand d-flex align-items-center public-navbar-brand" href="{{ route('home') }}">
            <span class="public-brand-mark">
                <span class="public-brand-w-circle" aria-hidden="true">W</span>
                @if(file_exists(public_path('images/logo2.png')))
                    <img src="{{ asset('images/logo2.png') }}" class="public-brand-wordmark" width="220" height="56" alt="WBS Consultation">
                @else
                    <span class="text-white fw-bold" style="font-family:'Fraunces',Georgia,serif;letter-spacing:-.02em;">WBS Consultation</span>
                @endif
            </span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-1">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('consultation.create') }}">
                        <i class="bi bi-pencil-square me-1"></i>Submit Request
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('consultation.track.form') }}">
                        <i class="bi bi-search me-1"></i>Track Request
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
</header>

<main class="@yield('main_class', 'py-4')" id="public-main">
    @if(session('success'))
        <div class="container-fluid px-4">
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    @endif
    @if($errors->any() && !View::hasSection('suppress_errors'))
        <div class="container-fluid px-4">
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <strong>Please fix the following errors:</strong>
                <ul class="mb-0 mt-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    @endif

    @yield('content')
</main>

@php
    $wbsContact = config('wbs_contact', []);
    $wbsPhone = $wbsContact['phone'] ?? '';
    $wbsEmail = $wbsContact['email'] ?? '';
    $wbsTelHref = $wbsPhone !== '' && $wbsPhone !== null
        ? 'tel:'.preg_replace('/[^0-9+]/', '', $wbsPhone)
        : '';
@endphp
<footer class="border-top py-4 mt-auto public-site-footer" style="background: linear-gradient(180deg, #fff 0%, var(--wbs-cream) 100%); border-color: rgba(15, 39, 68, 0.08) !important;">
    <div class="container-fluid px-4">
        <div class="row g-3 justify-content-center text-center text-md-start small text-muted">
            <div class="col-md-8">
                <div class="fw-semibold text-dark mb-1">Writing and Business Solutions (WBS)</div>
                <div>&copy; {{ date('Y') }} Research Consultation System</div>
            </div>
            <div class="col-md-4 text-md-end">
                @if($wbsPhone)
                    <div><i class="bi bi-telephone me-1"></i>@if($wbsTelHref)<a href="{{ $wbsTelHref }}" class="text-muted text-decoration-none">{{ $wbsPhone }}</a>@else{{ $wbsPhone }}@endif</div>
                @endif
                @if($wbsEmail)
                    <div><i class="bi bi-envelope me-1"></i><a href="mailto:{{ $wbsEmail }}" class="text-muted text-decoration-none">{{ $wbsEmail }}</a></div>
                @endif
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
