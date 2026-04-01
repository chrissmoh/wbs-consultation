@extends('layouts.admin')
@section('title', 'Time Slots')
@section('breadcrumb')
    <li class="breadcrumb-item active">Time Slots</li>
@endsection

@section('content')
<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
        <h1><i class="bi bi-calendar3 me-2"></i>Consultation Time Slots</h1>
        <p class="text-muted small mb-0">Manage available appointment slots</p>
    </div>
    <a href="{{ route('admin.slots.create') }}" class="btn btn-primary fw-semibold">
        <i class="bi bi-plus-circle me-1"></i>Add Slot
    </a>
</div>

<div class="card border-0 shadow-sm rounded-3">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th class="px-4 py-3 small text-uppercase text-muted fw-semibold" style="font-size:.7rem;">Date</th>
                    <th class="py-3 small text-uppercase text-muted fw-semibold" style="font-size:.7rem;">Time</th>
                    <th class="py-3 small text-uppercase text-muted fw-semibold" style="font-size:.7rem;">Location</th>
                    <th class="py-3 small text-uppercase text-muted fw-semibold" style="font-size:.7rem;">Capacity</th>
                    <th class="py-3 small text-uppercase text-muted fw-semibold" style="font-size:.7rem;">Booked</th>
                    <th class="py-3 small text-uppercase text-muted fw-semibold" style="font-size:.7rem;">Available</th>
                    <th class="py-3 small text-uppercase text-muted fw-semibold" style="font-size:.7rem;">Created By</th>
                    <th class="pe-4 py-3 small text-uppercase text-muted fw-semibold" style="font-size:.7rem;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($slots as $slot)
                <tr class="{{ $slot->slot_date->isPast() ? 'opacity-50' : '' }}">
                    <td class="px-4">
                        <div class="fw-semibold small">{{ $slot->slot_date->format('D, d M Y') }}</div>
                        @if($slot->slot_date->isToday())
                            <span class="badge bg-warning text-dark" style="font-size:.65rem;">Today</span>
                        @endif
                    </td>
                    <td class="small">{{ $slot->time_range }}</td>
                    <td class="small">{{ $slot->location ?? '—' }}</td>
                    <td class="small">{{ $slot->capacity }}</td>
                    <td>
                        <span class="{{ $slot->booked_count >= $slot->capacity ? 'text-danger fw-semibold' : 'text-success' }} small">
                            {{ $slot->booked_count }}
                        </span>
                    </td>
                    <td>
                        @if($slot->is_available && $slot->remaining_capacity > 0)
                            <span class="badge bg-success-subtle text-success small">Available ({{ $slot->remaining_capacity }})</span>
                        @else
                            <span class="badge bg-danger-subtle text-danger small">{{ $slot->is_available ? 'Full' : 'Disabled' }}</span>
                        @endif
                    </td>
                    <td class="small text-muted">{{ $slot->creator->name }}</td>
                    <td class="pe-4">
                        <div class="d-flex gap-1">
                            <a href="{{ route('admin.slots.edit', $slot) }}"
                               class="btn btn-xs btn-outline-secondary" style="padding:.2rem .6rem;font-size:.75rem;">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.slots.toggle', $slot) }}">
                                @csrf @method('PATCH')
                                <button class="btn btn-xs {{ $slot->is_available ? 'btn-outline-warning' : 'btn-outline-success' }}"
                                        style="padding:.2rem .6rem;font-size:.75rem;"
                                        title="{{ $slot->is_available ? 'Disable' : 'Enable' }}">
                                    <i class="bi {{ $slot->is_available ? 'bi-pause-circle' : 'bi-play-circle' }}"></i>
                                </button>
                            </form>
                            <form method="POST" action="{{ route('admin.slots.destroy', $slot) }}"
                                  onsubmit="return confirm('Delete this slot?')">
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
                    <td colspan="8" class="text-center py-5 text-muted">
                        <i class="bi bi-calendar-x fs-2 d-block mb-2"></i>No time slots created yet.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($slots->hasPages())
    <div class="card-footer bg-white border-0 px-4 py-3">{{ $slots->links() }}</div>
    @endif
</div>
@endsection
