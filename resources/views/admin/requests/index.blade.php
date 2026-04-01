@extends('layouts.admin')
@section('title', 'Consultation Requests')
@section('breadcrumb')
    <li class="breadcrumb-item active">Requests</li>
@endsection

@section('content')
<div class="page-header d-flex justify-content-between align-items-start flex-wrap gap-2">
    <div>
        <h1><i class="bi bi-file-earmark-text me-2"></i>Consultation Requests</h1>
        <p class="text-muted small mb-0">{{ $requests->total() }} total request(s)</p>
    </div>
</div>

{{-- Filters --}}
<div class="card border-0 shadow-sm rounded-3 mb-4">
    <div class="card-body p-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <input type="text" name="search" class="form-control form-control-sm"
                       placeholder="Search by name, email, reference…" value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Statuses</option>
                    @foreach(['pending','under_review','approved','scheduled','completed','cancelled','no_show'] as $s)
                    <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>
                        {{ ucfirst(str_replace('_',' ',$s)) }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="urgency" class="form-select form-select-sm">
                    <option value="">All Urgency</option>
                    @foreach(['high','medium','low'] as $u)
                    <option value="{{ $u }}" {{ request('urgency') === $u ? 'selected' : '' }}>{{ ucfirst($u) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="topic" class="form-select form-select-sm">
                    <option value="">All Topics</option>
                    @foreach($topics as $topic)
                    <option value="{{ $topic->id }}" {{ request('topic') == $topic->id ? 'selected' : '' }}>{{ $topic->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-primary flex-fill">
                    <i class="bi bi-filter"></i> Filter
                </button>
                <a href="{{ route('admin.requests.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-x"></i>
                </a>
            </div>
        </form>
    </div>
</div>

{{-- Table --}}
<div class="card border-0 shadow-sm rounded-3">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th class="px-4 py-3 small text-uppercase text-muted fw-semibold" style="font-size:.7rem;">Reference</th>
                    <th class="py-3 small text-uppercase text-muted fw-semibold" style="font-size:.7rem;">Student</th>
                    <th class="py-3 small text-uppercase text-muted fw-semibold" style="font-size:.7rem;">Topic</th>
                    <th class="py-3 small text-uppercase text-muted fw-semibold" style="font-size:.7rem;">Urgency</th>
                    <th class="py-3 small text-uppercase text-muted fw-semibold" style="font-size:.7rem;">Status</th>
                    <th class="py-3 small text-uppercase text-muted fw-semibold" style="font-size:.7rem;">Preferred Date</th>
                    <th class="py-3 small text-uppercase text-muted fw-semibold" style="font-size:.7rem;">Submitted</th>
                    <th class="pe-4 py-3 small text-uppercase text-muted fw-semibold" style="font-size:.7rem;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($requests as $req)
                <tr>
                    <td class="px-4">
                        <a href="{{ route('admin.requests.show', $req) }}" class="fw-semibold text-primary text-decoration-none small">
                            {{ $req->reference_number }}
                        </a>
                    </td>
                    <td>
                        <div class="fw-semibold small">{{ $req->student->full_name }}</div>
                        <div class="text-muted" style="font-size:.72rem;">{{ $req->student->email }}</div>
                    </td>
                    <td><span class="small">{{ Str::limit($req->researchTopic->name, 30) }}</span></td>
                    <td>
                        <span class="badge rounded-pill small badge-urgency-{{ $req->urgency_level }}">
                            {{ ucfirst($req->urgency_level) }}
                        </span>
                    </td>
                    <td>
                        <span class="badge rounded-pill small badge-{{ $req->status }}">
                            {{ ucfirst(str_replace('_', ' ', $req->status)) }}
                        </span>
                    </td>
                    <td class="small text-muted">{{ optional($req->preferred_date)->format('d M Y') ?? '—' }}</td>
                    <td class="small text-muted">{{ $req->created_at->format('d M Y') }}</td>
                    <td class="pe-4">
                        <div class="d-flex gap-1">
                            <a href="{{ route('admin.requests.show', $req) }}"
                               class="btn btn-xs btn-outline-primary" style="padding:.2rem .6rem;font-size:.75rem;">
                                <i class="bi bi-eye"></i>
                            </a>
                            @if(!$req->schedule && in_array($req->status, ['approved','pending','under_review']))
                            <a href="{{ route('admin.schedules.create', $req) }}"
                               class="btn btn-xs btn-outline-success" style="padding:.2rem .6rem;font-size:.75rem;" title="Schedule">
                                <i class="bi bi-calendar-plus"></i>
                            </a>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-5 text-muted">
                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>No requests found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($requests->hasPages())
    <div class="card-footer bg-white border-0 px-4 py-3">
        {{ $requests->links() }}
    </div>
    @endif
</div>
@endsection
