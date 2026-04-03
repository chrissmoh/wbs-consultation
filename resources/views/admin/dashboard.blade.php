@extends('layouts.admin')
@section('title', 'Dashboard')
@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@push('styles')
<style>
    .stat-card .stat-number { font-size: 2rem; font-weight: 700; line-height: 1; }
    .stat-card .stat-label  { font-size: .8rem; color: #6b7280; font-weight: 500; margin-top: .25rem; }
    .stat-card .stat-icon   {
        width: 48px; height: 48px;
        border-radius: .75rem;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.3rem;
    }

    .row-clickable { cursor: pointer; }

    /* 🔴 Red icon variants */
    .si-1 { background: #fdecea; color: #ed1b24; }
    .si-2 { background: #fdecea; color: #c4121a; }
    .si-3 { background: #fdecea; color: #b71c1c; }
    .si-4 { background: #fdecea; color: #ed1b24; }
    .si-5 { background: #fdecea; color: #c4121a; }
    .si-6 { background: #fdecea; color: #b71c1c; }
    .si-7 { background: #fdecea; color: #ed1b24; }
    .si-8 { background: #fdecea; color: #c4121a; }
    .si-9 { background: #fdecea; color: #b71c1c; }
</style>
@endpush

@section('content')
<div class="page-header">
    <h1><i class="bi bi-speedometer2 me-2" style="color:#ed1b24;"></i>Dashboard</h1>
    <p class="text-muted small mb-0">Overview of all consultation requests and activities</p>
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

<div class="row g-4">

    {{-- Recent Requests --}}
    <div class="col-xl-8">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white border-0 pt-4 pb-0 px-4 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0">Recent Consultation Requests</h6>
                <a href="{{ route('admin.requests.index') }}"
                   class="btn btn-sm fw-semibold"
                   style="border:1px solid #ed1b24;color:#ed1b24;">
                    View All
                </a>
            </div>

            <div class="card-body p-0">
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
                                       style="color:#ed1b24;">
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
                                        {{ Str::limit($req->researchTopic->name, 25) }}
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

    {{-- Right Side --}}
    <div class="col-xl-4">

        {{-- Upcoming Sessions --}}
        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-header bg-white border-0 pt-4 pb-0 px-4">
                <h6 class="fw-bold mb-0">Upcoming Sessions</h6>
            </div>

            <div class="card-body px-4">
                @forelse($upcomingSchedules as $sched)
                <div class="d-flex gap-3 py-2 border-bottom">
                    <div class="rounded-2 text-center px-2 py-1 flex-shrink-0"
                         style="background:#fdecea;color:#ed1b24;min-width:48px;">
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
                   class="btn btn-sm w-100 mt-3 fw-semibold"
                   style="border:1px solid #ed1b24;color:#ed1b24;">
                    View All Schedules
                </a>
            </div>
        </div>

        {{-- Quick Actions --}}
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white border-0 pt-4 pb-0 px-4">
                <h6 class="fw-bold mb-0">Quick Actions</h6>
            </div>

            <div class="card-body px-4 pb-4">
                <div class="d-grid gap-2">

                    <a href="{{ route('admin.requests.index', ['status' => 'pending']) }}"
                       class="btn fw-semibold text-white"
                       style="background:#ed1b24;">
                        <i class="bi bi-clock me-2"></i>
                        Review Pending ({{ $stats['pending'] }})
                    </a>

                    <a href="{{ route('admin.slots.create') }}"
                       class="btn fw-semibold"
                       style="border:1px solid #ed1b24;color:#ed1b24;">
                        <i class="bi bi-plus-circle me-2"></i>
                        Add Time Slot
                    </a>

                    <a href="{{ route('admin.reports.index') }}"
                       class="btn fw-semibold"
                       style="border:1px solid #6c757d;color:#6c757d;">
                        <i class="bi bi-bar-chart me-2"></i>
                        View Reports
                    </a>

                    <a href="{{ route('admin.reports.export', ['format' => 'csv']) }}"
                       class="btn fw-semibold"
                       style="border:1px solid #b71c1c;color:#b71c1c;">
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