@php
    /** @var \App\Models\Announcement|null $announcement */
    $ann = $announcement ?? null;
    $categories = config('wbs_announcements.categories', []);
    $defaultCat = config('wbs_announcements.default_category', 'general');
    $appTz = config('app.timezone');
    $nowTz = now()->timezone($appTz);
    $presetTodayStart = $nowTz->copy()->startOfDay()->format('Y-m-d\TH:i');
    $presetNow = $nowTz->copy()->format('Y-m-d\TH:i');
    $presetTodayEnd = $nowTz->copy()->endOfDay()->format('Y-m-d\TH:i');
    $presetTomorrowEnd = $nowTz->copy()->addDay()->endOfDay()->format('Y-m-d\TH:i');
    $presetTomorrowStart = $nowTz->copy()->addDay()->startOfDay()->format('Y-m-d\TH:i');
@endphp

<div class="mb-3">
    <label class="form-label fw-semibold">Category <span class="text-danger">*</span></label>
    <select name="category" class="form-select @error('category') is-invalid @enderror" required>
        @foreach($categories as $value => $label)
            <option value="{{ $value }}" @selected(old('category', $ann?->category ?? $defaultCat) === $value)>{{ $label }}</option>
        @endforeach
    </select>
    <div class="form-text">Helps visitors scan updates; shown as a label on the home page.</div>
    @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label fw-semibold">Title <span class="text-danger">*</span></label>
    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
           value="{{ old('title', $ann?->title) }}" maxlength="200" required placeholder="Short headline">
    @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
    <label class="form-label fw-semibold">Message <span class="text-danger">*</span></label>
    <textarea name="body" rows="6" class="form-control @error('body') is-invalid @enderror"
              required placeholder="Full text visitors will see on the home page…">{{ old('body', $ann?->body) }}</textarea>
    @error('body')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="ann-visibility-panel card border-0 shadow-sm mb-3 overflow-hidden">
    <div class="ann-visibility-panel-head px-3 py-2 d-flex flex-wrap align-items-center gap-2"
         style="background: linear-gradient(90deg, rgba(217,31,42,.08) 0%, rgba(21,58,92,.06) 100%); border-bottom: 1px solid rgba(15,39,68,.08);">
        <span class="d-inline-flex align-items-center justify-content-center rounded-2 text-white"
              style="width:32px;height:32px;background:linear-gradient(135deg,#d91f2a,#8f1520);">
            <i class="bi bi-clock-history"></i>
        </span>
        <div>
            <div class="fw-bold text-dark" style="font-size:.95rem;">Home page visibility window</div>
            <div class="text-muted" style="font-size:.72rem;">Who sees this on the public site, and for how long</div>
        </div>
        <span class="badge rounded-pill ms-auto align-self-center fw-semibold"
              style="font-size:.65rem;background:#0c1f33;color:#fff;">{{ $appTz }}</span>
    </div>
    <div class="card-body p-3 p-md-4">
        <div class="alert alert-light border py-2 px-3 small mb-3 mb-md-4" role="note">
            <strong class="text-dark">How it works.</strong>
            Set a <em>start</em> and <em>end</em> using the timezone shown on this card (<code class="small">{{ $appTz }}</code>).
            Visitors see the announcement while the current time is <strong>on or after</strong> the start and <strong>on or before</strong> the end.
            When the clock passes the end time, it disappears from the home page automatically (it stays in this admin list).
            Leave either field empty for “no limit” on that side.
        </div>

        <div class="row g-3 align-items-end">
            <div class="col-md-6">
                <label class="form-label fw-semibold mb-1" for="ann-starts-at">
                    <i class="bi bi-play-circle text-success me-1"></i>Show from
                </label>
                <input type="datetime-local" name="starts_at" id="ann-starts-at"
                       class="form-control form-control-lg @error('starts_at') is-invalid @enderror"
                       value="{{ old('starts_at', $ann?->starts_at?->timezone($appTz)->format('Y-m-d\TH:i')) }}">
                <div class="form-text">First moment it appears. Empty = as soon as “Publish on home page” is on.</div>
                @error('starts_at')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold mb-1" for="ann-ends-at">
                    <i class="bi bi-stop-circle text-danger me-1"></i>Show until
                </label>
                <input type="datetime-local" name="ends_at" id="ann-ends-at"
                       class="form-control form-control-lg @error('ends_at') is-invalid @enderror"
                       value="{{ old('ends_at', $ann?->ends_at?->timezone($appTz)->format('Y-m-d\TH:i')) }}">
                <div class="form-text">Last moment it is still visible. Empty = until you turn publishing off.</div>
                @error('ends_at')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="mt-3 pt-3 border-top border-light-subtle">
            <div class="small fw-semibold text-muted text-uppercase mb-2" style="letter-spacing:.06em;">Quick fills</div>
            <div class="d-flex flex-wrap gap-2">
                <button type="button" class="btn btn-sm btn-outline-primary ann-fill-window"
                        data-start="{{ $presetTodayStart }}" data-end="{{ $presetTomorrowEnd }}">
                    <i class="bi bi-calendar-range me-1"></i>Today 00:00 → end of tomorrow
                </button>
                <button type="button" class="btn btn-sm btn-outline-primary ann-fill-window"
                        data-start="{{ $presetNow }}" data-end="{{ $presetTomorrowEnd }}">
                    <i class="bi bi-lightning-charge me-1"></i>Now → end of tomorrow
                </button>
                <button type="button" class="btn btn-sm btn-outline-secondary ann-fill-window"
                        data-start="{{ $presetTodayStart }}" data-end="{{ $presetTodayEnd }}">
                    <i class="bi bi-sun me-1"></i>Rest of today only
                </button>
                <button type="button" class="btn btn-sm btn-outline-secondary ann-fill-window"
                        data-start="{{ $presetTomorrowStart }}" data-end="{{ $presetTomorrowEnd }}">
                    <i class="bi bi-calendar3 me-1"></i>All day tomorrow
                </button>
                <button type="button" class="btn btn-sm btn-outline-danger ann-clear-window">
                    <i class="bi bi-x-lg me-1"></i>Clear both dates
                </button>
            </div>
            <p class="text-muted small mt-2 mb-0">
                Tip: “End of tomorrow” uses 23:59 on the next calendar day in <strong>{{ $appTz }}</strong>.
                Set <code class="small">APP_TIMEZONE</code> in <code class="small">.env</code> if that should match your office.
            </p>
        </div>
    </div>
