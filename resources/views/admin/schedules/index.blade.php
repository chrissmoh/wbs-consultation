@extends('layouts.admin')
@section('title', 'Schedules')
@section('breadcrumb')
    <li class="breadcrumb-item active">Schedules</li>
@endsection

@section('content')
<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
        <h1><i class="bi bi-calendar-check me-2"></i>Consultation Schedules</h1>
        <p class="text-muted small mb-0">{{ $schedules->total() }} schedule(s)</p>
    </div>
</div>

{{-- Filters --}}
<div class="card border-0 shadow-sm rounded-3 mb-4">
    <div class="card-body p-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Statuses</option>
                    @foreach(['scheduled','completed','no_show','cancelled'] as $s)
                    <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst(str_replace('_',' ',$s)) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <input type="date" name="date" class="form-control form-control-sm" value="{{ request('date') }}" placeholder="Filter by date">
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button class="btn btn-sm btn-primary flex-fill"><i class="bi bi-filter"></i> Filter</button>
                <a href="{{ route('admin.schedules.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-x"></i></a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-3">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th class="px-4 py-3 small text-uppercase text-muted fw-semibold" style="font-size:.7rem;">Reference</th>
                    <th class="py-3 small text-uppercase text-muted fw-semibold" style="font-size:.7rem;">Student</th>
                    <th class="py-3 small text-uppercase text-muted fw-semibold" style="font-size:.7rem;">Date & Time</th>
                    <th class="py-3 small text-uppercase text-muted fw-semibold" style="font-size:.7rem;">Location</th>
                    <th class="py-3 small text-uppercase text-muted fw-semibold" style="font-size:.7rem;">Consultant</th>
                    <th class="py-3 small text-uppercase text-muted fw-semibold" style="font-size:.7rem;">Status</th>
                    <th class="pe-4 py-3 small text-uppercase text-muted fw-semibold" style="font-size:.7rem;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($schedules as $sched)
                <tr>
                    <td class="px-4">
                        <a href="{{ route('admin.requests.show', $sched->consultationRequest) }}"
                           class="fw-semibold text-primary text-decoration-none small">
                            {{ $sched->consultationRequest->reference_number }}
                        </a>
                    </td>
                    <td>
                        <div class="fw-semibold small">{{ $sched->consultationRequest->student->full_name }}</div>
                        <div class="text-muted" style="font-size:.72rem;">{{ $sched->consultationRequest->student->program }}</div>
                    </td>
                    <td>
                        <div class="fw-semibold small">{{ $sched->slot->slot_date->format('D, d M Y') }}</div>
                        <div class="text-muted" style="font-size:.72rem;">{{ $sched->slot->time_range }}</div>
                    </td>
                    <td class="small">{{ $sched->slot->location ?? '—' }}</td>
                    <td class="small">{{ $sched->consultant_name ?? '—' }}</td>
                    <td>
                        <span class="badge rounded-pill small badge-{{ $sched->status }}">
                            {{ ucfirst(str_replace('_',' ',$sched->status)) }}
                        </span>
                    </td>
                    <td class="pe-4">
                        <div class="d-flex gap-1">
                            <a href="{{ route('admin.schedules.show', $sched) }}"
                               class="btn btn-xs btn-outline-primary" style="padding:.2rem .6rem;font-size:.75rem;">
                                <i class="bi bi-eye"></i>
                            </a>
                            @if($sched->status === 'scheduled')
                            <form method="POST" action="{{ route('admin.schedules.complete', $sched) }}">
                                @csrf @method('PATCH')
                                <button class="btn btn-xs btn-outline-success" style="padding:.2rem .6rem;font-size:.75rem;" title="Mark Complete">
                                    <i class="bi bi-check-circle"></i>
                                </button>
                            </form>
                            <form method="POST" action="{{ route('admin.schedules.no-show', $sched) }}"
                                  onsubmit="return confirm('Mark as no-show?')">
                                @csrf @method('PATCH')
                                <button class="btn btn-xs btn-outline-secondary" style="padding:.2rem .6rem;font-size:.75rem;" title="No Show">
                                    <i class="bi bi-person-dash"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5 text-muted">
                        <i class="bi bi-calendar-x fs-2 d-block mb-2"></i>No schedules found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($schedules->hasPages())
    <div class="card-footer bg-white border-0 px-4 py-3">{{ $schedules->links() }}</div>
    @endif
</div>
@endsection
