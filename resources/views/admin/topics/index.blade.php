@extends('layouts.admin')
@section('title', 'Research Topics')
@section('breadcrumb')
    <li class="breadcrumb-item active">Research Topics</li>
@endsection

@section('content')
<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
        <h1><i class="bi bi-tags me-2"></i>Research Topics</h1>
        <p class="text-muted small mb-0">Manage consultation topic categories</p>
    </div>
    <a href="{{ route('admin.topics.create') }}" class="btn btn-primary fw-semibold">
        <i class="bi bi-plus-circle me-1"></i>Add Topic
    </a>
</div>

<div class="card border-0 shadow-sm rounded-3">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th class="px-4 py-3 small text-uppercase text-muted fw-semibold" style="font-size:.7rem;">#</th>
                    <th class="py-3 small text-uppercase text-muted fw-semibold" style="font-size:.7rem;">Name</th>
                    <th class="py-3 small text-uppercase text-muted fw-semibold" style="font-size:.7rem;">Description</th>
                    <th class="py-3 small text-uppercase text-muted fw-semibold" style="font-size:.7rem;">Requests</th>
                    <th class="py-3 small text-uppercase text-muted fw-semibold" style="font-size:.7rem;">Status</th>
                    <th class="pe-4 py-3 small text-uppercase text-muted fw-semibold" style="font-size:.7rem;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($topics as $topic)
                <tr>
                    <td class="px-4 small text-muted">{{ $loop->iteration }}</td>
                    <td class="fw-semibold small">{{ $topic->name }}</td>
                    <td class="small text-muted">{{ Str::limit($topic->description, 60) ?? '—' }}</td>
                    <td><span class="badge bg-light text-muted">{{ $topic->consultation_requests_count }}</span></td>
                    <td>
                        @if($topic->is_active)
                            <span class="badge bg-success-subtle text-success">Active</span>
                        @else
                            <span class="badge bg-danger-subtle text-danger">Inactive</span>
                        @endif
                    </td>
                    <td class="pe-4">
                        <div class="d-flex gap-1">
                            <a href="{{ route('admin.topics.edit', $topic) }}"
                               class="btn btn-xs btn-outline-secondary" style="padding:.2rem .6rem;font-size:.75rem;">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.topics.destroy', $topic) }}"
                                  onsubmit="return confirm('Delete this topic?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-xs btn-outline-danger" style="padding:.2rem .6rem;font-size:.75rem;">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5 text-muted">
                        <i class="bi bi-tags fs-2 d-block mb-2"></i>No research topics yet.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($topics->hasPages())
    <div class="card-footer bg-white border-0 px-4 py-3">{{ $topics->links() }}</div>
    @endif
</div>
@endsection
