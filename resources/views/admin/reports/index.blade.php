@extends('layouts.admin')
@section('title', 'Reports')
@section('breadcrumb')
    <li class="breadcrumb-item active">Reports</li>
@endsection

@push('styles')
<style>
    /* Progress bars rendered from server data use data-width to avoid Blade in style="" */
    .wbs-bar { background: #1a3a5c; transition: width .4s ease; }
</style>
@endpush

@section('content')
<div class="page-header d-flex justify-content-between align-items-start flex-wrap gap-3">
    <div>
        <h1><i class="bi bi-bar-chart-line me-2"></i>Reports & Analytics</h1>
        <p class="text-muted small mb-0">Year: {{ $year }}{{ $month ? ' · Month: ' . date('F', mktime(0,0,0,$month,1)) : '' }}</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <form method="GET" class="d-flex gap-2 align-items-center">
            <select name="year" class="form-select form-select-sm" style="width:auto;">
                @for($y = date('Y'); $y >= date('Y') - 4; $y--)
                    <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
            <select name="month" class="form-select form-select-sm" style="width:auto;">
                <option value="">All Months</option>
                @for($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>{{ date('F', mktime(0,0,0,$m,1)) }}</option>
                @endfor
            </select>
            <button class="btn btn-sm btn-primary"><i class="bi bi-filter"></i></button>
        </form>
        <a href="{{ route('admin.reports.export', ['format' => 'csv', 'date_from' => $year.'-01-01', 'date_to' => $year.'-12-31']) }}"
           class="btn btn-sm btn-success fw-semibold">
            <i class="bi bi-download me-1"></i>Export CSV
        </a>
    </div>
</div>

{{-- Summary Cards --}}
<div class="row g-3 mb-4">
    @php $total = $statusBreakdown->sum(); @endphp
    <div class="col-sm-6 col-md-3">
        <div class="card border-0 shadow-sm rounded-3 p-3">
            <div class="text-muted small">Total Requests</div>
            <div class="fw-bold" style="font-size:1.75rem;">{{ $total }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div class="card border-0 shadow-sm rounded-3 p-3">
            <div class="text-muted small">Completed</div>
            <div class="fw-bold text-success" style="font-size:1.75rem;">{{ $statusBreakdown['completed'] ?? 0 }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div class="card border-0 shadow-sm rounded-3 p-3">
            <div class="text-muted small">Completion Rate</div>
            @php $rate = $completionRate->total > 0 ? round(($completionRate->completed / $completionRate->total) * 100) : 0; @endphp
            <div class="fw-bold text-primary" style="font-size:1.75rem;">{{ $rate }}%</div>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div class="card border-0 shadow-sm rounded-3 p-3">
            <div class="text-muted small">No-Show Rate</div>
            @php $noShowRate = $completionRate->total > 0 ? round(($completionRate->no_show / $completionRate->total) * 100) : 0; @endphp
            <div class="fw-bold text-warning" style="font-size:1.75rem;">{{ $noShowRate }}%</div>
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- Monthly Trend --}}
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                <h6 class="fw-bold">Monthly Request Trend ({{ $year }})</h6>
            </div>
            <div class="card-body p-4">
                <canvas id="trendChart" height="100"></canvas>
            </div>
        </div>
    </div>

    {{-- Status Breakdown --}}
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                <h6 class="fw-bold">Status Breakdown</h6>
            </div>
            <div class="card-body p-4">
                <canvas id="statusChart" height="180"></canvas>
                <div class="mt-3">
                    @foreach($statusBreakdown as $status => $count)
                    <div class="d-flex justify-content-between align-items-center py-1 small border-bottom">
                        <span class="badge badge-{{ $status }}">{{ ucfirst(str_replace('_',' ',$status)) }}</span>
                        <span class="fw-semibold">{{ $count }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- Urgency Breakdown --}}
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                <h6 class="fw-bold">Urgency Breakdown</h6>
            </div>
            <div class="card-body p-4">
                <canvas id="urgencyChart" height="180"></canvas>
            </div>
        </div>
    </div>

    {{-- Top Topics --}}
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                <h6 class="fw-bold">Requests by Research Topic</h6>
            </div>
            <div class="card-body px-4 pb-4">
                @php $maxCount = $topicBreakdown->max('count') ?: 1; @endphp
                @foreach($topicBreakdown as $item)
                <div class="mb-3">
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="fw-semibold">{{ $item->researchTopic?->name ?? 'Unknown' }}</span>
                        <span class="text-muted">{{ $item->count }}</span>
                    </div>
                    <div class="progress" style="height:8px;">
                        <div class="progress-bar wbs-bar" role="progressbar"
                             data-width="{{ round(($item->count / $maxCount) * 100, 1) }}">
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

{{-- Export Form --}}
<div class="card border-0 shadow-sm rounded-3 mt-4">
    <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
        <h6 class="fw-bold"><i class="bi bi-download me-2"></i>Custom Export</h6>
    </div>
    <div class="card-body px-4 pb-4">
        <form method="GET" action="{{ route('admin.reports.export') }}" class="row g-3 align-items-end">
            <input type="hidden" name="format" value="csv">
            <div class="col-md-3">
                <label class="form-label fw-semibold small">Status Filter</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Statuses</option>
                    @foreach(['pending','under_review','approved','scheduled','completed','cancelled','no_show'] as $s)
                    <option value="{{ $s }}">{{ ucfirst(str_replace('_',' ',$s)) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold small">Date From</label>
                <input type="date" name="date_from" class="form-control form-control-sm">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold small">Date To</label>
                <input type="date" name="date_to" class="form-control form-control-sm">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-success fw-semibold w-100">
                    <i class="bi bi-download me-1"></i>Export CSV
                </button>
            </div>
        </form>
    </div>
</div>
{{-- Server data embedded as JSON — type="application/json" prevents JS linter from parsing content --}}
<script id="wbs-monthly"  type="application/json">{!! json_encode($monthlyTrend) !!}</script>
<script id="wbs-status"   type="application/json">{!! json_encode($statusBreakdown) !!}</script>
<script id="wbs-urgency"  type="application/json">{!! json_encode($urgencyBreakdown) !!}</script>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>
<script>
    // Read server data from type="application/json" blocks — no Blade directives inside JS
    const monthlyData  = JSON.parse(document.getElementById('wbs-monthly').textContent);
    const statusData   = JSON.parse(document.getElementById('wbs-status').textContent);
    const urgencyData  = JSON.parse(document.getElementById('wbs-urgency').textContent);

    // Initialise progress bars from data-width attributes
    document.querySelectorAll('.wbs-bar[data-width]').forEach(function (bar) {
        bar.style.width = parseFloat(bar.dataset.width) + '%';
    });

    const months   = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
    const trendData = months.map(function (_, i) { return monthlyData[i + 1] || 0; });

    new Chart(document.getElementById('trendChart'), {
        type: 'line',
        data: {
            labels: months,
            datasets: [{
                label: 'Requests',
                data: trendData,
                borderColor: '#1a3a5c',
                backgroundColor: 'rgba(26,58,92,.08)',
                fill: true,
                tension: .4,
                pointBackgroundColor: '#1a3a5c',
                pointRadius: 4,
            }]
        },
        options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
    });

    new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: {
            labels: Object.keys(statusData).map(function (s) {
                return s.replace(/_/g, ' ').replace(/\b\w/g, function (l) { return l.toUpperCase(); });
            }),
            datasets: [{ data: Object.values(statusData),
                backgroundColor: ['#fbbf24','#3b82f6','#10b981','#8b5cf6','#22c55e','#ef4444','#6b7280'] }]
        },
        options: { responsive: true, plugins: { legend: { position: 'bottom', labels: { font: { size: 11 } } } } }
    });

    new Chart(document.getElementById('urgencyChart'), {
        type: 'doughnut',
        data: {
            labels: ['High', 'Medium', 'Low'],
            datasets: [{ data: [urgencyData.high || 0, urgencyData.medium || 0, urgencyData.low || 0],
                backgroundColor: ['#ef4444','#f59e0b','#22c55e'] }]
        },
        options: { responsive: true, plugins: { legend: { position: 'bottom', labels: { font: { size: 11 } } } } }
    });
</script>
@endpush
