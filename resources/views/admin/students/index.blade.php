@extends('layouts.admin')
@section('title', 'Students')
@section('breadcrumb')
    <li class="breadcrumb-item active">Students</li>
@endsection

@section('content')
<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
        <h1><i class="bi bi-people me-2"></i>Students</h1>
        <p class="text-muted small mb-0">{{ $students->total() }} registered student(s)</p>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-3 mb-4">
    <div class="card-body p-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control form-control-sm"
                       placeholder="Search by name, email, matric…" value="{{ request('search') }}">
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button class="btn btn-sm btn-primary flex-fill"><i class="bi bi-search"></i> Search</button>
                <a href="{{ route('admin.students.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-x"></i></a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-3">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th class="px-4 py-3 small text-uppercase text-muted fw-semibold" style="font-size:.7rem;">Name</th>
                    <th class="py-3 small text-uppercase text-muted fw-semibold" style="font-size:.7rem;">Email</th>
                    <th class="py-3 small text-uppercase text-muted fw-semibold" style="font-size:.7rem;">Matric No.</th>
                    <th class="py-3 small text-uppercase text-muted fw-semibold" style="font-size:.7rem;">Program</th>
                    <th class="py-3 small text-uppercase text-muted fw-semibold" style="font-size:.7rem;">Requests</th>
                    <th class="pe-4 py-3 small text-uppercase text-muted fw-semibold" style="font-size:.7rem;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $student)
                <tr>
                    <td class="px-4">
                        <div class="fw-semibold small">{{ $student->full_name }}</div>
                        @if($student->university)
                        <div class="text-muted" style="font-size:.72rem;">{{ $student->university }}</div>
                        @endif
                    </td>
                    <td class="small">{{ $student->email }}</td>
                    <td class="small text-muted">{{ $student->matric_number ?? '—' }}</td>
                    <td class="small">{{ Str::limit($student->program, 35) }}</td>
                    <td><span class="badge bg-light text-muted">{{ $student->consultation_requests_count }}</span></td>
                    <td class="pe-4">
                        <a href="{{ route('admin.students.show', $student) }}"
                           class="btn btn-xs btn-outline-primary" style="padding:.2rem .6rem;font-size:.75rem;">
                            <i class="bi bi-eye"></i> View
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5 text-muted">
                        <i class="bi bi-people fs-2 d-block mb-2"></i>No students found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($students->hasPages())
    <div class="card-footer bg-white border-0 px-4 py-3">{{ $students->links() }}</div>
    @endif
</div>
@endsection
