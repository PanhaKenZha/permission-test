@extends('layouts.base', ['pages' => 'dashboard'])

@section('content')
<style>
    .dash-grid{display:grid;gap:16px}.dash-panel{border:1px solid #d8e0ea;border-radius:14px;background:#fff;box-shadow:0 1px 2px rgba(15,23,42,.03)}
    .dash-filters{padding:14px}.dash-search{position:relative;margin-bottom:10px}.dash-search svg{position:absolute;left:14px;top:50%;width:17px;transform:translateY(-50%);color:#64748b}.dash-search input{width:100%;height:42px;border:1px solid #cfd8e4;border-radius:12px;background:#e8edf4;padding:0 16px 0 43px;color:#475569;outline:0}.dash-search input:focus{border-color:#0ea5e9;box-shadow:0 0 0 3px rgba(14,165,233,.12)}
    .dash-filter-row{display:flex;flex-wrap:wrap;gap:9px}.dash-select{height:40px;border:1px solid #d3dce7;border-radius:12px;background:#e9eef5;padding:0 32px 0 13px;color:#475569;font-size:12px;outline:0}.dash-export{display:inline-flex;height:40px;align-items:center;gap:7px;border:0;border-radius:11px;background:#0ea5e9;padding:0 18px;color:#fff!important;font-size:12px;font-weight:600;text-decoration:none!important}.dash-export:hover{background:#0284c7}
    .dash-stats{grid-template-columns:repeat(4,minmax(0,1fr))}.stat-card{min-height:116px;padding:18px}.stat-head{display:flex;justify-content:space-between;color:#475569;font-size:12px}.stat-icon{color:#0ea5e9}.stat-icon svg{width:20px;height:20px}.stat-value{margin-top:13px;color:#475569;font-size:24px;font-weight:700}.stat-change{margin-left:6px;color:#10b981;font-size:9px;font-weight:500}.stat-change.warn{color:#f59e0b}
    .dash-charts{grid-template-columns:1fr 1fr}.chart-card{min-height:310px;padding:20px}.chart-title{margin:0;color:#475569;font-size:14px;font-weight:700}.chart-subtitle{margin:2px 0 0;color:#64748b;font-size:10px}.chart-top{display:flex;align-items:start;justify-content:space-between}.chart-rate{color:#10b981;font-size:13px;font-weight:700}.trend-chart{width:100%;height:210px;margin-top:12px}.trend-labels{display:grid;grid-template-columns:repeat(7,1fr);margin-top:-8px;color:#64748b;font-size:9px;font-weight:600;text-align:center}
    .engagement-bars{display:flex;height:210px;align-items:flex-end;justify-content:space-around;gap:12px;padding:25px 8px 0}.engagement-item{display:flex;height:100%;flex:1;flex-direction:column;align-items:center;justify-content:flex-end}.engagement-track{display:flex;width:34px;height:150px;align-items:flex-end;border-radius:8px 8px 3px 3px;background:#eff3f8;overflow:hidden}.engagement-fill{width:100%;min-height:3px;border-radius:8px 8px 0 0;background:linear-gradient(180deg,#0ea5e9,#7dd3fc)}.engagement-value{margin-bottom:5px;color:#10b981;font-size:9px;font-weight:600}.engagement-name{margin-top:9px;color:#64748b;font-size:8px;font-weight:700;text-align:center}
    .dash-table-wrap{overflow:hidden}.dash-table{width:100%;border-collapse:collapse}.dash-table th{padding:13px 12px;border-bottom:1px solid #d8e0ea;color:#475569;font-size:9px;text-align:left;text-transform:uppercase}.dash-table td{padding:12px;border-bottom:1px solid #e2e8f0;color:#526177;font-size:11px}.dash-table tr:last-child td{border-bottom:0}.employee-cell{display:flex;align-items:center;gap:10px}.avatar{display:flex;width:30px;height:30px;align-items:center;justify-content:center;border-radius:50%;background:#e0f4ff;color:#0284c7;font-size:9px;font-weight:700}.employee-name{font-weight:600}.employee-email{color:#94a3b8;font-size:8px}.status-pill{display:inline-flex;border:1px solid;border-radius:999px;padding:3px 9px;font-size:9px}.status-active{border-color:#34d399;background:#ecfdf5;color:#059669}.status-pending{border-color:#38bdf8;background:#f0f9ff;color:#0284c7}.status-declined,.status-overtime{border-color:#fda4af;background:#fff1f2;color:#e11d48}.status-none{border-color:#cbd5e1;background:#f8fafc;color:#64748b}.empty-table{padding:40px!important;color:#94a3b8!important;text-align:center!important}
    html.dark .dash-panel{border-color:#334155;background:#1e293b}html.dark .dash-search input,html.dark .dash-select{border-color:#475569;background:#0f172a;color:#cbd5e1}html.dark .stat-head,html.dark .stat-value,html.dark .chart-title,html.dark .dash-table th{color:#e2e8f0}html.dark .chart-subtitle,html.dark .trend-labels,html.dark .engagement-name,html.dark .dash-table td{color:#94a3b8}html.dark .dash-table th,html.dark .dash-table td{border-color:#334155}html.dark .engagement-track{background:#334155}
    @media(max-width:900px){.dash-stats{grid-template-columns:repeat(2,1fr)}.dash-charts{grid-template-columns:1fr}}
    @media(max-width:560px){.dash-stats{grid-template-columns:1fr}.dash-filter-row>*{flex:1;min-width:140px}.dash-table-wrap{overflow-x:auto}.dash-table{min-width:720px}}
</style>

<form method="GET" action="{{ route('dashboard') }}" class="dash-panel dash-filters">
    <div class="dash-search">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/></svg>
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Search by employee name, email or permit type...">
    </div>
    <div class="dash-filter-row">
        <select name="days" class="dash-select" onchange="this.form.submit()"><option value="7" {{ $days===7?'selected':'' }}>Last 7 Days</option><option value="30" {{ $days===30?'selected':'' }}>Last 30 Days</option><option value="90" {{ $days===90?'selected':'' }}>Last 90 Days</option></select>
        <select name="division" class="dash-select" onchange="this.form.submit()"><option value="">All Divisions</option>@foreach($divisions as $division)<option value="{{ $division->id }}" {{ (string)request('division')===(string)$division->id?'selected':'' }}>{{ $division->name }}</option>@endforeach</select>
        <select name="result" class="dash-select" onchange="this.form.submit()"><option value="">All Results</option>@foreach(['Request','approve','decline','On Time','Over Time'] as $result)<option value="{{ $result }}" {{ request('result')===$result?'selected':'' }}>{{ ucfirst($result) }}</option>@endforeach</select>
        <a href="{{ route('export-excel', request()->query()) }}" class="dash-export"><span>&#8681;</span> Export Report</a>
    </div>
</form>

<div class="dash-grid dash-stats mt-4">
    <article class="dash-panel stat-card"><div class="stat-head"><span>Total Permits</span><span class="stat-icon"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M6 3h9l3 3v15H6zM9 11h6M9 15h6M9 7h3"/></svg></span></div><div class="stat-value">{{ number_format($totalPermits) }}<span class="stat-change">real data</span></div></article>
    <article class="dash-panel stat-card"><div class="stat-head"><span>Active Permissions</span><span class="stat-icon"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><circle cx="9" cy="8" r="3"/><path d="M4 19v-2a5 5 0 0110 0v2M16 12l2 2 3-4"/></svg></span></div><div class="stat-value">{{ number_format($activePermissions) }}<span class="stat-change">currently active</span></div></article>
    <article class="dash-panel stat-card"><div class="stat-head"><span>On-Time Performance</span><span class="stat-icon"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M4 17a8 8 0 1116 0H4zM12 17l4-5"/></svg></span></div><div class="stat-value">{{ number_format($onTimeRate,1) }}%<span class="stat-change">completed permits</span></div></article>
    <article class="dash-panel stat-card"><div class="stat-head"><span>Over Time</span><span class="stat-icon"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><circle cx="12" cy="12" r="8"/><path d="M12 7v5l3 2"/></svg></span></div><div class="stat-value">{{ number_format($overTimeRate,1) }}%<span class="stat-change warn">completed permits</span></div></article>
</div>

@php
    $maxTrend = max(1, $trend->max('value'));
    $linePoints = $trend->values()->map(function($item,$index) use($maxTrend){ return ($index*100).','.(190-round(($item['value']/$maxTrend)*150)); })->implode(' ');
    $areaPoints = '0,190 '.$linePoints.' 600,190';
@endphp
<div class="dash-grid dash-charts mt-4">
    <article class="dash-panel chart-card"><div class="chart-top"><div><h2 class="chart-title">Permit Issuance Trend</h2><p class="chart-subtitle">Daily permits issued during the selected period</p></div><span class="chart-rate">{{ $trend->sum('value') }} issued</span></div><svg class="trend-chart" viewBox="0 0 600 220" preserveAspectRatio="none"><defs><linearGradient id="trendFill" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#0ea5e9" stop-opacity=".8"/><stop offset="1" stop-color="#bae6fd" stop-opacity=".35"/></linearGradient></defs><polygon points="{{ $areaPoints }}" fill="url(#trendFill)"/><polyline points="{{ $linePoints }}" fill="none" stroke="#0ea5e9" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/></svg><div class="trend-labels">@foreach($trend as $item)<span>{{ $item['label'] }}</span>@endforeach</div></article>
    <article class="dash-panel chart-card"><div class="chart-top"><div><h2 class="chart-title">Staff Engagement</h2><p class="chart-subtitle">Permit activity by department</p></div><span class="chart-rate">{{ $engagement->sum('permits') }} permits</span></div><div class="engagement-bars">@forelse($engagement as $item)<div class="engagement-item"><span class="engagement-value">{{ $item['value'] }}%</span><div class="engagement-track"><div class="engagement-fill" style="height:{{ max(3,$item['value']) }}%"></div></div><span class="engagement-name" title="{{ $item['name'] }}">{{ $item['short'] }}</span></div>@empty<p class="empty-table">No division data</p>@endforelse</div></article>
</div>

<div class="dash-panel dash-table-wrap mt-4">
    <table class="dash-table"><thead><tr><th>Employees</th><th>Permit Type</th><th>Status</th><th>Expiry Date</th><th>Result</th></tr></thead><tbody>
    @forelse($recentPermits as $permit)
        @php
            $status = $permit->status_permission ?: $permit->status ?: 'None';
            $statusClass = $status==='approve'?'status-active':($status==='Request'?'status-pending':($status==='decline'?'status-declined':($status==='Over Time'?'status-overtime':'status-none')));
            $expiry = $permit->time_permission ? \Carbon\Carbon::parse($permit->time_permission)->addMinutes($permit->time) : null;
        @endphp
        <tr><td><div class="employee-cell"><span class="avatar">{{ strtoupper(substr($permit->employee_name,0,2)) }}</span><span><span class="employee-name">{{ $permit->employee_name }}</span><br><span class="employee-email">{{ $permit->employee_email }}</span></span></div></td><td>{{ $permit->permission_type }}</td><td><span class="status-pill {{ $statusClass }}">{{ ucfirst($permit->status ?: 'None') }}</span></td><td>{{ $expiry ? $expiry->format('M d, Y H:i') : '-' }}</td><td>{{ $permit->status_permission ?: '-' }}</td></tr>
    @empty<tr><td colspan="5" class="empty-table">No permits match the selected filters.</td></tr>@endforelse
    </tbody></table>
</div>
@endsection
