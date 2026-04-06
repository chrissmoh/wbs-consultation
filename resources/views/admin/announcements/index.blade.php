@extends('layouts.admin')
@section('title', 'Announcements')
@section('breadcrumb')
    <li class="breadcrumb-item active">Announcements</li>
@endsection

@section('content')
<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
        <h1><i class="bi bi-megaphone me-2"></i>Announcements</h1>
        <p class="text-muted small mb-0">Categories, optional start/end dates, and the home switch control what visitors see right now.</p>
    </div>
    <a href="{{ route('admin.announcements.create') }}" class="btn btn-primary fw-semibold">
        <i class="bi bi-plus-circle me-1"></i>New announcement
    </a>
</div>

<div class="card border-0 shadow-sm rounded-3">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th class="px-4 py-3 small text-uppercase text-muted fw-semibold" style="font-size:.7rem;">Title</th>
                    <th class="py-3 small text-uppercase text-muted fw-semibold" style="font-size:.7rem;">Category</th>
                    <th class="py-3 small text-uppercase text-muted fw-semibold" style="font-size:.7rem;">Preview</th>
                    <th class="py-3 small text-uppercase text-muted fw-semibold" style="font-size:.7rem;">Window</th>
                    <th class="py-3 small text-uppercase text-muted fw-semibold" style="font-size:.7rem;">Status</th>
                    <th class="py-3 small text-uppercase text-muted fw-semibold" style="font-size:.7rem;">Order</th>
                    <th class="py-3 small text-uppercase text-muted fw-semibold" style="font-size:.7rem;">Home page</th>
                    <th class="py-3 small text-uppercase text-muted fw-semibold" style="font-size:.7rem;">Updated</th>
                    <th class="pe-4 py-3 small text-uppercase text-muted fw-semibold" style="font-size:.7rem;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($announcements as $row)
                <tr>
                    <td class="px-4 fw-semibold small">{{ $row->title }}</td>
                    <td class="small text-muted">{{ $row->categoryLabel() }}</td>
                    <td class="small text-muted">{{ Str::limit(strip_tags($row->body), 56) }}</td>
                    <td class="small text-muted" style="max-width:11rem;">
                        @if($row->starts_at || $row->ends_at)
                            @if($row->starts_at)<div>From {{ $row->starts_at->format('d M Y H:i') }}</div>@endif
                            @if($row->ends_at)<div>Until {{ $row->ends_at->format('d M Y H:i') }}</div>@endif
                        @else
                            <span class="text-muted">No date limit</span>
                        @endif
                    </td>
                    <td>
                        @php $viz = $row->homeVisibilityAdminLabel(); @endphp
                        <span class="badge rounded-pill {{ match($viz) {
                            'Live' => 'bg-success-subtle text-success',
                            'Scheduled' => 'bg-primary-subtle text-primary',
                            'Ended' => 'bg-secondary-subtle text-secondary',
                            default => 'bg-light text-secondary border',
                        } }}" style="font-size:.65rem;">{{ $viz }}</span>
                    </td>
                    <td class="small text-muted">{{ $row->sort_order }}</td>
                    <td>
                        <form method="POST" action="{{ route('admin.announcements.toggle-home', $row) }}" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                    class="btn btn-sm {{ $row->publish_on_home ? 'btn-success' : 'btn-outline-secondary' }}"
                                    style="font-size:.72rem;">
                                @if($row->publish_on_home)
                                    <i class="bi bi-house-check me-1"></i>Published
                                @else
                                    <i class="bi bi-house me-1"></i>Off
                                @endif
                            </button>
                        </form>
                    </td>
                    <td class="small text-muted">{{ $row->updated_at->format('d M Y H:i') }}</td>
                    <td class="pe-4">
                        <div class="d-flex gap-1">
                            <a href="{{ route('admin.announcements.edit', $row) }}"
                               class="btn btn-xs btn-outline-secondary" style="padding:.2rem .6rem;font-size:.75rem;">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.announcements.destroy', $row) }}"
                                  onsubmit="return confirm('Delete this announcement?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-xs btn-outline-danger" style="padding:.2rem .6rem;font-size:.75rem;">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center py-5 text-muted">
                        <i class="bi bi-megaphone fs-2 d-block mb-2"></i>No announcements yet. Create one to show on the home page.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($announcements->hasPages())
        <div class="card-footer bg-white border-0 px-4 py-3">{{ $announcements->links() }}</div>
    @endif
</div>
@endsection