</div>

<div class="mb-3">
    <label class="form-label fw-semibold">Display order</label>
    <input type="number" name="sort_order" class="form-control @error('sort_order') is-invalid @enderror"
           value="{{ old('sort_order', $ann?->sort_order ?? 0) }}" min="0" max="9999" style="max-width:8rem;">
    <div class="form-text">Lower numbers appear first when multiple announcements are shown.</div>
    @error('sort_order')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="mb-4">
    <div class="form-check form-switch">
        <input type="hidden" name="publish_on_home" value="0">
        <input class="form-check-input" type="checkbox" name="publish_on_home" value="1" id="pubHome"
            {{ old('publish_on_home', $ann?->publish_on_home) ? 'checked' : '' }}>
        <label class="form-check-label fw-semibold" for="pubHome">Publish on public home page</label>
    </div>
    <div class="form-text">Must be on for the announcement to be eligible; the window above then decides the exact times it appears.</div>
</div>

@once
@push('scripts')
<script>
(function () {
    var startEl = document.getElementById('ann-starts-at');
    var endEl = document.getElementById('ann-ends-at');
    if (!startEl || !endEl) return;
    document.querySelectorAll('.ann-fill-window').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var s = btn.getAttribute('data-start');
            var e = btn.getAttribute('data-end');
            if (s) startEl.value = s;
            if (e) endEl.value = e;
        });
    });
    var clearBtn = document.querySelector('.ann-clear-window');
    if (clearBtn) {
        clearBtn.addEventListener('click', function () {
            startEl.value = '';
            endEl.value = '';
        });
    }
})();
</script>
@endpush
@endonce
