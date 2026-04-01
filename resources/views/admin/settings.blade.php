@extends('layouts.admin')
@section('title', 'System Settings')
@section('breadcrumb')
    <li class="breadcrumb-item active">Settings</li>
@endsection

@section('content')
<div class="page-header">
    <h1><i class="bi bi-gear me-2"></i>System Settings</h1>
    <p class="text-muted small mb-0">Configure application behaviour and mail delivery</p>
</div>

<div style="max-width:720px;">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.settings.update') }}">
        @csrf @method('PATCH')

        {{-- ── General ── --}}
        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                <h6 class="fw-bold mb-0">
                    <i class="bi bi-sliders text-primary me-2"></i>General
                </h6>
            </div>
            <div class="card-body p-4">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Application Name <span class="text-danger">*</span></label>
                    <input type="text" name="APP_NAME"
                           class="form-control @error('APP_NAME') is-invalid @enderror"
                           value="{{ old('APP_NAME', $settings['APP_NAME']) }}"
                           placeholder="WBS Consultation">
                    @error('APP_NAME')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <div class="form-text">Displayed in the browser title and notification emails.</div>
                </div>
            </div>
        </div>

        {{-- ── Mail ── --}}
        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                <h6 class="fw-bold mb-0">
                    <i class="bi bi-envelope text-warning me-2"></i>Mail / Notification Delivery
                </h6>
            </div>
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Mail Driver</label>
                        <select name="MAIL_MAILER" class="form-select @error('MAIL_MAILER') is-invalid @enderror">
                            @foreach(['log' => 'log (dev only)', 'smtp' => 'SMTP', 'sendmail' => 'Sendmail',
                                      'mailgun' => 'Mailgun', 'ses' => 'Amazon SES', 'postmark' => 'Postmark'] as $v => $l)
                                <option value="{{ $v }}" {{ ($settings['MAIL_MAILER'] ?? 'log') === $v ? 'selected' : '' }}>
                                    {{ $l }}
                                </option>
                            @endforeach
                        </select>
                        @error('MAIL_MAILER')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">SMTP Host</label>
                        <input type="text" name="MAIL_HOST"
                               class="form-control @error('MAIL_HOST') is-invalid @enderror"
                               value="{{ old('MAIL_HOST', $settings['MAIL_HOST']) }}"
                               placeholder="smtp.mailtrap.io">
                        @error('MAIL_HOST')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Port</label>
                        <input type="number" name="MAIL_PORT"
                               class="form-control @error('MAIL_PORT') is-invalid @enderror"
                               value="{{ old('MAIL_PORT', $settings['MAIL_PORT']) }}"
                               placeholder="587">
                        @error('MAIL_PORT')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Username</label>
                        <input type="text" name="MAIL_USERNAME"
                               class="form-control"
                               value="{{ old('MAIL_USERNAME', $settings['MAIL_USERNAME']) }}">
                    </div>
                    <div class="col-md-5">
                        <label class="form-label fw-semibold">Password</label>
                        <div class="input-group">
                            <input type="password" name="MAIL_PASSWORD" id="mailPwd"
                                   class="form-control"
                                   value="{{ old('MAIL_PASSWORD', $settings['MAIL_PASSWORD']) }}">
                            <button type="button" class="btn btn-outline-secondary"
                                    onclick="toggleMailPwd()">
                                <i class="bi bi-eye" id="mailPwdIcon"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">From Address</label>
                        <input type="email" name="MAIL_FROM_ADDRESS"
                               class="form-control @error('MAIL_FROM_ADDRESS') is-invalid @enderror"
                               value="{{ old('MAIL_FROM_ADDRESS', $settings['MAIL_FROM_ADDRESS']) }}"
                               placeholder="noreply@wbs.com">
                        @error('MAIL_FROM_ADDRESS')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">From Name</label>
                        <input type="text" name="MAIL_FROM_NAME"
                               class="form-control @error('MAIL_FROM_NAME') is-invalid @enderror"
                               value="{{ old('MAIL_FROM_NAME', $settings['MAIL_FROM_NAME']) }}"
                               placeholder="WBS Consultation">
                        @error('MAIL_FROM_NAME')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- ── Save ── --}}
        <div class="d-flex align-items-center gap-3">
            <button type="submit" class="btn btn-primary fw-semibold px-4">
                <i class="bi bi-floppy me-1"></i>Save Settings
            </button>
            <span class="text-muted small">
                <i class="bi bi-info-circle me-1"></i>
                Restart the dev server after changing env values for them to take effect.
            </span>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    function toggleMailPwd() {
        var i = document.getElementById('mailPwd');
        var icon = document.getElementById('mailPwdIcon');
        if (i.type === 'password') {
            i.type = 'text';
            icon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            i.type = 'password';
            icon.classList.replace('bi-eye-slash', 'bi-eye');
        }
    }
</script>
@endpush
