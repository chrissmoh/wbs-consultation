<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') | WBS Consultation System</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;1,500&display=swap" rel="stylesheet">

    <style>
        :root {
            --admin-sidebar-width: 256px;
            --wbs-primary: #1e3a8a;
            --wbs-primary-deep: #1e293b;
            --wbs-secondary: #2563eb;
            --wbs-accent: #1e293b;
            --wbs-accent-light: #2563eb;
            --wbs-bg: #f8fafc;
            --wbs-text: #1e293b;
            --admin-page-bg: #f8fafc;
            --admin-card-radius: 1rem;
        }
        * { box-sizing: border-box; }
        body.layout-admin {
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            background: var(--admin-page-bg);
            overflow-x: hidden;
            color: #1e293b;
        }

        /* Admin sidebar — full-height flex column; inner scroll for nav */
        #admin-sidebar {
            width: var(--admin-sidebar-width);
            height: 100vh;
            max-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1040;
            display: flex;
            flex-direction: column;
            background: linear-gradient(180deg, #1e3a8a 0%, #2563eb 45%, #1e293b 100%);
            box-shadow: 4px 0 24px rgba(30, 58, 138, 0.18);
            transition: transform .3s cubic-bezier(.4, 0, .2, 1);
        }
        #admin-sidebar .admin-sidebar-brand {
            flex-shrink: 0;
            padding: 0.7rem 0.85rem;
            border-bottom: 1px solid rgba(255,255,255,.12);
            text-decoration: none;
            transition: background .2s;
        }
        #admin-sidebar .admin-sidebar-brand--wordmark {
            padding: 0.5rem 0.7rem 0.45rem;
        }
        #admin-sidebar .admin-sidebar-brand:hover {
            background: rgba(255,255,255,.06);
        }
        #admin-sidebar .brand-logo { font-size: 1.25rem; font-weight: 800; color: #fff; letter-spacing: -.03em; }
        #admin-sidebar .brand-sub  { font-size: .62rem; color: rgba(255, 255, 255, .85); text-transform: uppercase; letter-spacing: .12em; font-weight: 600; line-height: 1.2; }

        /* Full-width brand wordmark (logo2.png); tight mat = less dead space, still readable */
        .admin-brand-logo-mat {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
            border-radius: 8px;
            padding: 8px 10px;
            background: rgba(255, 255, 255, 0.95);
            border: 1px solid rgba(37, 99, 235, 0.35);
            box-shadow: 0 2px 10px rgba(30, 58, 138, 0.12), inset 0 1px 0 rgba(255, 255, 255, 0.45);
        }
        .admin-brand-logo-img {
            display: block;
            width: auto;
            max-width: 100%;
            max-height: 78px;
            height: auto;
            object-fit: contain;
            object-position: center center;
            image-rendering: -webkit-optimize-contrast;
            image-rendering: crisp-edges;
            filter: contrast(1.1) saturate(1.05) drop-shadow(0 2px 6px rgba(0, 0, 0, 0.14));
        }
        #admin-sidebar .admin-sidebar-brand--wordmark .brand-sub {
            text-align: center;
            width: 100%;
            margin-top: 0.1rem;
        }
        /* Compact logo badge for footer + topbar (horizontal mark, not initials) */
        .admin-user-mark {
            flex-shrink: 0;
            display: block;
            max-height: 48px;
            max-width: 140px;
            width: auto;
            height: auto;
            object-fit: contain;
            object-position: left center;
            border-radius: 10px;
            padding: 4px 10px;
            background: rgba(255, 255, 255, 0.96);
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.18);
            image-rendering: -webkit-optimize-contrast;
            image-rendering: crisp-edges;
            filter: contrast(1.08) saturate(1.04);
        }
        .admin-sidebar-footer .admin-user-mark {
            max-height: 42px;
            max-width: 130px;
            padding: 2px 5px;
            border: 1px solid rgba(255, 255, 255, 0.4);
            box-shadow: 0 1px 8px rgba(0, 0, 0, 0.18);
        }
        #admin-topbar .admin-user-mark {
            max-height: 48px;
            max-width: 132px;
            border: 1px solid rgba(15, 39, 68, 0.1);
            box-shadow: 0 2px 8px rgba(12, 31, 51, 0.08);
        }

        /* Scrollable nav — flex:1 + min-height:0 enables overflow inside column flex */
        #admin-sidebar-scroll {
            flex: 1 1 auto;
            min-height: 0;
            overflow-y: auto;
            overflow-x: hidden;
            -webkit-overflow-scrolling: touch;
            overscroll-behavior: contain;
            padding: 0.15rem 0 0.45rem;
            scrollbar-width: thin;
            scrollbar-color: rgba(255,255,255,.4) rgba(0,0,0,.12);
        }
        #admin-sidebar-scroll::-webkit-scrollbar { width: 6px; }
        #admin-sidebar-scroll::-webkit-scrollbar-track {
            background: rgba(0,0,0,.12);
            border-radius: 8px;
            margin: 4px 0;
        }
        #admin-sidebar-scroll::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, rgba(255,255,255,.45), rgba(255,255,255,.2));
            border-radius: 8px;
        }
        #admin-sidebar-scroll::-webkit-scrollbar-thumb:hover {
            background: rgba(255,255,255,.5);
        }

        #admin-sidebar .admin-sidebar-footer {
            flex-shrink: 0;
            padding: 0.5rem 0.75rem;
            border-top: 1px solid rgba(255,255,255,.12);
            background: rgba(0,0,0,.12);
        }

        #admin-sidebar .nav-section {
            padding: 0.4rem 0.75rem 0.15rem;
            font-size: 0.58rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            color: rgba(255,255,255,.38);
            margin-top: 0.12rem;
        }
        #admin-sidebar .nav-section:first-child { margin-top: 0; padding-top: 0.2rem; }

        #admin-sidebar .nav-link {
            position: relative;
            color: rgba(255,255,255,.82);
            padding: 0.4rem 0.75rem 0.4rem 0.85rem;
            min-height: 2.35rem;
            border-radius: 0.45rem;
            margin: 0.04rem 0.5rem;
            font-size: 0.8125rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.55rem;
            transition: background .2s ease, color .2s ease, transform .15s ease;
        }
        #admin-sidebar .nav-link:hover {
            background: rgba(255,255,255,.12);
            color: #fff;
        }
        #admin-sidebar .nav-link.active {
            background: var(--wbs-accent-light);
            color: #fff !important;
            font-weight: 700;
            box-shadow: 0 2px 8px rgba(37, 99, 235, 0.3);
        }
        #admin-sidebar .nav-link.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 3px;
            height: 60%;
            background: var(--wbs-secondary);
            border-radius: 0 4px 4px 0;
        }
        #admin-sidebar .nav-link i { font-size: 0.98rem; width: 1.2rem; text-align: center; flex-shrink: 0; opacity: .95; }

        /* Mobile overlay */
        #admin-sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(30, 58, 138, 0.45);
            z-index: 1035;
            opacity: 0;
            transition: opacity .3s ease;
            backdrop-filter: blur(2px);
        }
        #admin-sidebar-backdrop.show {
            display: block;
            opacity: 1;
        }

        /* Top bar */
        #admin-topbar {
            margin-left: var(--admin-sidebar-width);
            background: #fff;
            border-bottom: 1px solid rgba(15, 39, 68, 0.08);
            padding: .85rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 900;
            box-shadow: 0 1px 0 rgba(255,255,255,.8), 0 8px 24px rgba(30, 58, 138, 0.06);
        }

        /* Main content */
        #admin-main-content {
            margin-left: var(--admin-sidebar-width);
            padding: 1.5rem 1.75rem 2.5rem;
            min-height: calc(100vh - 60px);
            max-width: 1600px;
        }

        /* Cards */
        .stat-card {
            border: 1px solid rgba(15, 39, 68, 0.06);
            border-radius: var(--admin-card-radius);
            box-shadow: 0 4px 20px rgba(12, 31, 51, 0.05);
            transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
            background: #fff;
        }
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 32px rgba(12, 31, 51, 0.1);
            border-color: rgba(217, 31, 42, 0.12);
        }

        /* Badges */
        .badge-pending     { background: #fef3c7; color: #92400e; }
        .badge-under_review { background: #dbeafe; color: #1e40af; }
        .badge-approved    { background: #d1fae5; color: #065f46; }
        .badge-scheduled   { background: #ede9fe; color: #4c1d95; }
        .badge-completed   { background: #dcfce7; color: #14532d; }
        .badge-cancelled   { background: #fee2e2; color: #7f1d1d; }
        .badge-no_show     { background: #f3f4f6; color: #374151; }

        .badge-urgency-high   { background: #fee2e2; color: #991b1b; }
        .badge-urgency-medium { background: #fef3c7; color: #78350f; }
        .badge-urgency-low    { background: #dcfce7; color: #166534; }

        /* Tables */
        .table-hover tbody tr:hover { background: #f8faff; }
        .page-header { margin-bottom: 1.5rem; }
        .page-header h1 { font-size: 1.45rem; font-weight: 800; color: var(--wbs-navy); letter-spacing: -0.02em; }

        /* Responsive */
        @media (max-width: 991.98px) {
            #admin-sidebar { transform: translateX(-100%); box-shadow: none; }
            #admin-sidebar.open { transform: translateX(0); box-shadow: 8px 0 32px rgba(0,0,0,.25); }
            #admin-topbar, #admin-main-content { margin-left: 0; }
            #admin-main-content { padding: 1.25rem 1rem 2rem; }
        }
    </style>
    @stack('styles')
</head>
<body class="layout-admin">

<div id="admin-sidebar-backdrop" class="d-lg-none" aria-hidden="true"></div>

@php
    $adminHasLogo1 = file_exists(public_path('images/logo1.png'));
    $adminHasLogo2 = file_exists(public_path('images/logo2.png'));
@endphp

{{-- Admin sidebar (namespaced — unrelated to public site navigation) --}}
<nav id="admin-sidebar" aria-label="Admin navigation">
    <a href="{{ route('admin.dashboard') }}" class="admin-sidebar-brand d-flex flex-column text-decoration-none {{ $adminHasLogo2 ? 'admin-sidebar-brand--wordmark align-items-center gap-1' : 'align-items-stretch gap-2' }}">
        @if($adminHasLogo1 || $adminHasLogo2)
            <div class="admin-brand-logo-mat">
                @if($adminHasLogo1)
                    <img src="{{ asset('images/logo1.png') }}"
                         alt="WBS Logo 1"
                         width="120"
                         height="78"
                         class="admin-brand-logo-img">
                @endif
                @if($adminHasLogo2)
                    <img src="{{ asset('images/logo2.png') }}"
                         alt="WBS Logo 2"
                         width="260"
                         height="78"
                         class="admin-brand-logo-img">
                @endif
            </div>
            <div class="brand-sub">Administration</div>
        @elseif(file_exists(public_path('images/wbs-brand.svg')))
            <div class="d-flex align-items-center gap-2">
                <img src="{{ asset('images/wbs-brand.svg') }}" alt="" width="148" height="40" class="d-block" style="filter: drop-shadow(0 2px 6px rgba(0,0,0,.2));">
                <div class="lh-sm">
                    <div class="brand-logo">WBS</div>
                    <div class="brand-sub">Admin</div>
                </div>
            </div>
        @else
            <div class="d-flex align-items-center gap-2">
                <span class="rounded-3 d-inline-flex align-items-center justify-content-center fw-bold text-white"
                      style="width:44px;height:44px;background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.2);">W</span>
                <div class="lh-sm">
                    <div class="brand-logo">WBS</div>
                    <div class="brand-sub">Admin</div>
                </div>
            </div>
        @endif
    </a>

    <div id="admin-sidebar-scroll">
        <div class="nav-section">Overview</div>
        <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a href="{{ route('admin.announcements.index') }}" class="nav-link {{ request()->routeIs('admin.announcements.*') ? 'active' : '' }}">
            <i class="bi bi-megaphone"></i> Announcements
        </a>

        <div class="nav-section">Website Content</div>
        <a href="{{ route('admin.website.portfolios.index') }}" class="nav-link {{ request()->routeIs('admin.website.portfolios.*') ? 'active' : '' }}">
            <i class="bi bi-briefcase"></i> Portfolio
        </a>
        <a href="{{ route('admin.website.trainings.index') }}" class="nav-link {{ request()->routeIs('admin.website.trainings.*') ? 'active' : '' }}">
            <i class="bi bi-mortarboard"></i> Training
        </a>
        <a href="{{ route('admin.website.news.index') }}" class="nav-link {{ request()->routeIs('admin.website.news.*') ? 'active' : '' }}">
            <i class="bi bi-newspaper"></i> News
        </a>

        <div class="nav-section">Consultations</div>
        <a href="{{ route('admin.requests.index') }}" class="nav-link {{ request()->routeIs('admin.requests.*') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-text"></i> All Requests
        </a>
        <a href="{{ route('admin.requests.index', ['status' => 'pending']) }}" class="nav-link">
            <i class="bi bi-clock-history"></i> Pending
            @php $pendingCount = \App\Models\ConsultationRequest::byStatus('pending')->count(); @endphp
            @if($pendingCount > 0)
                <span class="badge ms-auto" style="background: var(--wbs-accent); color: #000;">{{ $pendingCount }}</span>
            @endif
        </a>
        <a href="{{ route('admin.schedules.index') }}" class="nav-link {{ request()->routeIs('admin.schedules.*') ? 'active' : '' }}">
            <i class="bi bi-calendar-check"></i> Schedules
        </a>

        <div class="nav-section">Management</div>
        <a href="{{ route('admin.slots.index') }}" class="nav-link {{ request()->routeIs('admin.slots.*') ? 'active' : '' }}">
            <i class="bi bi-calendar3"></i> Time Slots
        </a>
        <a href="{{ route('admin.topics.index') }}" class="nav-link {{ request()->routeIs('admin.topics.*') ? 'active' : '' }}">
            <i class="bi bi-tags"></i> Research Topics
        </a>
        <a href="{{ route('admin.internship-applications.index') }}" class="nav-link {{ request()->routeIs('admin.internship-applications.*') ? 'active' : '' }}">
            <i class="bi bi-mortarboard"></i> Internship Applications
            @php $pendingInternshipCount = \App\Models\InternshipApplication::where('status', 'pending')->count(); @endphp
            @if($pendingInternshipCount > 0)
                <span class="badge ms-auto" style="background: var(--wbs-accent); color: #000;">{{ $pendingInternshipCount }}</span>
            @endif
        </a>
        <a href="{{ route('admin.students.index') }}" class="nav-link {{ request()->routeIs('admin.students.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i> student
        </a>

        <div class="nav-section">Analytics</div>
        <a href="{{ route('admin.reports.index') }}" class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
            <i class="bi bi-bar-chart-line"></i> Reports
        </a>
        <a href="{{ route('admin.reports.export', ['format' => 'csv']) }}" class="nav-link">
            <i class="bi bi-download"></i> Export CSV
        </a>

        <div class="nav-section">Account</div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="nav-link border-0 w-100 text-start" style="background:transparent; cursor:pointer;">
                <i class="bi bi-box-arrow-left"></i> Logout
            </button>
        </form>
    </div>

    <div class="admin-sidebar-footer">
        <div class="d-flex align-items-center gap-2">
            @if($adminHasLogo1 || $adminHasLogo2)
                <span class="admin-user-mark d-inline-flex align-items-center gap-1" aria-hidden="true">
                    @if($adminHasLogo1)
                        <img src="{{ asset('images/logo1.png') }}" alt="" width="42" height="32" style="display:block;object-fit:contain;">
                    @endif
                    @if($adminHasLogo2)
                        <img src="{{ asset('images/logo2.png') }}" alt="" width="88" height="32" style="display:block;object-fit:contain;">
                    @endif
                </span>
            @else
                <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold"
                     style="width:34px;height:34px;background:var(--wbs-accent);color:#000 !important;font-size:.8rem;">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 2)) }}
                </div>
            @endif
            <div>
                <div class="text-white small fw-semibold">{{ auth()->user()->name ?? 'Admin' }}</div>
                <div style="color:rgba(255,255,255,.4);font-size:.7rem;">{{ auth()->user()->role ?? 'admin' }}</div>
            </div>
        </div>
    </div>
</nav>

{{-- Admin topbar --}}
<div id="admin-topbar">
    <div class="d-flex align-items-center gap-3">
        <button type="button" class="btn btn-sm btn-outline-secondary d-lg-none" id="admin-sidebar-toggle" aria-controls="admin-sidebar" aria-expanded="false" aria-label="Toggle admin menu">
            <i class="bi bi-list fs-5"></i>
        </button>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-decoration-none">Admin</a></li>
                @yield('breadcrumb')
            </ol>
        </nav>
    </div>
    <div class="d-flex align-items-center gap-3">
        <a href="{{ route('consultation.create') }}" class="btn btn-sm"
           style="background: var(--wbs-primary); color: #fff;" target="_blank">
            <i class="bi bi-plus-circle me-1"></i>New Request
        </a>
        <span class="text-muted small d-none d-md-inline">{{ now()->format('D, d M Y') }}</span>

        {{-- ── User avatar dropdown ── --}}
        <div class="dropdown">
            <button class="btn p-0 border-0 d-flex align-items-center gap-2"
                    id="userDropdown" data-bs-toggle="dropdown"
                    aria-expanded="false"
                    style="background:transparent;"
                    aria-label="Account menu, {{ auth()->user()->name ?? 'Admin' }}">
                @if($adminHasLogo1 || $adminHasLogo2)
                    <span class="admin-user-mark d-inline-flex align-items-center gap-1" aria-hidden="true">
                        @if($adminHasLogo1)
                            <img src="{{ asset('images/logo1.png') }}" alt="" width="42" height="32" style="display:block;object-fit:contain;">
                        @endif
                        @if($adminHasLogo2)
                            <img src="{{ asset('images/logo2.png') }}" alt="" width="84" height="32" style="display:block;object-fit:contain;">
                        @endif
                    </span>
                @else
                    <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold"
                         style="width:36px;height:36px;background:var(--wbs-primary);color:#fff;font-size:.8rem;flex-shrink:0;">
                        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 2)) }}
                    </div>
                @endif
                <span class="d-none d-lg-block small fw-semibold text-dark">
                    {{ auth()->user()->name ?? 'Admin' }}
                </span>
                <i class="bi bi-chevron-down text-muted d-none d-lg-block" style="font-size:.7rem;"></i>
            </button>

            <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2"
                style="min-width:210px;border-radius:.75rem;padding:.5rem;">

                {{-- User info header --}}
                <li class="px-3 py-2 mb-1">
                    <div class="fw-semibold small" style="color:#1a3a5c;">
                        {{ auth()->user()->name ?? 'Admin' }}
                    </div>
                    <div class="text-muted" style="font-size:.72rem;">
                        {{ auth()->user()->email ?? '' }}
                    </div>
                    <span class="badge mt-1"
                          style="background:#e8f4ff;color:#1a3a5c;font-size:.65rem;font-weight:600;text-transform:capitalize;">
                        {{ auth()->user()->role ?? 'admin' }}
                    </span>
                </li>
                <li><hr class="dropdown-divider my-1"></li>

                <li>
                    <a class="dropdown-item rounded-2 d-flex align-items-center gap-2 py-2"
                       href="{{ route('admin.profile') }}">
                        <i class="bi bi-person-circle text-primary"></i>
                        My Profile
                    </a>
                </li>
                <li>
                    <a class="dropdown-item rounded-2 d-flex align-items-center gap-2 py-2"
                       href="{{ route('admin.settings') }}">
                        <i class="bi bi-gear text-secondary"></i>
                        Settings
                    </a>
                </li>

                <li><hr class="dropdown-divider my-1"></li>

                <li>
                    <button class="dropdown-item rounded-2 d-flex align-items-center gap-2 py-2 text-danger"
                            onclick="document.getElementById('logoutModal').style.display='flex'">
                        <i class="bi bi-box-arrow-right"></i>
                        Logout
                    </button>
                </li>
            </ul>
        </div>
    </div>
</div>

{{-- ── Logout confirmation modal ────────────────────────────────── --}}
<div id="logoutModal"
     style="display:none;position:fixed;inset:0;z-index:9999;
            background:rgba(0,0,0,.45);align-items:center;justify-content:center;">
    <div style="background:#fff;border-radius:1rem;padding:2rem;max-width:400px;width:90%;
                box-shadow:0 20px 60px rgba(0,0,0,.25);animation:fadeIn .2s ease;">
        <div class="text-center mb-4">
            <div class="rounded-circle mx-auto d-flex align-items-center justify-content-center mb-3"
                 style="width:60px;height:60px;background:#fee2e2;">
                <i class="bi bi-box-arrow-right text-danger fs-3"></i>
            </div>
            <h5 class="fw-bold mb-1">Sign Out?</h5>
            <p class="text-muted small mb-0">
                You'll be returned to the login screen. Any unsaved changes will be lost.
            </p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-secondary flex-fill fw-semibold"
                    onclick="document.getElementById('logoutModal').style.display='none'">
                <i class="bi bi-x-circle me-1"></i>Cancel
            </button>
            <form method="POST" action="{{ route('logout') }}" class="flex-fill">
                @csrf
                <button type="submit" class="btn btn-danger w-100 fw-semibold">
                    <i class="bi bi-box-arrow-right me-1"></i>Yes, Sign Out
                </button>
            </form>
        </div>
    </div>
</div>
<style>
    @keyframes fadeIn { from { opacity:0; transform:scale(.95); } to { opacity:1; transform:scale(1); } }
    .dropdown-item:active { background: #f0f4ff; color: #1a3a5c; }
</style>

{{-- Main --}}
<main id="admin-main-content">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <strong>Please fix the following errors:</strong>
            <ul class="mb-0 mt-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
(function () {
    var sidebar = document.getElementById('admin-sidebar');
    var toggle = document.getElementById('admin-sidebar-toggle');
    var backdrop = document.getElementById('admin-sidebar-backdrop');

    function setOpen(open) {
        if (!sidebar) return;
        sidebar.classList.toggle('open', open);
        if (backdrop) {
            backdrop.classList.toggle('show', open);
            backdrop.setAttribute('aria-hidden', open ? 'false' : 'true');
        }
        if (toggle) toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        document.body.style.overflow = open ? 'hidden' : '';
    }

    toggle?.addEventListener('click', function () {
        setOpen(!sidebar.classList.contains('open'));
    });

    backdrop?.addEventListener('click', function () {
        setOpen(false);
    });

    window.addEventListener('resize', function () {
        if (window.innerWidth >= 992) setOpen(false);
    });
})();
</script>
@stack('scripts')
</body>
</html>
