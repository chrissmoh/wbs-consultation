@extends('layouts.admin')
@section('title', 'New announcement')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.announcements.index') }}">Announcements</a></li>
    <li class="breadcrumb-item active">New</li>
@endsection

@section('content')
<div class="page-header"><h1><i class="bi bi-plus-circle me-2"></i>New announcement</h1></div>
<div style="max-width:720px;">
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('admin.announcements.store') }}">
                @csrf
                @include('admin.announcements._form', ['announcement' => null])
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary fw-semibold px-4">
                        <i class="bi bi-check-circle me-1"></i>Save
                    </button>
                    <a href="{{ route('admin.announcements.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
