@extends('layouts.admin')
@section('title', $student->full_name)
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.students.index') }}">Students</a></li>
    <li class="breadcrumb-item active">{{ $student->full_name }}</li>
@endsection

@section('content')
<div class="page-header">
    <h1>{{ $student->full_name }}</h1>
    <p class="text-muted small mb-0">{{ $student->program }} &middot; {{ $student->consultationRequests->count() }} request(s)</p>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                <h6 class="fw-bold"><i class="bi bi-person-circle me-2 text-primary"></i>Student Profile</h6>
            </div>
            <div class="card-body px-4 pb-4 small">
                <dl class="row mb-0">
                    <dt class="col-5 text-muted">Full Name</dt>
                    <dd class="col-7 fw-semibold">{{ $student->full_name }}</dd>
                    <dt class="col-5 text-muted">Email</dt>
                    <dd class="col-7">{{ $student->email }}</dd>
                    @if($student->phone)
                    <dt class="col-5 text-muted">Phone</dt>
                    <dd class="col-7">{{ $student->phone }}</dd>
                    @endif
                    @if($student->matric_number)
                    <dt class="col-5 text-muted">Matric No.</dt>
                    <dd class="col-7">{{ $student->matric_number }}</dd>
                    @endif
                    <dt class="col-5 text-muted">Program</dt>
                    <dd class="col-7">{{ $student->program }}</dd>
                    @if($student->faculty)
                    <dt class="col-5 text-muted">Faculty</dt>
                    <dd class="col-7">{{ $student->faculty }}</dd>
                    @endif
                    @if($student->university)
                    <dt class="col-5 text-muted">University</dt>
                    <dd class="col-7">{{ $student->university }}</dd>
                    @endif
                    @if($student->supervisor_name)
                    <dt class="col-5 text-muted">Supervisor</dt>
                    <dd class="col-7">{{ $student->supervisor_name }}</dd>
                    @endif
                    @if($student->enrollment_year)
                    <dt class="col-5 text-muted">Enrolled</dt>
                    <dd class="col-7">{{ $student->enrollment_year }}</dd>
                    @endif
                    <dt class="col-5 text-muted">Registered</dt>
                    <dd class="col-7">{{ $student->created_at->format('d M Y') }}</dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                <h6 class="fw-bold"><i class="bi bi-file-earmark-text me-2 text-primary"></i>Consultation History</h6>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="px-4 py-3 small text-uppercase text-muted fw-semibold" style="font-size:.7rem;">Reference</th>
                            <th class="py-3 small text-uppercase text-muted fw-semibold" style="font-size:.7rem;">Topic</th>
                            <th class="py-3 small text-uppercase text-muted fw-semibold" style="font-size:.7rem;">Status</th>
                            <th class="py-3 small text-uppercase text-muted fw-semibold" style="font-size:.7rem;">Scheduled</th>
                            <th class="pe-4 py-3 small text-uppercase text-muted fw-semibold" style="font-size:.7rem;">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($student->consultationRequests as $req)
                        <tr>
                            <td class="px-4">
                                <a href="{{ route('admin.requests.show', $req) }}"
                                   class="fw-semibold text-primary text-decoration-none small">
                                    {{ $req->reference_number }}
                                </a>
                            </td>
                            <td class="small">{{ $req->researchTopic->name }}</td>
                            <td>
                                <span class="badge rounded-pill small badge-{{ $req->status }}">
                                    {{ ucfirst(str_replace('_',' ',$req->status)) }}
                                </span>
                            </td>
                            <td class="small">
                                @if($req->schedule)
                                    {{ $req->schedule->slot->slot_date->format('d M Y') }}
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td class="pe-4 small text-muted">{{ $req->created_at->format('d M Y') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">No requests yet.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
