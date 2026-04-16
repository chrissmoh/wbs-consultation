@extends('layouts.app')
@section('title', "Master's Research Consultation Visit Form – WBS")
@section('suppress_errors')@endsection

@push('styles')
<style>
    :root {
        --wbs-primary: #1e3a8a;
        --wbs-primary-deep: #1e293b;
        --wbs-secondary: #2563eb;
        --wbs-accent: #2563eb;
        --wbs-bg-soft: #f8fafc;
    }
    /* ── Page wrapper ── */
    .wizard-wrap { max-width: 760px; margin: 0 auto; padding: 2.5rem 1rem 4rem; }
    .consultation-intro {
        background: linear-gradient(135deg, rgba(30,58,138,.08) 0%, rgba(37,99,235,.12) 100%);
        border: 1px solid rgba(30,58,138,.1);
        border-radius: 1rem;
        padding: 1rem 1rem .95rem;
        box-shadow: 0 4px 16px rgba(30,58,138,.06);
    }
    .consultation-intro h1 {
        color: var(--wbs-primary-deep);
        margin-bottom: .55rem;
        font-size: clamp(1.15rem, 2.2vw, 1.55rem);
        line-height: 1.25;
    }
    .consultation-intro p {
        max-width: 66ch;
    }

    /* ── Stepper indicator ── */
    .stepper {
        display: flex;
        align-items: center;
        margin-bottom: 2.5rem;
        position: relative;
    }
    .stepper-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        flex: 1;
        position: relative;
        z-index: 1;
        cursor: default;
    }
    .stepper-circle {
        width: 44px; height: 44px;
        border-radius: 50%;
        border: 2px solid #d1d5db;
        background: #fff;
        color: #9ca3af;
        display: flex; align-items: center; justify-content: center;
        font-weight: 700;
        font-size: .95rem;
        transition: all .3s ease;
        position: relative;
    }
    .stepper-circle i { display: none; font-size: 1.1rem; }
    .stepper-label {
        margin-top: .5rem;
        font-size: .72rem;
        font-weight: 600;
        color: #9ca3af;
        text-transform: uppercase;
        letter-spacing: .6px;
        text-align: center;
        transition: color .3s;
    }
    .stepper-line {
        flex: 1;
        height: 2px;
        background: #e5e7eb;
        margin: 0 -2px;
        margin-bottom: 1.6rem;
        transition: background .4s;
        position: relative;
        z-index: 0;
    }
    /* Active step */
    .stepper-item.active .stepper-circle {
        background: var(--wbs-accent);
        border-color: var(--wbs-accent);
        color: #fff;
        box-shadow: 0 0 0 5px rgba(37,99,235,.15);
    }
    .stepper-item.active .stepper-label { color: var(--wbs-primary-deep); }
    /* Done step */
    .stepper-item.done .stepper-circle {
        background: var(--wbs-primary);
        border-color: var(--wbs-primary);
        color: #fff;
    }
    .stepper-item.done .stepper-circle .step-num  { display: none; }
    .stepper-item.done .stepper-circle i          { display: block; }
    .stepper-item.done .stepper-label             { color: var(--wbs-primary); }
    .stepper-line.done                            { background: var(--wbs-primary); }

    /* ── Step panels ── */
    .step-panel {
        background: #fff;
        border-radius: 1rem;
        box-shadow: 0 2px 20px rgba(0,0,0,.07);
        padding: 2rem 2rem 1.75rem;
        animation: fadeSlide .3s ease;
    }
    @keyframes fadeSlide {
        from { opacity: 0; transform: translateY(10px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    .step-panel-title {
        font-size: 1.05rem; font-weight: 700;
        color: var(--wbs-primary-deep);
        display: flex; align-items: center; gap: .6rem;
        padding-bottom: .75rem;
        border-bottom: 2px solid var(--wbs-accent);
        margin-bottom: 1.5rem;
    }
    .step-panel-title i { font-size: 1.15rem; color: var(--wbs-accent); }

    /* ── Field styling ── */
    .form-label    { font-weight: 500; font-size: .875rem; color: #374151; }
    .required-star { color: #ef4444; }
    .form-control:focus, .form-select:focus {
        border-color: var(--wbs-primary);
        box-shadow: 0 0 0 .2rem rgba(30,58,138,.13);
    }
    .form-control.is-invalid, .form-select.is-invalid {
        border-color: #ef4444;
        background-image: none;
    }
    .invalid-feedback { font-size: .78rem; }

    /* ── Navigation footer ── */
    .step-nav {
        display: flex; justify-content: space-between;
        align-items: center;
        margin-top: 1.75rem;
        padding-top: 1.25rem;
        border-top: 1px solid #f3f4f6;
    }
    .btn-step-back {
        background: transparent; border: 2px solid #d1d5db;
        color: #6b7280; font-weight: 600;
        padding: .55rem 1.4rem; border-radius: .6rem;
        transition: all .2s;
    }
    .btn-step-back:hover { border-color: var(--wbs-primary); color: var(--wbs-primary); }
    .btn-step-next {
        background: var(--wbs-primary); border: none;
        color: #fff; font-weight: 600;
        padding: .6rem 1.8rem; border-radius: .6rem;
        transition: background .2s, box-shadow .2s;
    }
    .btn-step-next:hover  { background: var(--wbs-primary-deep); box-shadow: 0 4px 12px rgba(30,58,138,.3); }
    .btn-step-submit {
        background: linear-gradient(135deg, var(--wbs-accent), var(--wbs-primary));
        border: none; color: #fff;
        font-weight: 700;
        padding: .65rem 2rem; border-radius: .6rem;
        transition: box-shadow .2s;
    }
    .btn-step-submit:hover { box-shadow: 0 4px 16px rgba(37,99,235,.4); }

    /* ── Step counter badge ── */
    .step-counter {
        font-size: .72rem; color: #9ca3af; font-weight: 500;
    }

    /* ── Review summary (step 3 right col) ── */
    .review-card {
        background: var(--wbs-bg-soft);
        border: 1px solid #e2e8f0;
        border-radius: .75rem;
        padding: 1.25rem;
        font-size: .85rem;
    }
    .review-card dt { color: #6b7280; font-weight: 500; font-size: .78rem; }
    .review-card dd { color: var(--wbs-navy); font-weight: 600; margin-bottom: .5rem; }

    /* ── Toast ── */
    #wbs-toast {
        position: fixed;
        top: 72px;
        right: 1.25rem;
        z-index: 9999;
        background: #fff;
        border: 1px solid #fecaca;
        border-left: 4px solid #ef4444;
        border-radius: .75rem;
        padding: .9rem 1.1rem;
        box-shadow: 0 8px 32px rgba(0,0,0,.13);
        display: flex; align-items: center; gap: .65rem;
        max-width: 360px; min-width: 260px;
        transform: translateX(calc(100% + 1.5rem));
        opacity: 0;
        transition: transform .35s cubic-bezier(.4,0,.2,1), opacity .3s;
        pointer-events: none;
    }
    #wbs-toast.show {
        transform: translateX(0);
        opacity: 1;
        pointer-events: auto;
    }
    #wbs-toast .toast-icon  { color: #ef4444; font-size: 1.1rem; flex-shrink: 0; }
    #wbs-toast .toast-msg   { font-size: .85rem; font-weight: 500; color: #374151; flex: 1; }
    #wbs-toast .toast-close {
        background: none; border: none;
        color: #9ca3af; font-size: 1.1rem;
        cursor: pointer; padding: 0 .1rem;
        line-height: 1; flex-shrink: 0;
    }
    #wbs-toast .toast-close:hover { color: #374151; }

    /* ── Responsive tweaks ── */
    @media (max-width: 576px) {
        .stepper-label { font-size: .62rem; }
        .stepper-circle { width: 36px; height: 36px; font-size: .8rem; }
        .step-panel { padding: 1.5rem 1.1rem; }
        .wizard-wrap { padding: 1.25rem .65rem 2.4rem; }
        .consultation-intro { padding: .85rem .8rem .8rem; }
        #wbs-toast { right: .75rem; left: .75rem; max-width: none; }
    }
</style>
@endpush

@section('content')

{{-- ── Toast notification ──────────────────────────────────────────── --}}
<div id="wbs-toast" role="alert" aria-live="assertive">
    <i class="bi bi-exclamation-triangle-fill toast-icon"></i>
    <span class="toast-msg" id="wbs-toast-msg">Please fill in all required fields to continue.</span>
    <button class="toast-close" onclick="wbsHideToast()" aria-label="Dismiss">
        <i class="bi bi-x-lg"></i>
    </button>
</div>

<div class="wizard-wrap">

    {{-- ── Page header ── --}}
    <div class="mb-4 consultation-intro">
        <a href="{{ route('home') }}" class="text-decoration-none text-muted small">
            <i class="bi bi-arrow-left me-1"></i>Back to Home
        </a>
        <h1 class="mt-2 fw-bold">Master's Research Consultation Visit  (WBS)</h1>
        <p class="text-muted small mb-1">
            Thank you for choosing Writing and Business Solutions (WBS).
        </p>
        <p class="text-muted small mb-1">
            This is designed to collect your details so we can schedule a physical visit for research
             consultation (Concept Note, Proposal, Dissertation, Data Analysis, etc.).
        </p>
        <p class="text-muted small mb-0">
            Please provide accurate information to help us plan efficiently and serve you better.
        </p>
    </div>

    {{-- ── Stepper ── --}}
    <div class="stepper" id="stepper">
        <div class="stepper-item active" data-step="1">
            <div class="stepper-circle">
                <span class="step-num">1</span>
                <i class="bi bi-check-lg"></i>
            </div>
            <span class="stepper-label">Your Profile</span>
        </div>
        <div class="stepper-line" id="line-1"></div>
        <div class="stepper-item" data-step="2">
            <div class="stepper-circle">
                <span class="step-num">2</span>
                <i class="bi bi-check-lg"></i>
            </div>
            <span class="stepper-label">Research</span>
        </div>
        <div class="stepper-line" id="line-2"></div>
        <div class="stepper-item" data-step="3">
            <div class="stepper-circle">
                <span class="step-num">3</span>
                <i class="bi bi-check-lg"></i>
            </div>
            <span class="stepper-label">Schedule</span>
        </div>
        <div class="stepper-line" id="line-3"></div>
        <div class="stepper-item" data-step="4">
            <div class="stepper-circle">
                <span class="step-num">4</span>
                <i class="bi bi-check-lg"></i>
            </div>
            <span class="stepper-label">Payment</span>
        </div>
    </div>

    {{-- ── Main form ── --}}
    <form action="{{ route('consultation.store') }}" method="POST" novalidate id="wbs-form">
        @csrf

        {{-- ════════════════════════════════════
             STEP 1 — Your Profile
        ════════════════════════════════════ --}}
        <div class="step-panel" id="step-1">
            <div class="step-panel-title">
                <i class="bi bi-person-circle"></i> Your Profile
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Full Name <span class="required-star">*</span></label>
                    <input type="text" name="full_name"
                           class="form-control @error('full_name') is-invalid @enderror"
                           value="{{ old('full_name') }}"
                           placeholder="e.g. john doe"
                           data-required="true">
                    @error('full_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @else
                        <div class="invalid-feedback">Please enter your full name.</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Email Address <span class="required-star">*</span></label>
                    <input type="email" name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email') }}"
                           placeholder="your@email.com"
                           data-required="true">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @else
                        <div class="invalid-feedback">Please enter a valid email address.</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Master's Program <span class="required-star">*</span></label>
                    <input type="text" name="program"
                           class="form-control @error('program') is-invalid @enderror"
                           value="{{ old('program') }}"
                           placeholder="e.g. Master of Business Administration"
                           data-required="true">
                    @error('program')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @else
                        <div class="invalid-feedback">Please enter your Master's program.</div>
                    @enderror
                </div>

                @php
                    $oldPhoneLocal = '';
                    $op = old('phone');
                    if ($op !== null && $op !== '') {
                        $od = preg_replace('/\D/', '', (string) $op);
                        if (str_starts_with($od, '255') && strlen($od) === 12) {
                            $oldPhoneLocal = substr($od, 3);
                        } elseif (str_starts_with($od, '0') && strlen($od) === 10) {
                            $oldPhoneLocal = substr($od, 1);
                        } elseif (strlen($od) === 9) {
                            $oldPhoneLocal = $od;
                        }
                    }
                @endphp
                <div class="col-md-6">
                    <label class="form-label">Phone Number (WhatsApp preferred)</label>
                    <div class="input-group">
                        <span class="input-group-text">+255</span>
                        <input type="tel" name="phone" id="wbs-phone"
                               class="form-control @error('phone') is-invalid @enderror"
                               value="{{ $oldPhoneLocal }}"
                               maxlength="9" inputmode="numeric" autocomplete="tel-national"
                               placeholder="712 345 678"
                               aria-describedby="wbs-phone-hint">
                    </div>
                    <div id="wbs-phone-hint" class="form-text">
                        Optional. Enter your 9-digit mobile number without the leading 0.
                        Example: <strong>712 345 678</strong>
                    </div>
                    @error('phone')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>

                {{-- <div class="col-md-4">
                    <label class="form-label">Matric Number</label>
                    <input type="text" name="matric_number"
                           class="form-control @error('matric_number') is-invalid @enderror"
                           value="{{ old('matric_number') }}"
                           placeholder="e.g. MGS231001">
                    @error('matric_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div> --}}
                <div class="col-md-6">
                    <label class="form-label">Region <span class="required-star">*</span></label>
                    <select name="region" id="wbs-region"
                            class="form-select @error('region') is-invalid @enderror"
                            data-required="true">
                        <option value="">— Select Region —</option>
                        @foreach(array_keys($tzRegions ?? []) as $regionName)
                            <option value="{{ $regionName }}" @selected(old('region') === $regionName)>{{ $regionName }}</option>
                        @endforeach
                    </select>
                    @error('region')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">District <span class="required-star">*</span></label>
                    <select name="district" id="wbs-district"
                            class="form-select @error('district') is-invalid @enderror"
                            data-required="true">
                        <option value="">— Select District —</option>
                        @php
                            $oldRegion = old('region');
                            $oldDistricts = ($oldRegion && isset($tzRegions[$oldRegion])) ? $tzRegions[$oldRegion] : [];
                        @endphp
                        @foreach($oldDistricts as $d)
                            <option value="{{ $d }}" @selected(old('district') === $d)>{{ $d }}</option>
                        @endforeach
                    </select>
                    @error('district')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                <label class="form-label">Exact Location Description (Nearby Landmark) <span class="required-star">*</span></label>
                <textarea name="location_description" rows="2"
                          class="form-control @error('location_description') is-invalid @enderror"
                          placeholder="Provide nearby landmark or exact location"
                          data-required="true">{{ old('location_description') }}</textarea>
                @error('location_description')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

                {{-- <div class="col-md-4">
                    <label class="form-label">Enrollment Year</label>
                    <input type="number" name="enrollment_year"
                           class="form-control @error('enrollment_year') is-invalid @enderror"
                           value="{{ old('enrollment_year') }}"
                           placeholder="{{ date('Y') }}"
                           min="2000" max="{{ date('Y') + 1 }}">
                    @error('enrollment_year')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div> --}}

                {{-- <div class="col-md-4">
                    <label class="form-label">Faculty / School</label>
                    <input type="text" name="faculty"
                           class="form-control @error('faculty') is-invalid @enderror"
                           value="{{ old('faculty') }}"
                           placeholder="e.g. Faculty of Business">
                    @error('faculty')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div> --}}

                {{-- <div class="col-md-6">
                    <label class="form-label">University / Institution</label>
                    <input type="text" name="university"
                           class="form-control @error('university') is-invalid @enderror"
                           value="{{ old('university') }}"
                           placeholder="e.g. Universiti Malaya">
                    @error('university')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div> --}}

                {{-- <div class="col-md-6">
                    <label class="form-label">Supervisor Name</label>
                    <input type="text" name="supervisor_name"
                           class="form-control @error('supervisor_name') is-invalid @enderror"
                           value="{{ old('supervisor_name') }}"
                           placeholder="Your academic supervisor">
                    @error('supervisor_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div> --}}
            </div>

            <div class="step-nav">
                <span class="step-counter">Step 1 of 3</span>
                <button type="button" class="btn-step-next" onclick="wbsNext(1)">
                    Next <i class="bi bi-arrow-right ms-1"></i>
                </button>
            </div>
        </div>

        {{-- ════════════════════════════════════
             STEP 2 — Research Details
        ════════════════════════════════════ --}}
        <div class="step-panel d-none" id="step-2">
            <div class="step-panel-title">
                <i class="bi bi-journal-text"></i> Academic Details
            </div>

             <div class="col-md-12">
                <label class="form-label">University/Institution Name <span class="required-star">*</span></label>
                <select name="university"
                        class="form-select @error('university') is-invalid @enderror"
                        data-required="true">
                    <option value="">— Select University —</option>
                    <option value="IAA" {{ old('university') == 'IAA' ? 'selected' : '' }}>Institute of Accountancy Arusha (IAA)</option>
                    <option value="TIA" {{ old('university') == 'TIA' ? 'selected' : '' }}>Tanzania Institute of Accountancy (TIA)</option>
                    <option value="OUT" {{ old('university') == 'OUT' ? 'selected' : '' }}>Open University of Tanzania (OUT)</option>
                    <option value="CBE" {{ old('university') == 'CBE' ? 'selected' : '' }}>College of Business Education (CBE)</option>
                    <option value="Mzumbe" {{ old('university') == 'Mzumbe' ? 'selected' : '' }}>Mzumbe University</option>
                    <option value="Other" {{ old('university') == 'Other' ? 'selected' : '' }}>Other (Specify)</option>
                </select>
                @error('university')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div id="university-other-wrap" class="col-md-12 mt-2 {{ old('university') == 'Other' ? '' : 'd-none' }}">
                <label class="form-label">Please specify your institution <span class="required-star">*</span></label>
                <input type="text"
                       name="university_other"
                       id="university_other"
                       class="form-control @error('university_other') is-invalid @enderror"
                       value="{{ old('university_other') }}"
                       placeholder="Enter your university or institution name"
                       data-required="true">
                @error('university_other')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="row g-3">
                 <div class="col-md-12">
                <label class="form-label">Current Research Stage <span class="required-star">*</span></label>
                <select name="research_stage"
                        class="form-select @error('research_stage') is-invalid @enderror"
                        data-required="true">
                    <option value="">— Select Stage —</option>
                    <option value="Title Development" {{ old('research_stage')=='Title Development'?'selected':'' }}>Title Development</option>
                    <option value="Concept Note" {{ old('research_stage')=='Concept Note'?'selected':'' }}>Concept Note</option>
                    <option value="Research Proposal" {{ old('research_stage')=='Research Proposal'?'selected':'' }}>Research Proposal</option>
                    <option value="Data Collection" {{ old('research_stage')=='Data Collection'?'selected':'' }}>Data Collection</option>
                    <option value="Data Analysis" {{ old('research_stage')=='Data Analysis'?'selected':'' }}>Data Analysis</option>
                    <option value="Dissertation Writing" {{ old('research_stage')=='Dissertation Writing'?'selected':'' }}>Dissertation Writing</option>
                    <option value="Final Submission" {{ old('research_stage')=='Final Submission'?'selected':'' }}>Final Submission</option>
                </select>
                @error('research_stage')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>


                <div class="col-12">
                    <label class="form-label">Research Title <span class="required-star">*</span></label>
                    <input type="text" name="research_title"
                           class="form-control @error('research_title') is-invalid @enderror"
                           value="{{ old('research_title') }}"
                           placeholder="Enter your full research title"
                           data-required="true">
                    @error('research_title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @else
                        <div class="invalid-feedback">Please enter your research title.</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label class="form-label">
                        Describe the Support You Need<span class="required-star">*</span>
                    </label>
                    <textarea name="consultation_purpose" rows="4"
                              class="form-control @error('consultation_purpose') is-invalid @enderror"
                              placeholder="Describe the specific areas you need guidance on…"
                              data-required="true">{{ old('consultation_purpose') }}</textarea>
                    @error('consultation_purpose')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @else
                        <div class="invalid-feedback">Please describe what you need help with.</div>
                    @enderror
                </div>

                {{-- <div class="col-md-6">
                    <label class="form-label">Current Research Stage / Chapter</label>
                    <input type="text" name="current_chapter"
                           class="form-control @error('current_chapter') is-invalid @enderror"
                           value="{{ old('current_chapter') }}"
                           placeholder="e.g. Chapter 3 – Methodology">
                    @error('current_chapter')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div> --}}

                {{-- <div class="col-md-6">
                    <label class="form-label">Additional Notes</label>
                    <input type="text" name="student_message"
                           class="form-control @error('student_message') is-invalid @enderror"
                           value="{{ old('student_message') }}"
                           placeholder="Anything else you'd like us to know…">
                    @error('student_message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div> --}}
            </div>

            <div class="step-nav">
                <button type="button" class="btn-step-back" onclick="wbsBack(2)">
                    <i class="bi bi-arrow-left me-1"></i> Back
                </button>
                <span class="step-counter">Step 2 of 3</span>
                <button type="button" class="btn-step-next" onclick="wbsNext(2)">
                    Next <i class="bi bi-arrow-right ms-1"></i>
                </button>
            </div>
        </div>

        {{-- ════════════════════════════════════
             STEP 3 — Schedule & Submit
        ════════════════════════════════════ --}}
        <div class="step-panel d-none" id="step-3">
            <div class="step-panel-title">
                <i class="bi bi-calendar3"></i> Schedule & Submit
            </div>

            <div class="row g-4">
                {{-- Left: scheduling inputs --}}
                <div class="col-lg-7">
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label class="form-label">Preferred Date</label>
                            <input type="date" name="preferred_date"
                                   class="form-control @error('preferred_date') is-invalid @enderror"
                                   value="{{ old('preferred_date') }}"
                                   min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                            @error('preferred_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-sm-6">
                            <label class="form-label">Preferred Time</label>
                            <select name="preferred_time"
                                    class="form-select @error('preferred_time') is-invalid @enderror">
                                <option value="">— No preference —</option>
                                <option value="morning"   {{ old('preferred_time') === 'morning'   ? 'selected' : '' }}>Morning (8:00 AM - 12:00 PM)</option>
                                <option value="afternoon" {{ old('preferred_time') === 'afternoon' ? 'selected' : '' }}>Afternoon (12:00 PM - 4:00 PM)</option>
                                <option value="evening"   {{ old('preferred_time') === 'evening'   ? 'selected' : '' }}>Evening (4:00 PM - 7:00 PM)</option>
                            </select>
                            @error('preferred_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label">Urgency Level <span class="required-star">*</span></label>
                            <div class="row g-2 mt-1">
                                @foreach([
                                    ['value' => 'low',    'label' => 'Low',    'sub' => 'No immediate rush',     'icon' => 'bi-clock',            'cls' => '#166534', 'bg' => '#dcfce7'],
                                    ['value' => 'medium', 'label' => 'Medium', 'sub' => 'Within 2 weeks',        'icon' => 'bi-hourglass-split',   'cls' => '#78350f', 'bg' => '#fef3c7'],
                                    ['value' => 'high',   'label' => 'High',   'sub' => 'This week (urgent)',    'icon' => 'bi-exclamation-circle','cls' => '#991b1b', 'bg' => '#fee2e2'],
                                ] as $u)
                                <div class="col-4">
                                    <label class="urgency-opt w-100 d-flex flex-column align-items-center p-2 rounded-2 border text-center"
                                           style="cursor:pointer;transition:all .2s;"
                                           data-bg="{{ $u['bg'] }}" data-color="{{ $u['cls'] }}">
                                        <input type="radio" name="urgency_level" value="{{ $u['value'] }}"
                                               class="d-none urgency-radio"
                                               {{ old('urgency_level', 'medium') === $u['value'] ? 'checked' : '' }}>
                                        <i class="bi {{ $u['icon'] }} fs-5 mb-1"></i>
                                        <span class="fw-semibold small">{{ $u['label'] }}</span>
                                        <span class="text-muted" style="font-size:.68rem;">{{ $u['sub'] }}</span>
                                    </label>
                                </div>
                                @endforeach
                            </div>
                            @error('urgency_level')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label">Are you ready to cover physical consultation charges (transport service)? <span class="required-star">*</span></label>
                            <select name="cover_charges" class="form-select @error('cover_charges') is-invalid @enderror" data-required="true">
                                <option value="">— Select Option —</option>
                                <option value="Yes" {{ old('cover_charges')=='Yes'?'selected':'' }}>Yes</option>
                                <option value="No" {{ old('cover_charges')=='No'?'selected':'' }}>No</option>
                                <option value="Need more information" {{ old('cover_charges')=='Need more information'?'selected':'' }}>Need more information</option>
                            </select>
                            @error('cover_charges')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @else
                                <div class="invalid-feedback">Please select an option.</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label">Preferred Mode of Communication <span class="required-star">*</span></label>
                            <select name="communication_mode" class="form-select @error('communication_mode') is-invalid @enderror" data-required="true">
                                <option value="">— Select Option —</option>
                                <option value="Call" {{ old('communication_mode')=='Call'?'selected':'' }}>Call</option>
                                <option value="WhatsApp" {{ old('communication_mode')=='WhatsApp'?'selected':'' }}>WhatsApp</option>
                                <option value="Email" {{ old('communication_mode')=='Email'?'selected':'' }}>Email</option>
                            </select>
                            @error('communication_mode')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @else
                                <div class="invalid-feedback">Please select your communication mode.</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <div class="alert alert-success py-2 mb-0 small">
                                <i class="bi bi-check-circle-fill me-1"></i>
                                Thank you for your submission. Our team will contact you shortly to confirm your appointment and arrange the visit.
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Right: summary card --}}
                <div class="col-lg-5">
                    <div class="review-card">
                        <div class="fw-semibold mb-2" style="color:#1a3a5c;">
                            <i class="bi bi-list-check me-1"></i> Submission Summary
                        </div>
                        <dl class="mb-0">
                            <dt>Name</dt>
                            <dd id="rev-name">—</dd>
                            <dt>Email</dt>
                            <dd id="rev-email">—</dd>
                            <dt>Program</dt>
                            <dd id="rev-program">—</dd>
                            <dt>Research Title</dt>
                            <dd id="rev-title">—</dd>
                        </dl>
                    </div>
                    <p class="text-muted small mt-3 mb-0">
                        <i class="bi bi-shield-check me-1 text-success"></i>
                        Your data is kept confidential and used only for consultation purposes.
                    </p>
                </div>
            </div>

            <div class="step-nav">
                <button type="button" class="btn-step-back" onclick="wbsBack(3)">
                    <i class="bi bi-arrow-left me-1"></i> Back
                </button>
                <span class="step-counter">Step 3 of 4</span>
                <button type="button" class="btn-step-next" onclick="wbsNext(3)">
                    Continue to Payment <i class="bi bi-arrow-right ms-1"></i>
                </button>
            </div>
        </div>

        {{-- Step 4: Payment --}}
        <div class="step-panel" id="step-4" style="display: none;">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <h3 class="step-title">Payment</h3>
                <span class="step-indicator active">4</span>
            </div>
            
            <div class="card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-body">
                    <h5 class="card-title mb-3">Select Your Consultation Plan</h5>
                    <p class="text-muted mb-4">Choose the perfect plan for your research consultation needs. All payments are secure and processed through Stripe.</p>
                    
                    <div class="row g-3" id="payment-plans">
                        <!-- Plans will be loaded via JavaScript -->
                        <div class="col-12 text-center py-4" id="payment-loading">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p class="text-muted mt-2">Loading consultation plans...</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 bg-light rounded-3 mb-4">
                <div class="card-body">
                    <h6 class="fw-bold mb-2">Final Step</h6>
                    <p class="text-muted small mb-0">After payment completion, you'll receive a confirmation email with your consultation details. Our team will contact you within 24 hours to schedule your appointment.</p>
                </div>
            </div>

            <div class="step-nav">
                <button type="button" class="btn-step-back" onclick="wbsBack(4)">
                    <i class="bi bi-arrow-left me-1"></i> Back
                </button>
                <span class="step-counter">Step 4 of 4 (Final)</span>
                <button type="button" class="btn-step-submit btn-lg" onclick="wbsSubmitWithPayment()">
                    <i class="bi bi-credit-card me-2"></i>Complete Payment & Finish
                </button>
            </div>
        </div>

    </form>
</div>
@endsection

@push('scripts')
<script>
(function () {
    var WBS_TZ_LOCATIONS = @json($tzRegions ?? []);

    /* ── State ─────────────────────────────────────────── */
    var currentStep = 1;
    var wbsLastStep1Error = '';

    /* Required field names keyed by step */
    var required = {
        1: ['full_name', 'email', 'program', 'region', 'district', 'location_description'],
        2: ['university', 'research_stage', 'research_title', 'consultation_purpose'],
        3: ['urgency_level', 'cover_charges', 'communication_mode'],
        4: ['payment_plan_id']
    };

    /* Payment plans data */
    var paymentPlans = [];
    var selectedPaymentPlan = null;

    /* Load payment plans */
    function wbsLoadPaymentPlans() {
        fetch('/api/payment-plans')
            .then(response => {
                console.log('Response status:', response.status);
                console.log('Response headers:', response.headers);
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                const contentType = response.headers.get('content-type');
                console.log('Content type:', contentType);
                
                if (!contentType || !contentType.includes('application/json')) {
                    return response.text().then(text => {
                        console.error('Expected JSON but got:', text.substring(0, 200));
                        throw new Error('Expected JSON response but got HTML');
                    });
                }
                
                return response.json();
            })
            .then(data => {
                console.log('Payment plans data:', data);
                paymentPlans = data || [];
                wbsRenderPaymentPlans();
            })
            .catch(error => {
                console.error('Error loading payment plans:', error);
                wbsShowToast('Error loading payment plans. Please refresh the page.');
                
                // Fallback: use hardcoded payment plans if API fails
                paymentPlans = [
                    {
                        id: 1,
                        name: 'Basic Consultation',
                        description: 'Perfect for quick questions and initial guidance',
                        price: 29.99,
                        currency: 'USD',
                        duration_minutes: 30,
                        features: ['30-minute consultation session', 'Basic research guidance', 'Email follow-up'],
                        is_featured: false
                    },
                    {
                        id: 2,
                        name: 'Standard Consultation',
                        description: 'Comprehensive research consultation for most needs',
                        price: 49.99,
                        currency: 'USD',
                        duration_minutes: 60,
                        features: ['60-minute consultation session', 'Detailed research analysis', 'Methodology guidance'],
                        is_featured: true
                    },
                    {
                        id: 3,
                        name: 'Premium Consultation',
                        description: 'Complete research support from start to finish',
                        price: 99.99,
                        currency: 'USD',
                        duration_minutes: 90,
                        features: ['90-minute consultation session', 'Comprehensive research planning', 'Data analysis guidance'],
                        is_featured: false
                    }
                ];
                wbsRenderPaymentPlans();
            });
    }

    /* Render payment plans */
    function wbsRenderPaymentPlans() {
        const container = document.getElementById('payment-plans');
        if (!container) return;

        // Remove loading indicator
        const loadingIndicator = document.getElementById('payment-loading');
        if (loadingIndicator) {
            loadingIndicator.remove();
        }

        container.innerHTML = '';
        
        paymentPlans.forEach(plan => {
            const planCard = document.createElement('div');
            planCard.className = 'col-md-6';
            planCard.innerHTML = `
                <div class="card h-100 border ${plan.is_featured ? 'border-primary border-2' : 'border'}" 
                     data-plan-id="${plan.id}" onclick="wbsSelectPaymentPlan(${plan.id})">
                    ${plan.is_featured ? '<div class="card-header bg-primary text-white text-center py-1"><small class="fw-bold">MOST POPULAR</small></div>' : ''}
                    <div class="card-body">
                        <h6 class="card-title fw-bold">${plan.name}</h6>
                        <div class="mb-2">
                            <span class="fw-bold text-primary fs-5">$${parseFloat(plan.price).toFixed(2)}</span>
                            <span class="text-muted">/ ${plan.duration_minutes} min</span>
                        </div>
                        <p class="text-muted small">${plan.description}</p>
                        ${plan.features ? `
                            <ul class="list-unstyled small mb-0">
                                ${plan.features.map(feature => `<li class="mb-1"><i class="bi bi-check-circle-fill text-success me-2"></i>${feature}</li>`).join('')}
                            </ul>
                        ` : ''}
                    </div>
                </div>
            `;
            container.appendChild(planCard);
        });
    }

    /* Select payment plan */
    function wbsSelectPaymentPlan(planId) {
        selectedPaymentPlan = paymentPlans.find(p => p.id === planId);
        
        // Update UI
        document.querySelectorAll('[data-plan-id]').forEach(card => {
            card.classList.remove('border-primary', 'bg-light');
        });
        
        const selectedCard = document.querySelector(`[data-plan-id="${planId}"]`);
        if (selectedCard) {
            selectedCard.classList.add('border-primary', 'bg-light');
        }
        
        // Add hidden input for form submission
        let hiddenInput = document.querySelector('input[name="payment_plan_id"]');
        if (!hiddenInput) {
            hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = 'payment_plan_id';
            document.querySelector('form').appendChild(hiddenInput);
        }
        hiddenInput.value = planId;
    }

    /* Submit without payment */
    function wbsSubmitWithoutPayment() {
        // Show loading state
        const submitBtn = document.querySelector('.btn-step-next');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Submitting...';
        submitBtn.disabled = true;

        // Collect form data
        const formData = new FormData(document.querySelector('form'));
        
        // Submit consultation request
        fetch('{{ route("consultation.store") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Redirect to success page
                window.location.href = '/consultation/success';
            } else {
                throw new Error(data.message || 'Submission failed');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            wbsShowToast(error.message || 'Error submitting request. Please try again.');
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        });
    }

    /* Submit with payment */
    function wbsSubmitWithPayment() {
        if (!wbsValidate(4)) {
            wbsShowToast('Please select a payment plan to continue.');
            return;
        }

        if (!selectedPaymentPlan) {
            wbsShowToast('Please select a payment plan to continue.');
            return;
        }

        // Show loading state
        const submitBtn = document.querySelector('.btn-step-submit');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Processing...';
        submitBtn.disabled = true;

        // Collect form data
        const formData = new FormData(document.querySelector('form'));
        
        // Submit consultation request first
        fetch('{{ route("consultation.store") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Redirect to payment with consultation request ID
                const paymentUrl = `/payment/select-plan?consultation_request_id=${data.data.id}&payment_plan_id=${selectedPaymentPlan.id}`;
                window.location.href = paymentUrl;
            } else {
                throw new Error(data.message || 'Submission failed');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            wbsShowToast(error.message || 'Error submitting request. Please try again.');
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        });
    }

    /* Submit without payment */
    function wbsSubmitWithoutPayment() {
        // Show loading state
        const submitBtn = document.querySelector('.btn-step-next');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Submitting...';
        submitBtn.disabled = true;

        // Collect form data
        const formData = new FormData(document.querySelector('form'));
        
        // Submit consultation request
        fetch('{{ route("consultation.store") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => {
            console.log('Response status:', response.status);
            console.log('Response headers:', response.headers);
            
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            
            const contentType = response.headers.get('content-type');
            console.log('Content type:', contentType);
            
            if (!contentType || !contentType.includes('application/json')) {
                return response.text().then(text => {
                    console.error('Expected JSON but got:', text.substring(0, 200));
                    // If we get HTML, it might be a redirect or validation error
                    if (text.includes('success') || text.includes('submitted')) {
                        // Assume success and redirect
                        window.location.href = '/consultation/success';
                        return { success: true };
                    } else {
                        throw new Error('Form submission failed. Please check your input.');
                    }
                });
            }
            
            return response.json();
        })
        .then(data => {
            if (data.success) {
                // Redirect to success page
                window.location.href = '/consultation/success';
            } else {
                throw new Error(data.message || 'Submission failed');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            wbsShowToast(error.message || 'Error submitting request. Please try again.');
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        });
    }

    /* ── Step navigation ────────────────────────────────── */
    window.wbsNext = function (from) {
        console.log('wbsNext called from step:', from);
        
        if (!wbsValidate(from)) {
            console.log('Validation failed for step:', from);
            wbsShowToast(wbsLastStep1Error || 'Please fill in all required fields to continue.');
            return;
        }
        
        console.log('Validation passed for step:', from);
        
        // Check if user wants to skip payment (Step 3 to Step 4 logic)
        if (from === 3) {
            const coverChargesSelect = document.querySelector('[name="cover_charges"]');
            const coverCharges = coverChargesSelect ? coverChargesSelect.value.trim() : '';
            console.log('Cover charges element:', coverChargesSelect);
            console.log('Cover charges value:', coverCharges);
            console.log('Cover charges value type:', typeof coverCharges);
            console.log('Cover charges value length:', coverCharges.length);
            
            if (coverCharges === 'No' || coverCharges.toLowerCase() === 'no') {
                console.log('Skipping payment - submitting without payment');
                // Submit form directly without payment
                wbsSubmitWithoutPayment();
                return;
            } else {
                console.log('Payment required - going to payment step');
            }
        }
        
        console.log('Going to step:', from + 1);
        wbsGoto(from + 1);
    };

    window.wbsBack = function (from) {
        wbsGoto(from - 1);
    };

    function wbsGoto(step) {
        console.log('wbsGoto called with step:', step);
        
        // Hide all step panels
        document.querySelectorAll('.step-panel').forEach(function (p) {
            p.classList.add('d-none');
        });
        
        // Show target step
        const targetStep = document.getElementById('step-' + step);
        console.log('Target step element:', targetStep);
        
        if (targetStep) {
            targetStep.classList.remove('d-none');
            console.log('Step ' + step + ' shown successfully');
            
            // Special handling for step 4 (payment)
            if (step === 4) {
                console.log('Loading payment plans for step 4');
                console.log('Payment plans array before loading:', paymentPlans.length);
                
                // Immediately use fallback plans to ensure content displays
                if (paymentPlans.length === 0) {
                    console.log('Using fallback payment plans immediately');
                    wbsUseFallbackPaymentPlans();
                }
                
                // Try to load from API in background
                setTimeout(function() {
                    wbsLoadPaymentPlans();
                    setTimeout(function() {
                        wbsCheckPaymentPlansLoaded();
                    }, 200);
                }, 100);
            }
        } else {
            console.error('Step ' + step + ' element not found!');
            return;
        }
        
        currentStep = step;
        console.log('Current step set to:', currentStep);
        
        wbsUpdateStepper();
        if (step === 3) wbsUpdateSummary();
        
        window.scrollTo({ top: 0, behavior: 'smooth' });
        console.log('Navigation to step ' + step + ' completed');
    }

    /* Check if payment plans are loaded */
    function wbsCheckPaymentPlansLoaded() {
        const container = document.getElementById('payment-plans');
        console.log('Payment plans container:', container);
        console.log('Payment plans container content:', container ? container.innerHTML : 'not found');
        console.log('Payment plans array length:', paymentPlans.length);
        
        if (container && container.innerHTML.trim() === '') {
            console.log('Payment plans container is empty, forcing reload');
            wbsLoadPaymentPlans();
        }
    }

    /* Use fallback payment plans if API fails */
    function wbsUseFallbackPaymentPlans() {
        console.log('Using fallback payment plans');
        paymentPlans = [
            {
                id: 1,
                name: 'Basic Consultation',
                description: 'Perfect for quick questions and initial guidance',
                price: 29.99,
                currency: 'USD',
                duration_minutes: 30,
                features: ['30-minute consultation session', 'Basic research guidance', 'Email follow-up'],
                is_featured: false
            },
            {
                id: 2,
                name: 'Standard Consultation',
                description: 'Comprehensive research consultation for most needs',
                price: 49.99,
                currency: 'USD',
                duration_minutes: 60,
                features: ['60-minute consultation session', 'Detailed research analysis', 'Methodology guidance'],
                is_featured: true
            },
            {
                id: 3,
                name: 'Premium Consultation',
                description: 'Complete research support from start to finish',
                price: 99.99,
                currency: 'USD',
                duration_minutes: 90,
                features: ['90-minute consultation session', 'Comprehensive research planning', 'Data analysis guidance'],
                is_featured: false
            },
            {
                id: 4,
                name: 'Emergency Consultation',
                description: 'Urgent help when you need it most',
                price: 79.99,
                currency: 'USD',
                duration_minutes: 45,
                features: ['Same-day consultation', 'Priority scheduling', 'Urgent problem solving'],
                is_featured: false
            }
        ];
        wbsRenderPaymentPlans();
        console.log('Fallback payment plans rendered');
    }

    /* ── Stepper visual update ──────────────────────────── */
    function wbsUpdateStepper() {
        console.log('Updating stepper for current step:', currentStep);
        const stepperItems = document.querySelectorAll('.stepper-item');
        console.log('Found stepper items:', stepperItems.length);
        
        stepperItems.forEach(function (item) {
            var s = parseInt(item.dataset.step, 10);
            console.log('Processing stepper item:', s);
            item.classList.remove('active', 'done');
            if (s < currentStep) item.classList.add('done');
            if (s === currentStep) item.classList.add('active');
        });
        
        [1, 2, 3].forEach(function (i) {
            var line = document.getElementById('line-' + i);
            if (line) line.classList.toggle('done', i < currentStep);
        });
    }

    /* ── Step 3 summary card ────────────────────────────── */
    function wbsUpdateSummary() {
        function v(name) {
            var el = document.querySelector('[name="' + name + '"]');
            return el ? (el.value.trim() || '—') : '—';
        }
        document.getElementById('rev-name').textContent    = v('full_name');
        document.getElementById('rev-email').textContent   = v('email');
        document.getElementById('rev-program').textContent = v('program');
        document.getElementById('rev-title').textContent   = v('research_title');
    }

    function wbsIsValidEmail(s) {
        var t = String(s).trim();
        if (!t) return false;
        return /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(t);
    }

    function wbsNormalizeTzPhone(raw) {
        var d = String(raw).replace(/\D/g, '');
        if (d.length === 9) return '255' + d;
        if (d.length === 10 && d.charAt(0) === '0') return '255' + d.slice(1);
        if (d.length === 12 && d.indexOf('255') === 0) return d;
        return d;
    }

    /* ── Client-side validation ─────────────────────────── */
    function wbsValidate(step) {
        wbsLastStep1Error = '';
        var ok = true;
        var fields = required[step] || [];

        /* Clear previous highlights in this step */
        var panel = document.getElementById('step-' + step);
        panel.querySelectorAll('[data-required]').forEach(function (el) {
            el.classList.remove('is-invalid');
        });

        fields.forEach(function (name) {
            var el = document.querySelector('[name="' + name + '"]');
            if (el) {
                // Handle radio buttons
                if (el.type === 'radio') {
                    var checkedRadio = document.querySelector('[name="' + name + '"]:checked');
                    if (!checkedRadio) {
                        // Highlight the radio group container
                        var container = el.closest('.urgency-opt')?.parentElement || el.parentElement;
                        container.classList.add('is-invalid');
                        ok = false;
                    }
                } else {
                    // Handle regular inputs
                    if (!el.value.trim()) {
                        el.classList.add('is-invalid');
                        ok = false;
                    }
                }
            }
        });

        if (ok && step === 1) {
            var emailEl = panel.querySelector('[name="email"]');
            if (emailEl && emailEl.value.trim() && !wbsIsValidEmail(emailEl.value)) {
                emailEl.classList.add('is-invalid');
                ok = false;
                wbsLastStep1Error = 'Please enter a valid email address.';
            }
        }

        if (ok && step === 1) {
            var phoneEl = panel.querySelector('[name="phone"]');
            if (phoneEl && phoneEl.value.trim()) {
                var norm = wbsNormalizeTzPhone(phoneEl.value);
                if (!/^255[0-9]{9}$/.test(norm)) {
                    phoneEl.classList.add('is-invalid');
                    ok = false;
                    wbsLastStep1Error = 'Phone must be 9 digits after 255 (e.g. 712345678).';
                }
            }
        }

        return ok;
    }

    /* ── Urgency radio visual ───────────────────────────── */
    function wbsInitUrgency() {
        document.querySelectorAll('.urgency-opt').forEach(function (lbl) {
            var radio = lbl.querySelector('.urgency-radio');

            function apply() {
                if (radio.checked) {
                    lbl.style.borderColor = lbl.dataset.color;
                    lbl.style.background  = lbl.dataset.bg;
                    lbl.style.color       = lbl.dataset.color;
                } else {
                    lbl.style.borderColor = '';
                    lbl.style.background  = '';
                    lbl.style.color       = '';
                }
            }

            radio.addEventListener('change', function () {
                document.querySelectorAll('.urgency-opt').forEach(function (o) {
                    var r = o.querySelector('.urgency-radio');
                    if (r.checked) {
                        o.style.borderColor = o.dataset.color;
                        o.style.background  = o.dataset.bg;
                        o.style.color       = o.dataset.color;
                    } else {
                        o.style.borderColor = '';
                        o.style.background  = '';
                        o.style.color       = '';
                    }
                });
            });

            apply();
        });
    }

    /* ── Toast ──────────────────────────────────────────── */
    var _toastTimer = null;

    function wbsShowToast(msg) {
        var toast = document.getElementById('wbs-toast');
        document.getElementById('wbs-toast-msg').textContent = msg ||
            'Please fill in all required fields to continue.';
        toast.classList.add('show');
        clearTimeout(_toastTimer);
        _toastTimer = setTimeout(wbsHideToast, 4500);
    }
    window.wbsShowToast = wbsShowToast;

    window.wbsHideToast = function () {
        document.getElementById('wbs-toast').classList.remove('show');
        clearTimeout(_toastTimer);
    };

    /* ── Auto-navigate to step with server errors ───────── */
    function wbsRestoreStep() {
        var stepMap = {
            1: ['full_name', 'email', 'program', 'region', 'district', 'location_description', 'phone', 'matric_number',
                'enrollment_year', 'faculty', 'university', 'supervisor_name'],
            2: ['university', 'university_other', 'research_stage', 'research_title', 'consultation_purpose',
                'current_chapter', 'student_message'],
            3: ['preferred_date', 'preferred_time', 'urgency_level', 'cover_charges', 'communication_mode'],
        };

        for (var s = 1; s <= 3; s++) {
            var hasError = stepMap[s].some(function (name) {
                return !!document.querySelector(
                    '#step-' + s + ' [name="' + name + '"].is-invalid'
                );
            });
            if (hasError) {
                wbsGoto(s);
                return;
            }
        }
    }

    /* ── University "Other" toggle ──────────────────────── */
    function wbsInitUniversityOther() {
        var uniSelect = document.querySelector('[name="university"]');
        var uniWrap   = document.getElementById('university-other-wrap');
        var uniInput  = document.getElementById('university_other');

        function sync() {
            if (uniSelect.value === 'Other') {
                uniWrap.classList.remove('d-none');
                if (required[2].indexOf('university_other') === -1) {
                    required[2].push('university_other');
                }
            } else {
                uniWrap.classList.add('d-none');
                uniInput.value = '';
                uniInput.classList.remove('is-invalid');
                var idx = required[2].indexOf('university_other');
                if (idx !== -1) required[2].splice(idx, 1);
            }
        }

        uniSelect.addEventListener('change', sync);
        sync(); /* apply on page load for old() restoration */
    }

    /* ── Tanzania region → district cascading ───────────── */
    function wbsInitTzLocations() {
        var regionSel = document.getElementById('wbs-region');
        var districtSel = document.getElementById('wbs-district');
        if (!regionSel || !districtSel || typeof WBS_TZ_LOCATIONS !== 'object' || WBS_TZ_LOCATIONS === null) {
            return;
        }

        function fillDistricts(region, preserveSelection) {
            var keep = preserveSelection ? districtSel.value : '';
            districtSel.innerHTML = '';
            var opt0 = document.createElement('option');
            opt0.value = '';
            opt0.textContent = '— Select District —';
            districtSel.appendChild(opt0);

            var list = (region && WBS_TZ_LOCATIONS[region]) ? WBS_TZ_LOCATIONS[region] : [];
            list.forEach(function (name) {
                var o = document.createElement('option');
                o.value = name;
                o.textContent = name;
                districtSel.appendChild(o);
            });

            if (keep && list.indexOf(keep) !== -1) {
                districtSel.value = keep;
            } else {
                districtSel.value = '';
            }
        }

        regionSel.addEventListener('change', function () {
            fillDistricts(regionSel.value, false);
        });

        if (regionSel.value) {
            fillDistricts(regionSel.value, true);
        }
    }

    function wbsInitPhoneDigitsOnly() {
        var phoneEl = document.getElementById('wbs-phone');
        if (!phoneEl) return;
        phoneEl.addEventListener('input', function () {
            phoneEl.value = phoneEl.value.replace(/\D/g, '').slice(0, 9);
        });
    }

    /* ── Init ────────────────────────────────────────────── */
    document.addEventListener('DOMContentLoaded', function () {
        wbsInitUrgency();
        wbsInitUniversityOther();
        wbsInitTzLocations();
        wbsInitPhoneDigitsOnly();
        wbsLoadPaymentPlans(); /* Load payment plans for step 4 */
        wbsInitTransportChargesListener(); /* Update button text based on selection */
        wbsRestoreStep();   /* jump to error step on server-side re-render */
    });

    /* Initialize transport charges listener */
    function wbsInitTransportChargesListener() {
        const coverChargesSelect = document.querySelector('[name="cover_charges"]');
        const continueBtn = document.querySelector('.btn-step-next');
        
        if (coverChargesSelect && continueBtn) {
            coverChargesSelect.addEventListener('change', function() {
                wbsUpdateContinueButtonText();
            });
            
            // Initial update
            wbsUpdateContinueButtonText();
        }
    }

    /* Update continue button text based on transport charges selection */
    function wbsUpdateContinueButtonText() {
        const coverChargesSelect = document.querySelector('[name="cover_charges"]');
        const continueBtn = document.querySelector('.btn-step-next');
        
        console.log('Updating button text, coverCharges value:', coverChargesSelect ? coverChargesSelect.value : 'not found');
        console.log('Continue button found:', continueBtn ? 'yes' : 'no');
        
        if (coverChargesSelect && continueBtn) {
            const value = coverChargesSelect.value.trim();
            console.log('Current value:', value);
            
            if (value === 'No') {
                continueBtn.innerHTML = 'Submit Request <i class="bi bi-check-circle ms-1"></i>';
                continueBtn.classList.remove('btn-primary');
                continueBtn.classList.add('btn-success');
                console.log('Button updated to: Submit Request');
            } else if (value === 'Yes') {
                continueBtn.innerHTML = 'Continue with Payment <i class="bi bi-arrow-right ms-1"></i>';
                continueBtn.classList.remove('btn-success');
                continueBtn.classList.add('btn-primary');
                console.log('Button updated to: Continue with Payment');
            } else if (value === 'Need more information') {
                continueBtn.innerHTML = 'Continue to Payment <i class="bi bi-arrow-right ms-1"></i>';
                continueBtn.classList.remove('btn-success');
                continueBtn.classList.add('btn-primary');
                console.log('Button updated to: Continue to Payment');
            } else {
                continueBtn.innerHTML = 'Continue <i class="bi bi-arrow-right ms-1"></i>';
                continueBtn.classList.remove('btn-success');
                continueBtn.classList.add('btn-primary');
                console.log('Button updated to: Continue');
            }
        } else {
            console.log('Elements not found for button update');
        }
    }
}());
</script>
@endpush
