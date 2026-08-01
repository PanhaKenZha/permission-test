@extends('layouts.base', ['pages' => 'request-permission'])

@section('content')
<style>
    .log-header{display:flex;justify-content:space-between;align-items:flex-start;gap:16px;flex-wrap:wrap;margin-bottom:18px}
    .log-header h1{margin:0;font-size:22px;font-weight:700;color:#1e293b}
    .log-header p{margin:4px 0 0;color:#64748b;font-size:13px;max-width:640px}
    .log-btn{display:inline-flex;align-items:center;gap:7px;height:38px;padding:0 16px;border-radius:10px;font-size:13px;font-weight:600;cursor:pointer;border:1px solid transparent;text-decoration:none!important}
    .log-btn svg{width:15px;height:15px}
    .log-btn-outline{background:#fff;border-color:#d8e0ea;color:#475569}
    .log-btn-outline:hover{background:#f8fafc}
    .log-btn-primary{background:#2563eb;color:#fff!important;border-color:#2563eb}
    .log-btn-primary:hover{background:#1d4ed8}

    .log-alert{margin-bottom:16px;padding:12px 16px;border-radius:10px;font-size:13px}
    .log-alert.success{border:1px solid #86efac;background:#ecfdf5;color:#059669}
    .log-alert.error{border:1px solid #fca5a5;background:#fef2f2;color:#dc2626}

    .log-panel{border:1px solid #d8e0ea;border-radius:14px;background:#fff;box-shadow:0 1px 2px rgba(15,23,42,.03)}
    .log-filters{padding:16px;margin-bottom:14px;display:none}
    .log-filters.open{display:block}
    .log-filter-row{display:flex;flex-wrap:wrap;gap:9px;align-items:center}
    .log-search{position:relative;flex:1;min-width:220px}
    .log-search svg{position:absolute;left:14px;top:50%;width:16px;transform:translateY(-50%);color:#64748b}
    .log-search input{width:100%;height:40px;border:1px solid #cfd8e4;border-radius:10px;background:#f8fafc;padding:0 14px 0 40px;color:#475569;outline:0;box-sizing:border-box}
    .log-select{height:40px;border:1px solid #d3dce7;border-radius:10px;background:#f8fafc;padding:0 12px;color:#475569;font-size:12px;outline:0}
    .log-filter-apply{height:40px;border:0;border-radius:10px;background:#2563eb;color:#fff;padding:0 18px;font-size:12px;font-weight:600;cursor:pointer}

    .log-chips{display:flex;flex-wrap:wrap;align-items:center;gap:8px;margin-bottom:14px}
    .log-chip{display:inline-flex;align-items:center;gap:7px;padding:5px 6px 5px 12px;border-radius:999px;background:#eef2f7;color:#475569;font-size:11px;font-weight:600}
    .log-chip a{display:inline-flex;align-items:center;justify-content:center;width:16px;height:16px;border-radius:50%;background:#dde4ed;color:#475569;text-decoration:none!important;font-size:11px;line-height:1}
    .log-chip a:hover{background:#cbd5e1}
    .log-clear{color:#2563eb;font-size:11px;font-weight:600;text-decoration:none!important}
    .log-clear:hover{text-decoration:underline}

    .log-table-wrap{overflow-x:auto}
    .log-table{width:100%;border-collapse:collapse;min-width:800px}
    .log-table th{padding:13px 18px;border-bottom:1px solid #d8e0ea;color:#475569;font-size:9px;text-align:left;text-transform:uppercase;letter-spacing:.03em}
    .log-table td{padding:14px 18px;border-bottom:1px solid #e2e8f0;color:#334155;font-size:12px;vertical-align:middle}
    .log-table tr:last-child td{border-bottom:0}
    .log-employee-cell{display:flex;align-items:center;gap:10px}
    .log-avatar{display:flex;width:32px;height:32px;flex:none;align-items:center;justify-content:center;border-radius:50%;font-size:10px;font-weight:700}
    .log-employee-name{font-weight:600;color:#1e293b}
    .log-employee-email{color:#94a3b8;font-size:10px}
    .log-time-main{color:#334155}
    .log-time-sub{display:block;color:#94a3b8;font-size:10px;margin-top:1px}
    .log-permit-pill{display:inline-flex;border-radius:999px;padding:3px 10px;font-size:10px;font-weight:600;border:1px solid;white-space:nowrap}
    .log-status-pill{display:inline-flex;align-items:center;gap:6px;padding:4px 10px;border-radius:999px;font-size:10px;font-weight:600;white-space:nowrap}
    .log-status-pill .dot{width:6px;height:6px;border-radius:50%;display:inline-block}
    .log-status-pill.pending{background:#fff7ed;color:#c2410c}.log-status-pill.pending .dot{background:#f97316}
    .log-status-pill.approved{background:#ecfdf5;color:#059669}.log-status-pill.approved .dot{background:#10b981}
    .log-status-pill.rejected{background:#fef2f2;color:#dc2626}.log-status-pill.rejected .dot{background:#ef4444}
    .log-status-pill.overtime{background:#fef2f2;color:#dc2626}.log-status-pill.overtime .dot{background:#ef4444}
    .log-status-pill.ontime{background:#ecfdf5;color:#059669}.log-status-pill.ontime .dot{background:#10b981}
    .log-status-pill.none{background:#f8fafc;color:#64748b}.log-status-pill.none .dot{background:#94a3b8}
    .log-empty{padding:40px!important;color:#94a3b8!important;text-align:center!important}

    .log-footer{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;padding:14px 18px}
    .log-footer-info{color:#64748b;font-size:12px}
    .log-pager{display:flex;gap:6px}
    .log-page-btn{display:inline-flex;width:30px;height:30px;align-items:center;justify-content:center;border-radius:8px;border:1px solid #d8e0ea;color:#475569;font-size:12px;text-decoration:none!important}
    .log-page-btn:hover{background:#f8fafc}
    .log-page-btn.active{background:#2563eb;border-color:#2563eb;color:#fff}
    .log-page-btn.disabled{opacity:.4;pointer-events:none}

    .log-stats{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:16px;margin-top:16px}
    .log-stat-card{padding:18px}
    .log-stat-head{display:flex;justify-content:space-between;color:#475569;font-size:11px;text-transform:uppercase;letter-spacing:.02em}
    .log-stat-icon{color:#2563eb}.log-stat-icon svg{width:18px;height:18px}
    .log-stat-value{margin-top:13px;color:#1e293b;font-size:24px;font-weight:700}
    .log-stat-sub{margin-top:4px;font-size:11px;color:#10b981;font-weight:600}
    .log-stat-sub.warn{color:#dc2626}
    .log-stat-sub.neutral{color:#94a3b8;font-weight:500}

    html.dark .log-panel{border-color:#334155;background:#1e293b}
    html.dark .log-header h1{color:#f1f5f9}
    html.dark .log-search input,html.dark .log-select{border-color:#475569;background:#0f172a;color:#cbd5e1}
    html.dark .log-table th,html.dark .log-table td{border-color:#334155}
    html.dark .log-table th{color:#e2e8f0}
    html.dark .log-table td{color:#cbd5e1}
    html.dark .log-employee-name{color:#f1f5f9}
    html.dark .log-btn-outline{background:#0f172a;border-color:#475569;color:#cbd5e1}
    html.dark .log-chip{background:#334155;color:#cbd5e1}
    html.dark .log-chip a{background:#475569;color:#cbd5e1}
    html.dark .log-page-btn{border-color:#475569;color:#cbd5e1}
    html.dark .log-stat-value{color:#f1f5f9}

    @media(max-width:1100px){.log-stats{grid-template-columns:repeat(2,1fr)}}
    @media(max-width:560px){.log-stats{grid-template-columns:1fr}}
</style>

@php
    $dayLabels = [7 => 'Last 7 Days', 30 => 'Last 30 Days', 90 => 'Last 90 Days', 365 => 'Last Year', 0 => 'All Time'];
    $statusMeta = ['Request' => ['class' => 'pending', 'label' => 'Pending'], 'approve' => ['class' => 'approved', 'label' => 'Approved'], 'decline' => ['class' => 'rejected', 'label' => 'Rejected']];
    $resultMeta = ['On Time' => 'ontime', 'Over Time' => 'overtime'];
    $palette = [
        ['bg' => '#fee2e2', 'fg' => '#dc2626', 'bd' => '#fca5a5'],
        ['bg' => '#dbeafe', 'fg' => '#2563eb', 'bd' => '#93c5fd'],
        ['bg' => '#dcfce7', 'fg' => '#16a34a', 'bd' => '#86efac'],
        ['bg' => '#ede9fe', 'fg' => '#7c3aed', 'bd' => '#c4b5fd'],
        ['bg' => '#ffedd5', 'fg' => '#ea580c', 'bd' => '#fdba74'],
        ['bg' => '#cffafe', 'fg' => '#0891b2', 'bd' => '#67e8f9'],
    ];
    $colorFor = function ($seed) use ($palette) {
        return $palette[crc32($seed) % count($palette)];
    };
    $selectedDivisionName = request()->filled('division') ? ($divisionNames[(int) request('division')] ?? null) : null;
    $selectedType = request()->filled('type') ? $permissionTypes->firstWhere('id', (int) request('type')) : null;
@endphp

@if(session('success'))
<div class="log-alert success">{{ session('success') }}</div>
@endif
@if(session('error'))
<div class="log-alert error">{{ session('error') }}</div>
@endif

<div class="log-header">
    <div>
        <h1>Activity Log History</h1>
        <p>Audit and monitor the employee permit requests you've processed across divisions in real-time. Use filters to narrow down specific events.</p>
    </div>
    <div>
        <a href="{{ route('log-history.export-csv', request()->query()) }}" class="log-btn log-btn-primary">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M12 3v12m0 0l-4-4m4 4l4-4M4 21h16"/></svg>
            Export CSV
        </a>
    </div>
</div>

<button type="button" class="log-btn log-btn-outline" id="logFilterToggle" style="margin-bottom:14px">
    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M4 6h16M7 12h10M10 18h4"/></svg>
    Filter Logs
</button>

<div class="log-panel log-filters {{ request()->hasAny(['q', 'division', 'type', 'days']) ? 'open' : '' }}" id="logFilterPanel">
    <form method="GET" action="{{ route('request-permission') }}" class="log-filter-row">
        <div class="log-search">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/></svg>
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Search by employee or permit type...">
        </div>
        <select name="days" class="log-select">
            @foreach($dayLabels as $value => $label)
            <option value="{{ $value }}" {{ $days === $value ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        <select name="division" class="log-select">
            <option value="">All Divisions</option>
            @foreach($divisions as $division)
            <option value="{{ $division->id }}" {{ (string) request('division') === (string) $division->id ? 'selected' : '' }}>{{ $division->name }}</option>
            @endforeach
        </select>
        <select name="type" class="log-select">
            <option value="">All Permit Types</option>
            @foreach($permissionTypes as $permissionType)
            <option value="{{ $permissionType->id }}" {{ (string) request('type') === (string) $permissionType->id ? 'selected' : '' }}>{{ $permissionType->permission_type }}</option>
            @endforeach
        </select>
        <button type="submit" class="log-filter-apply">Apply</button>
    </form>
</div>

<div class="log-chips">
    <span class="log-chip">Date: {{ $dayLabels[$days] ?? 'Custom' }}
        @if($days !== 30)<a href="{{ route('request-permission', request()->except(['days', 'page'])) }}">&times;</a>@endif
    </span>
    @if($selectedDivisionName)
    <span class="log-chip">Division: {{ $selectedDivisionName }}<a href="{{ route('request-permission', request()->except(['division', 'page'])) }}">&times;</a></span>
    @endif
    @if($selectedType)
    <span class="log-chip">Type: {{ $selectedType->permission_type }}<a href="{{ route('request-permission', request()->except(['type', 'page'])) }}">&times;</a></span>
    @endif
    @if(request()->filled('q'))
    <span class="log-chip">Search: "{{ request('q') }}"<a href="{{ route('request-permission', request()->except(['q', 'page'])) }}">&times;</a></span>
    @endif
    @if(request()->hasAny(['q', 'division', 'type']) || $days !== 30)
    <a href="{{ route('request-permission') }}" class="log-clear">Clear filters</a>
    @endif
</div>

<div class="log-panel">
    <div class="log-table-wrap">
        <table class="log-table">
            <thead>
                <tr><th>Date/Time</th><th>Employee</th><th>Division</th><th>Permit Type</th><th>Status</th><th>Result</th></tr>
            </thead>
            <tbody>
            @forelse($logs as $log)
                @php
                    $meta = $statusMeta[$log->status] ?? ['class' => 'pending', 'label' => $log->status];
                    $resultClass = $resultMeta[$log->status_permission] ?? 'none';
                    $resultLabel = $log->status_permission ?: 'None';
                    $permitColor = $colorFor($log->permission_type);
                    $avatarColor = $colorFor($log->employee_name);
                    $created = \Carbon\Carbon::parse($log->created_at);
                    $division = $divisionNames[$log->divisi_id] ?? '-';
                @endphp
                <tr>
                    <td><span class="log-time-main">{{ $created->format('Y-m-d') }}</span><span class="log-time-sub">{{ $created->format('h:i A') }}</span></td>
                    <td>
                        <div class="log-employee-cell">
                            <span class="log-avatar" style="background:{{ $avatarColor['bg'] }};color:{{ $avatarColor['fg'] }}">{{ strtoupper(substr($log->employee_name, 0, 2)) }}</span>
                            <span><span class="log-employee-name">{{ $log->employee_name }}</span><br><span class="log-employee-email">{{ $log->employee_email }}</span></span>
                        </div>
                    </td>
                    <td>{{ $division }}</td>
                    <td><span class="log-permit-pill" style="background:{{ $permitColor['bg'] }};color:{{ $permitColor['fg'] }};border-color:{{ $permitColor['bd'] }}">{{ $log->permission_type }}</span></td>
                    <td><span class="log-status-pill {{ $meta['class'] }}"><span class="dot"></span>{{ $meta['label'] }}</span></td>
                    <td><span class="log-status-pill {{ $resultClass }}"><span class="dot"></span>{{ $resultLabel }}</span></td>
                </tr>
            @empty
                <tr><td colspan="6" class="log-empty">No log entries match the selected filters.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="log-footer">
        <span class="log-footer-info">Showing {{ $logs->firstItem() ?? 0 }}-{{ $logs->lastItem() ?? 0 }} of {{ $logs->total() }} results</span>
        @if($logs->hasPages())
        <div class="log-pager">
            <a href="{{ $logs->previousPageUrl() ?: '#' }}" class="log-page-btn {{ $logs->onFirstPage() ? 'disabled' : '' }}">&lsaquo;</a>
            @for($p = 1; $p <= $logs->lastPage(); $p++)
                <a href="{{ $logs->url($p) }}" class="log-page-btn {{ $p === $logs->currentPage() ? 'active' : '' }}">{{ $p }}</a>
            @endfor
            <a href="{{ $logs->nextPageUrl() ?: '#' }}" class="log-page-btn {{ $logs->hasMorePages() ? '' : 'disabled' }}">&rsaquo;</a>
        </div>
        @endif
    </div>
</div>

<div class="log-stats">
    <article class="log-panel log-stat-card">
        <div class="log-stat-head"><span>Total Logs (24h)</span><span class="log-stat-icon"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M6 3h9l3 3v15H6zM9 11h6M9 15h6M9 7h3"/></svg></span></div>
        <div class="log-stat-value">{{ number_format($totalLogs24h) }}</div>
        @if($totalLogsChangePct !== null)
            <div class="log-stat-sub {{ $totalLogsChangePct < 0 ? 'warn' : '' }}">{{ $totalLogsChangePct >= 0 ? '+' : '' }}{{ $totalLogsChangePct }}% from yesterday</div>
        @else
            <div class="log-stat-sub neutral">No data for yesterday</div>
        @endif
    </article>
    <article class="log-panel log-stat-card">
        <div class="log-stat-head"><span>Approvals</span><span class="log-stat-icon"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><circle cx="12" cy="12" r="9"/><path d="M8 12l3 3 5-6"/></svg></span></div>
        <div class="log-stat-value">{{ number_format($approvals) }}</div>
        <div class="log-stat-sub neutral">{{ $approvalPct }}% of total requests</div>
    </article>
    <article class="log-panel log-stat-card">
        <div class="log-stat-head"><span>Denied Permits</span><span class="log-stat-icon"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><circle cx="12" cy="12" r="9"/><path d="M15 9l-6 6M9 9l6 6"/></svg></span></div>
        <div class="log-stat-value">{{ number_format($denied) }}</div>
        <div class="log-stat-sub warn">Requires review</div>
    </article>
    <article class="log-panel log-stat-card">
        <div class="log-stat-head"><span>Active Users</span><span class="log-stat-icon"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><circle cx="9" cy="8" r="3"/><path d="M4 19v-2a5 5 0 0110 0v2M16 12l2 2 3-4"/></svg></span></div>
        <div class="log-stat-value">{{ number_format($activeUsers) }}</div>
        <div class="log-stat-sub neutral">Across {{ $activeDivisions }} division{{ $activeDivisions === 1 ? '' : 's' }}</div>
    </article>
</div>

<script>
    (function () {
        var toggle = document.getElementById('logFilterToggle');
        var panel = document.getElementById('logFilterPanel');
        if (toggle) toggle.addEventListener('click', function () { panel.classList.toggle('open'); });
    }());
</script>
@endsection
