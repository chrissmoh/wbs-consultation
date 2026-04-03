<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') | WBS Consultation System</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --sidebar-width: 260px;
            --wbs-primary:#ed1b24;
            --wbs-accent:  #f5eee2;
            --wbs-sidebar-bg:#ed1b24;
        }
        * { box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f0f2f5; overflow-x: hidden; }

        /* Sidebar */
        #sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background: var(--wbs-sidebar-bg);
            position: fixed;
            top: 0; left: 0;
            z-index: 1000;
            transition: transform .25s ease;
            display: flex;
            flex-direction: column;
        }
        #sidebar .sidebar-brand {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid rgba(255,255,255,.1);
            text-decoration: none;
        }
        #sidebar .brand-logo { font-size: 1.3rem; font-weight: 700; color: #fff; letter-spacing: -.5px; }
        #sidebar .brand-sub  { font-size: .7rem; color: var(--wbs-accent); text-transform: uppercase; letter-spacing: 1px; }

        #sidebar .nav-section {
            padding: .5rem 1rem .25rem;
            font-size: .65rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: rgba(255,255,255,.3);
            margin-top: .5rem;
        }
        #sidebar .nav-link {
            color: rgba(255,255,255,.7);
            padding: .55rem 1.25rem;
            border-radius: .5rem;
            margin: .1rem .5rem;
            font-size: .875rem;
            display: flex;
            align-items: center;
            gap: .65rem;
            transition: background .15s, color .15s;
        }
        #sidebar .nav-link:hover,
        #sidebar .nav-link.active {
            background: rgba(255,255,255,.1);
            color: #fff;
        }
        #sidebar .nav-link.active { background: var(--wbs-accent); color: #000 !important; font-weight: 600; }
        #sidebar .nav-link i { font-size: 1rem; width: 1.25rem; text-align: center; flex-shrink: 0; }

        /* Top bar */
        #topbar {
            margin-left: var(--sidebar-width);
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            padding: .75rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 900;
        }

        /* Main content */
        #main-content {
            margin-left: var(--sidebar-width);
            padding: 1.75rem;
            min-height: calc(100vh - 57px);
        }

        /* Cards */
        .stat-card {
            border: none;
            border-radius: .75rem;
            box-shadow: 0 1px 4px rgba(0,0,0,.08);
            transition: transform .15s, box-shadow .15s;
        }
        .stat-card:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,.12); }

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
        .page-header h1 { font-size: 1.4rem; font-weight: 700; color: var(--wbs-primary); }

        /* Responsive */
        @media (max-width: 768px) {
            #sidebar { transform: translateX(-100%); }
            #sidebar.open { transform: translateX(0); }
            #topbar, #main-content { margin-left: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>

{{-- Sidebar --}}
<nav id="sidebar">
    <a href="{{ route('admin.dashboard') }}" class="sidebar-brand d-flex align-items-center gap-2 text-decoration-none">
        <span class="bg-white rounded px-2 py-1 d-inline-flex align-items-center gap-2">
            <img src="{{ asset('images/logo1.png') }}" alt="Logo 1" style="height:56px;width:auto;">
            <img src="{{ asset('images/logo2.png') }}" alt="Logo 2" style="height:56px;width:auto;">
        </span>
        <div>
            <div class="brand-logo">WBS</div>
            <div class="brand-sub">Admin Panel</div>
        </div>
    </a>

    <div class="flex-grow-1 overflow-auto py-2">
        <div class="nav-section">Overview</div>
        <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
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
        <a href="{{ route('admin.students.index') }}" class="nav-link {{ request()->routeIs('admin.students.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i> Students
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

    <div class="px-3 py-2 border-top" style="border-color: rgba(255,255,255,.1) !important;">
        <div class="d-flex align-items-center gap-2">
            <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold"
                 style="width:34px;height:34px;background:var(--wbs-accent);color:#000 !important;font-size:.8rem;">
                {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 2)) }}
            </div>
            <div>
                <div class="text-white small fw-semibold">{{ auth()->user()->name ?? 'Admin' }}</div>
                <div style="color:rgba(255,255,255,.4);font-size:.7rem;">{{ auth()->user()->role ?? 'admin' }}</div>
            </div>
        </div>
    </div>
</nav>

{{-- Topbar --}}
<div id="topbar">
    <div class="d-flex align-items-center gap-3">
        <button class="btn btn-sm btn-outline-secondary d-md-none" id="sidebarToggle">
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
                    aria-expanded="false" style="background:transparent;">
                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold"
                     style="width:36px;height:36px;background:var(--wbs-primary);color:#fff;font-size:.8rem;flex-shrink:0;">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 2)) }}
                </div>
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
<main id="main-content">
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
    document.getElementById('sidebarToggle')?.addEventListener('click', function() {
        document.getElementById('sidebar').classList.toggle('open');
    });
</script>
@stack('scripts')
</body>
</html>
