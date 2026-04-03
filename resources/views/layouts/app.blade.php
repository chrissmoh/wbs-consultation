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
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --wbs-primary: #ed1b24;
            --wbs-accent:  #e8a020;
            --wbs-light:   #f8f9fb;
        }
        body { font-family: 'Inter', sans-serif; background: var(--wbs-light); color: #2d3748; }
        .navbar-brand .brand-text { font-weight: 700; letter-spacing: -0.5px; }
        /* Bootstrap-style generic badges */
        .badge-warning   { background: #ffc107; color: #000; }
        .badge-info      { background:#ed1b24; color: #fff; }
        .badge-primary   { background: #0d6efd; color: #fff; }
        .badge-success   { background: #198754; color: #fff; }
        .badge-danger    { background: #dc3545; color: #fff; }
        .badge-dark      { background: #212529; color: #fff; }
        .badge-secondary { background: #6c757d; color: #fff; }
        /* Status badges — must match admin layout */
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
<body>

<nav class="navbar navbar-expand-lg navbar-dark sticky-top shadow-sm" style="background: var(--wbs-primary); z-index: 1030;">
    <div class="container-fluid px-4">
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
            <span class="bg-white rounded px-2 py-1 d-inline-flex align-items-center gap-2">
                <img src="{{ asset('images/logo1.png') }}" alt="Logo 1" height="72">
                <img src="{{ asset('images/logo2.png') }}" alt="Logo 2" height="72">
            </span>
            <span class="brand-text text-white">WBS <small class="fw-light opacity-75">Consultation</small></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-1">
                <li class="nav-item">
                    <a class="nav-link text-white-50" href="{{ route('consultation.create') }}">
                        <i class="bi bi-pencil-square me-1"></i>Submit Request
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white-50" href="{{ route('consultation.track.form') }}">
                        <i class="bi bi-search me-1"></i>Track Request
                    </a>
                </li>
                @auth
                <li class="nav-item">
                    <a class="nav-link text-white-50" href="{{ route('admin.dashboard') }}">
                        <i class="bi bi-speedometer2 me-1"></i>Admin
                    </a>
                </li>
                <li class="nav-item">
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button class="btn btn-sm btn-outline-light ms-2" type="submit">
                            <i class="bi bi-box-arrow-right me-1"></i>Logout
                        </button>
                    </form>
                </li>
                @else
                <li class="nav-item">
                    <a class="btn btn-sm ms-2" href="{{ route('login') }}"
                       style="background: var(--wbs-accent); color: #000; font-weight:600;">
                        <i class="bi bi-lock me-1"></i>Admin Login
                    </a>
                </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<main class="py-4">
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

<footer class="border-top bg-white py-3 mt-auto">
    <div class="container-fluid px-4 text-center text-muted small">
        &copy; {{ date('Y') }} Writing and Business Solutions (WBS) &mdash; Research Consultation System
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
