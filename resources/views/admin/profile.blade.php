@extends('layouts.admin')
@section('title', 'My Profile')
@section('breadcrumb')
    <li class="breadcrumb-item active">My Profile</li>
@endsection

@section('content')
<div class="page-header">
    <h1><i class="bi bi-person-circle me-2"></i>My Profile</h1>
    <p class="text-muted small mb-0">Manage your account information and password</p>
</div>

<div class="row g-4" style="max-width:860px;">

    {{-- ── Avatar card ── --}}
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-3 text-center p-4">
            <div class="rounded-circle mx-auto d-flex align-items-center justify-content-center fw-bold mb-3"
                 style="width:80px;height:80px;background:#e8f4ff;color:#1a3a5c;font-size:2rem;">
                {{ strtoupper(substr($user->name, 0, 2)) }}
            </div>
            <div class="fw-bold fs-6">{{ $user->name }}</div>
            <div class="text-muted small">{{ $user->email }}</div>
            <span class="badge mt-2 px-3 py-1 rounded-pill"
                  style="background:#e8f4ff;color:#1a3a5c;font-size:.7rem;font-weight:600;text-transform:capitalize;">
                {{ ucfirst($user->role) }}
            </span>
            <hr class="my-3">
            <dl class="text-start row mb-0 small">
                <dt class="col-5 text-muted">Member since</dt>
                <dd class="col-7">{{ $user->created_at->format('d M Y') }}</dd>
                @if($user->phone)
                <dt class="col-5 text-muted">Phone</dt>
                <dd class="col-7">{{ $user->phone }}</dd>
                @endif
            </dl>
        </div>
    </div>

    <div class="col-md-8">

        {{-- ── Update profile ── --}}
        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                <h6 class="fw-bold mb-0"><i class="bi bi-pencil-square me-2 text-primary"></i>Profile Information</h6>
            </div>
            <div class="card-body p-4">

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show py-2 small mb-3" role="alert">
                        <i class="bi bi-check-circle-fill me-1"></i>{{ session('success') }}
                        <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.profile.update') }}">
                    @csrf @method('PATCH')
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $user->name) }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Email Address</label>
                            <input type="email" class="form-control bg-light" value="{{ $user->email }}" disabled>
                            <div class="form-text">Email cannot be changed. Contact your system administrator.</div>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Phone Number</label>
                            <input type="text" name="phone"
                                   class="form-control @error('phone') is-invalid @enderror"
                                   value="{{ old('phone', $user->phone) }}"
                                   placeholder="e.g. 012-3456789">
                            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Role</label>
                            <input type="text" class="form-control bg-light"
                                   value="{{ ucfirst($user->role) }}" disabled>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary fw-semibold px-4">
                                <i class="bi bi-check-circle me-1"></i>Save Changes
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- ── Change password ── --}}
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                <h6 class="fw-bold mb-0"><i class="bi bi-shield-lock me-2 text-warning"></i>Change Password</h6>
            </div>
            <div class="card-body p-4">

                @if(session('password_success'))
                    <div class="alert alert-success alert-dismissible fade show py-2 small mb-3" role="alert">
                        <i class="bi bi-check-circle-fill me-1"></i>{{ session('password_success') }}
                        <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.profile.password') }}" id="pwdForm">
                    @csrf @method('PATCH')
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-semibold">Current Password <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="password" name="current_password" id="curPwd"
                                       class="form-control @error('current_password') is-invalid @enderror"
                                       required>
                                <button type="button" class="btn btn-outline-secondary" onclick="togglePwd('curPwd', this)">
                                    <i class="bi bi-eye"></i>
                                </button>
                                @error('current_password')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">New Password <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="password" name="password" id="newPwd"
                                       class="form-control @error('password') is-invalid @enderror"
                                       required>
                                <button type="button" class="btn btn-outline-secondary" onclick="togglePwd('newPwd', this)">
                                    <i class="bi bi-eye"></i>
                                </button>
                                @error('password')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-text">Min 8 chars, upper + lower + number.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Confirm New Password <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="password" name="password_confirmation" id="cfmPwd"
                                       class="form-control" required>
                                <button type="button" class="btn btn-outline-secondary" onclick="togglePwd('cfmPwd', this)">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>

                        {{-- Strength meter --}}
                        <div class="col-12">
                            <div class="d-flex gap-1 mb-1" id="strengthBars">
                                <div class="flex-fill rounded" style="height:4px;background:#e5e7eb;" id="sb1"></div>
                                <div class="flex-fill rounded" style="height:4px;background:#e5e7eb;" id="sb2"></div>
                                <div class="flex-fill rounded" style="height:4px;background:#e5e7eb;" id="sb3"></div>
                                <div class="flex-fill rounded" style="height:4px;background:#e5e7eb;" id="sb4"></div>
                            </div>
                            <div class="small text-muted" id="strengthLabel"></div>
                        </div>

                        <div class="col-12">
                            <button type="submit" class="btn btn-warning fw-semibold px-4">
                                <i class="bi bi-shield-check me-1"></i>Update Password
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    function togglePwd(id, btn) {
        var input = document.getElementById(id);
        var icon  = btn.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('bi-eye-slash', 'bi-eye');
        }
    }

    document.getElementById('newPwd').addEventListener('input', function () {
        var v = this.value;
        var score = 0;
        if (v.length >= 8)          score++;
        if (/[A-Z]/.test(v))        score++;
        if (/[0-9]/.test(v))        score++;
        if (/[^A-Za-z0-9]/.test(v)) score++;

        var colours = ['', '#ef4444', '#f59e0b', '#3b82f6', '#22c55e'];
        var labels  = ['', 'Weak', 'Fair', 'Good', 'Strong'];
        for (var i = 1; i <= 4; i++) {
            document.getElementById('sb' + i).style.background =
                i <= score ? colours[score] : '#e5e7eb';
        }
        document.getElementById('strengthLabel').textContent =
            v.length ? labels[score] || '' : '';
    });
</script>
@endpush
