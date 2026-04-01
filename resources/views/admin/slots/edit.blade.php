@extends('layouts.admin')
@section('title', 'Edit Slot')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.slots.index') }}">Time Slots</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
<div class="page-header">
    <h1><i class="bi bi-pencil me-2"></i>Edit Time Slot</h1>
</div>
<div style="max-width:600px;">
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('admin.slots.update', $slot) }}">
                @csrf @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Date <span class="text-danger">*</span></label>
                        <input type="date" name="slot_date" class="form-control @error('slot_date') is-invalid @enderror"
                               value="{{ old('slot_date', $slot->slot_date->format('Y-m-d')) }}" required>
                        @error('slot_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Start Time <span class="text-danger">*</span></label>
                        <input type="time" name="start_time" class="form-control @error('start_time') is-invalid @enderror"
                               value="{{ old('start_time', $slot->start_time) }}" required>
                        @error('start_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">End Time <span class="text-danger">*</span></label>
                        <input type="time" name="end_time" class="form-control @error('end_time') is-invalid @enderror"
                               value="{{ old('end_time', $slot->end_time) }}" required>
                        @error('end_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Location / Room</label>
                        <input type="text" name="location" class="form-control"
                               value="{{ old('location', $slot->location) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Capacity <span class="text-danger">*</span></label>
                        <input type="number" name="capacity" class="form-control"
                               value="{{ old('capacity', $slot->capacity) }}" min="{{ $slot->booked_count }}" max="20" required>
                    </div>
                    <div class="col-12">
                    <div class="form-check form-switch">
                        <input type="hidden" name="is_available" value="0">
                        <input class="form-check-input" type="checkbox" name="is_available" value="1"
                               id="isAvailable" {{ old('is_available', $slot->is_available) ? 'checked' : '' }}>
                        <label class="form-check-label" for="isAvailable">Slot is Available</label>
                    </div>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Notes</label>
                        <textarea name="notes" rows="2" class="form-control">{{ old('notes', $slot->notes) }}</textarea>
                    </div>
                    <div class="col-12 d-flex gap-2">
                        <button type="submit" class="btn btn-primary fw-semibold px-4">
                            <i class="bi bi-check-circle me-1"></i>Update Slot
                        </button>
                        <a href="{{ route('admin.slots.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
