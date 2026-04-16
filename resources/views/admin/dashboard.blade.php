@extends('layouts.admin')
@section('title', 'Dashboard')
@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@push('styles')
<style>
    .dash-hero {
        background: linear-gradient(120deg, #fff 0%, #faf7f2 45%, #f5f0eb 100%);
        border: 1px solid rgba(15, 39, 68, 0.07);
        border-radius: var(--admin-card-radius, 1rem);
        padding: 1.35rem 1.5rem;
        margin-bottom: 1.75rem;
        box-shadow: 0 4px 24px rgba(12, 31, 51, 0.04);
    }
    .dash-hero h1 { font-size: 1.5rem; font-weight: 800; color: var(--wbs-navy, #0c1f33); letter-spacing: -.02em; }
    .dash-hero .dash-date {
        font-size: .82rem;
        color: #64748b;
        font-weight: 600;
        padding: .35rem .85rem;
        background: #fff;
        border-radius: 2rem;
        border: 1px solid rgba(15, 39, 68, 0.08);
    }

    .stat-card .stat-number { font-size: 1.85rem; font-weight: 800; line-height: 1; color: var(--wbs-navy, #0c1f33); letter-spacing: -.02em; }
    .stat-card .stat-label  { font-size: .78rem; color: #64748b; font-weight: 600; margin-top: .35rem; }
    .stat-card .stat-icon   {
        width: 48px; height: 48px;
        border-radius: .85rem;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.25rem;
    }

    .row-clickable { cursor: pointer; transition: background .15s ease; }
    .row-clickable:hover { background: rgba(217, 31, 42, 0.04) !important; }

    .si-1 { background: linear-gradient(135deg, #fef2f2, #fee2e2); color: #b91c1c; }
    .si-2 { background: linear-gradient(135deg, #fffbeb, #fef3c7); color: #b45309; }
    .si-3 { background: linear-gradient(135deg, #eff6ff, #dbeafe); color: #1d4ed8; }
    .si-4 { background: linear-gradient(135deg, #f5f3ff, #ede9fe); color: #5b21b6; }
    .si-5 { background: linear-gradient(135deg, #ecfdf5, #d1fae5); color: #047857; }
    .si-6 { background: linear-gradient(135deg, #fef2f2, #fecaca); color: #991b1b; }
    .si-7 { background: linear-gradient(135deg, #fff7ed, #ffedd5); color: #c2410c; }
    .si-8 { background: linear-gradient(135deg, #f0fdf4, #dcfce7); color: #15803d; }
    .si-9 { background: linear-gradient(135deg, #f8fafc, #e2e8f0); color: #334155; }

    .dash-panel {
        border: 1px solid rgba(15, 39, 68, 0.06);
        border-radius: var(--admin-card-radius, 1rem);
        box-shadow: 0 4px 24px rgba(12, 31, 51, 0.05);
        overflow: hidden;
        background: #fff;
    }
    .dash-panel .card-header {
        background: linear-gradient(180deg, #fafbfc 0%, #fff 100%) !important;
        border-bottom: 1px solid rgba(15, 39, 68, 0.06) !important;
    }
</style>
@endpush

@section('content')
<div class="dash-hero d-flex flex-wrap align-items-center justify-content-between gap-3">
    <div>
        <h1 class="mb-1 d-flex align-items-center gap-2">
            <span class="d-inline-flex align-items-center justify-content-center rounded-3"
                  style="width:42px;height:42px;background:linear-gradient(135deg,#d91f2a,#8f1520);color:#fff;">
                <i class="bi bi-speedometer2"></i>
            </span>
            Dashboard
        </h1>
        <p class="text-muted small mb-0">Consultation requests, schedules, and quick actions at a glance.</p>
    </div>
    <div class="dash-date">
        <i class="bi bi-calendar3 me-1 text-secondary"></i>{{ now()->format('l, j F Y') }}
    </div>
</div>

{{-- Stats Grid --}}
<div class="row g-3 mb-4">
    @foreach([
        ['label' => 'Total Requests',  'value' => $stats['total_requests'],  'icon' => 'bi-file-earmark-text' ],
        ['label' => 'Pending',         'value' => $stats['pending'],         'icon' => 'bi-clock-history'     ],
        ['label' => 'Under Review',    'value' => $stats['under_review'],    'icon' => 'bi-eye'               ],
        ['label' => 'Scheduled',       'value' => $stats['scheduled'],       'icon' => 'bi-calendar-check'    ],
        ['label' => 'Completed',       'value' => $stats['completed'],       'icon' => 'bi-check-circle'      ],
        ['label' => 'Cancelled',       'value' => $stats['cancelled'],       'icon' => 'bi-x-circle'          ],
        ['label' => 'High Urgency',    'value' => $stats['high_urgency'],    'icon' => 'bi-exclamation-circle'],
        ['label' => 'Total Students',  'value' => $stats['total_students'],  'icon' => 'bi-people'            ],
        ['label' => 'Available Slots', 'value' => $stats['available_slots'], 'icon' => 'bi-calendar3'         ],
        ['label' => 'Website Contacts', 'value' => $stats['contact_requests'], 'icon' => 'bi-envelope' ],
        ['label' => 'Pending Contacts', 'value' => $stats['pending_contacts'], 'icon' => 'bi-envelope-paper' ],
        ['label' => 'Internship Apps',  'value' => $stats['internship_applications'], 'icon' => 'bi-mortarboard' ],
        ['label' => 'Pending Internships', 'value' => $stats['pending_internships'], 'icon' => 'bi-hourglass-split' ],
    ] as $stat)
    <div class="col-6 col-md-4 col-xl-3">
        <div class="card stat-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-number">{{ $stat['value'] }}</div>
                    <div class="stat-label">{{ $stat['label'] }}</div>
                </div>
                <div class="stat-icon si-{{ $loop->iteration }}">
                    <i class="bi {{ $stat['icon'] }}"></i>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="dash-panel mb-4" style="border-left: 4px solid #e8a020;">
    <div class="card-body py-3 px-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-3 d-flex align-items-center justify-content-center"
                 style="width:50px;height:50px;background:linear-gradient(135deg,#fff7ed,#ffedd5);color:#c2410c;">
                <i class="bi bi-megaphone-fill fs-5"></i>
            </div>
            <div>
                <div class="fw-bold text-dark">Public announcements</div>
                <div class="text-muted small mb-0">
                    <strong>{{ $announcementsOnHome }}</strong> live on the home page
                    @if($announcementsTotal > 0)
                        &middot; <strong>{{ $announcementsTotal }}</strong> total
                    @endif
                </div>
            </div>
        </div>
        <a href="{{ route('admin.announcements.index') }}" class="btn btn-sm fw-semibold px-3"
           style="background:#0c1f33;color:#fff;border:none;">
            <i class="bi bi-pencil-square me-1"></i>Manage announcements
        </a>
    </div>
</div>

<div class="row g-4">

    {{-- Recent Requests --}}
    <div class="col-xl-8">
        <div class="dash-panel h-100">
            <div class="card-header border-0 pt-4 pb-3 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h6 class="fw-bold mb-0" style="color:var(--wbs-navy,#0c1f33);">Recent consultation requests</h6>
                <a href="{{ route('admin.requests.index') }}"
                   class="btn btn-sm fw-semibold"
                   style="border:1px solid #d91f2a;color:#d91f2a;background:#fff;">
                    View all
                </a>
            </div>

            <div class="card-body p-0 border-top" style="border-color: rgba(15,39,68,.06) !important;">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th class="px-4 py-3 small fw-semibold text-uppercase text-muted" style="font-size:.7rem;">Reference</th>
                                <th class="py-3 small fw-semibold text-uppercase text-muted" style="font-size:.7rem;">Student</th>
                                <th class="py-3 small fw-semibold text-uppercase text-muted" style="font-size:.7rem;">Topic</th>
                                <th class="py-3 small fw-semibold text-uppercase text-muted" style="font-size:.7rem;">Urgency</th>
                                <th class="py-3 small fw-semibold text-uppercase text-muted" style="font-size:.7rem;">Status</th>
                                <th class="pe-4 py-3 small fw-semibold text-uppercase text-muted" style="font-size:.7rem;">Date</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($recentRequests as $req)
                            <tr data-href="{{ route('admin.requests.show', $req) }}" class="row-clickable">
                                <td class="px-4">
                                    <a href="{{ route('admin.requests.show', $req) }}"
                                       class="text-decoration-none fw-semibold small"
                                       style="color:#d91f2a;">
                                        {{ $req->reference_number }}
                                    </a>
                                </td>

                                <td>
                                    <div class="fw-semibold small">{{ $req->student->full_name }}</div>
                                    <div class="text-muted" style="font-size:.72rem;">
                                        {{ $req->student->program }}
                                    </div>
                                </td>

                                <td>
                                    <span class="small">
                                        {{ Str::limit($req->researchTopic?->name ?? '—', 25) }}
                                    </span>
                                </td>

                                <td>
                                    <span class="badge badge-urgency-{{ $req->urgency_level }} rounded-pill small">
                                        {{ ucfirst($req->urgency_level) }}
                                    </span>
                                </td>

                                <td>
                                    <span class="badge badge-{{ $req->status }} rounded-pill small">
                                        {{ ucfirst(str_replace('_', ' ', $req->status)) }}
                                    </span>
                                </td>

                                <td class="pe-4">
                                    <span class="small text-muted">
                                        {{ $req->created_at->diffForHumans() }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    No requests yet.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Website Data Section --}}
    <div class="col-xl-8">
        <div class="dash-panel mb-4">
            <div class="card-header border-0 pt-4 pb-3 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h6 class="fw-bold mb-0" style="color:var(--wbs-navy,#0c1f33);">Recent website contact requests</h6>
                <small class="text-muted">From the main website</small>
            </div>

            <div class="card-body p-0 border-top" style="border-color: rgba(15,39,68,.06) !important;">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th class="px-4 py-3 small fw-semibold text-uppercase text-muted" style="font-size:.7rem;">Name</th>
                                <th class="py-3 small fw-semibold text-uppercase text-muted" style="font-size:.7rem;">Email</th>
                                <th class="py-3 small fw-semibold text-uppercase text-muted" style="font-size:.7rem;">Subject</th>
                                <th class="py-3 small fw-semibold text-uppercase text-muted" style="font-size:.7rem;">Status</th>
                                <th class="pe-4 py-3 small fw-semibold text-uppercase text-muted" style="font-size:.7rem;">Date</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($recentContactRequests as $contact)
                            <tr>
                                <td class="px-4">
                                    <div class="fw-semibold small">{{ $contact->name }}</div>
                                    @if($contact->organization)
                                    <div class="text-muted" style="font-size:.72rem;">{{ $contact->organization }}</div>
                                    @endif
                                </td>

                                <td>
                                    <div class="small">{{ $contact->email }}</div>
                                    <div class="text-muted" style="font-size:.72rem;">{{ $contact->phone }}</div>
                                </td>

                                <td>
                                    <span class="small">{{ Str::limit($contact->subject, 30) }}</span>
                                </td>

                                <td>
                                    <span class="badge badge-{{ $contact->status }} rounded-pill small">
                                        {{ ucfirst($contact->status) }}
                                    </span>
                                </td>

                                <td class="pe-4">
                                    <span class="small text-muted">
                                        {{ $contact->created_at->diffForHumans() }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    No website contact requests yet.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="dash-panel">
            <div class="card-header border-0 pt-4 pb-3 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h6 class="fw-bold mb-0" style="color:var(--wbs-navy,#0c1f33);">Recent internship applications</h6>
                <small class="text-muted">From the main website</small>
            </div>

            <div class="card-body p-0 border-top" style="border-color: rgba(15,39,68,.06) !important;">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th class="px-4 py-3 small fw-semibold text-uppercase text-muted" style="font-size:.7rem;">Applicant</th>
                                <th class="py-3 small fw-semibold text-uppercase text-muted" style="font-size:.7rem;">University</th>
                                <th class="py-3 small fw-semibold text-uppercase text-muted" style="font-size:.7rem;">Program</th>
                                <th class="py-3 small fw-semibold text-uppercase text-muted" style="font-size:.7rem;">Status</th>
                                <th class="pe-4 py-3 small fw-semibold text-uppercase text-muted" style="font-size:.7rem;">Date</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($recentInternshipApplications as $application)
                            <tr>
                                <td class="px-4">
                                    <div class="fw-semibold small">{{ $application->full_name }}</div>
                                    <div class="text-muted" style="font-size:.72rem;">{{ $application->email }}</div>
                                </td>

                                <td>
                                    <div class="small">{{ $application->university }}</div>
                                    <div class="text-muted" style="font-size:.72rem;">Year: {{ $application->year_of_study }}</div>
                                </td>

                                <td>
                                    <span class="small">{{ Str::limit($application->course_of_study, 25) }}</span>
                                </td>

                                <td>
                                    <span class="badge badge-{{ $application->status }} rounded-pill small">
                                        {{ ucfirst($application->status) }}
                                    </span>
                                </td>

                                <td class="pe-4">
                                    <span class="small text-muted">
                                        {{ $application->created_at->diffForHumans() }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    No internship applications yet.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Right Side --}}
    <div class="col-xl-4">

        {{-- Upcoming Sessions --}}
        <div class="dash-panel mb-4">
            <div class="card-header border-0 pt-4 pb-3 px-4">
                <h6 class="fw-bold mb-0" style="color:var(--wbs-navy,#0c1f33);">Upcoming sessions</h6>
            </div>

            <div class="card-body px-4 pb-4 border-top" style="border-color: rgba(15,39,68,.06) !important;">
                @forelse($upcomingSchedules as $sched)
                <div class="d-flex gap-3 py-3 border-bottom" style="border-color: rgba(15,39,68,.06) !important;">
                    <div class="rounded-3 text-center px-2 py-2 flex-shrink-0"
                         style="background:linear-gradient(180deg,#fef2f2,#fee2e2);color:#b91c1c;min-width:52px;">
                        <div class="fw-bold" style="font-size:1.1rem;">
                            {{ $sched->slot->slot_date->format('d') }}
                        </div>
                        <div style="font-size:.65rem;">
                            {{ $sched->slot->slot_date->format('M') }}
                        </div>
                    </div>

                    <div class="overflow-hidden">
                        <div class="fw-semibold small text-truncate">
                            {{ $sched->consultationRequest->student->full_name }}
                        </div>
                        <div class="text-muted" style="font-size:.72rem;">
                            {{ $sched->slot->time_range }}
                        </div>

                        @if($sched->slot->location)
                        <div class="text-muted" style="font-size:.72rem;">
                            <i class="bi bi-geo-alt me-1"></i>{{ $sched->slot->location }}
                        </div>
                        @endif
                    </div>
                </div>
                @empty
                <p class="text-muted small py-2 mb-0">No upcoming sessions.</p>
                @endforelse

                <a href="{{ route('admin.schedules.index') }}"
                   class="btn btn-sm w-100 mt-2 fw-semibold"
                   style="border:1px solid #d91f2a;color:#d91f2a;background:#fff;">
                    View all schedules
                </a>
            </div>
        </div>

        {{-- Quick Actions --}}
        <div class="dash-panel">
            <div class="card-header border-0 pt-4 pb-3 px-4">
                <h6 class="fw-bold mb-0" style="color:var(--wbs-navy,#0c1f33);">Quick actions</h6>
            </div>

            <div class="card-body px-4 pb-4 border-top" style="border-color: rgba(15,39,68,.06) !important;">
                <div class="d-grid gap-2">

                    <a href="{{ route('admin.requests.index', ['status' => 'pending']) }}"
                       class="btn fw-semibold text-white rounded-3 py-2"
                       style="background:linear-gradient(135deg,#d91f2a,#9b1420);border:none;box-shadow:0 4px 14px rgba(217,31,42,.35);">
                        <i class="bi bi-clock me-2"></i>
                        Review pending ({{ $stats['pending'] }})
                    </a>

                    <a href="{{ route('admin.slots.create') }}"
                       class="btn fw-semibold rounded-3 py-2"
                       style="border:1px solid rgba(15,39,68,.12);color:#0c1f33;background:#fafbfc;">
                        <i class="bi bi-plus-circle me-2"></i>
                        Add time slot
                    </a>

                    <a href="{{ route('admin.reports.index') }}"
                       class="btn fw-semibold rounded-3 py-2"
                       style="border:1px solid rgba(15,39,68,.12);color:#475569;background:#fff;">
                        <i class="bi bi-bar-chart me-2"></i>
                        View reports
                    </a>

                    <a href="{{ route('admin.reports.export', ['format' => 'csv']) }}"
                       class="btn fw-semibold rounded-3 py-2"
                       style="border:1px solid #e8a020;color:#92400e;background:#fffbeb;">
                        <i class="bi bi-download me-2"></i>
                        Export CSV
                    </a>

                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('tr[data-href]').forEach(function (row) {
        row.addEventListener('click', function () {
            window.location = row.dataset.href;
        });
    });
</script>
@endpush