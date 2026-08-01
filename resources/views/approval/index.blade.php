@extends('layouts.base', ['pages' => 'approval'])

@section('content')
<style>
    .appr-header{display:flex;justify-content:space-between;align-items:flex-start;gap:16px;flex-wrap:wrap;margin-bottom:18px}
    .appr-header h1{margin:0;font-size:22px;font-weight:700;color:#1e293b}
    .appr-header p{margin:4px 0 0;color:#64748b;font-size:13px}
    .appr-header-actions{display:flex;gap:10px;flex-wrap:wrap}
    .appr-btn{display:inline-flex;align-items:center;gap:7px;height:38px;padding:0 16px;border-radius:10px;font-size:13px;font-weight:600;cursor:pointer;border:1px solid transparent;text-decoration:none!important}
    .appr-btn svg{width:15px;height:15px}
    .appr-btn-outline{background:#fff;border-color:#d8e0ea;color:#475569}
    .appr-btn-outline:hover{background:#f8fafc}
    .appr-btn-primary{background:#2563eb;color:#fff!important;border-color:#2563eb}
    .appr-btn-primary:hover{background:#1d4ed8}
    .appr-btn-primary:disabled{opacity:.5;cursor:not-allowed}

    .appr-alert{margin-bottom:16px;padding:12px 16px;border-radius:10px;border:1px solid #86efac;background:#ecfdf5;color:#059669;font-size:13px}

    .appr-panel{border:1px solid #d8e0ea;border-radius:14px;background:#fff;box-shadow:0 1px 2px rgba(15,23,42,.03)}
    .appr-filters{padding:16px;margin-bottom:16px;display:none}
    .appr-filters.open{display:block}
    .appr-filter-row{display:flex;flex-wrap:wrap;gap:9px;align-items:center}
    .appr-search{position:relative;flex:1;min-width:220px}
    .appr-search svg{position:absolute;left:14px;top:50%;width:16px;transform:translateY(-50%);color:#64748b}
    .appr-search input{width:100%;height:40px;border:1px solid #cfd8e4;border-radius:10px;background:#f8fafc;padding:0 14px 0 40px;color:#475569;outline:0;box-sizing:border-box}
    .appr-select{height:40px;border:1px solid #d3dce7;border-radius:10px;background:#f8fafc;padding:0 12px;color:#475569;font-size:12px;outline:0}
    .appr-filter-apply{height:40px;border:0;border-radius:10px;background:#2563eb;color:#fff;padding:0 18px;font-size:12px;font-weight:600;cursor:pointer}

    .appr-tabs{display:flex;gap:4px;border-bottom:1px solid #e2e8f0;padding:0 18px;overflow-x:auto}
    .appr-tab{display:inline-flex;align-items:center;gap:6px;padding:14px 4px;margin-right:26px;color:#64748b;font-size:13px;font-weight:600;text-decoration:none!important;border-bottom:2px solid transparent;white-space:nowrap}
    .appr-tab:hover{color:#2563eb}
    .appr-tab.active{color:#2563eb;border-color:#2563eb}
    .appr-tab-count{background:#eef2f7;color:#64748b;border-radius:999px;padding:1px 8px;font-size:11px;font-weight:700}
    .appr-tab.active .appr-tab-count{background:#dbeafe;color:#2563eb}

    .appr-table-wrap{overflow-x:auto}
    .appr-table{width:100%;border-collapse:collapse;min-width:760px}
    .appr-table th{padding:13px 18px;border-bottom:1px solid #d8e0ea;color:#475569;font-size:9px;text-align:left;text-transform:uppercase;letter-spacing:.03em}
    .appr-table td{padding:14px 18px;border-bottom:1px solid #e2e8f0;color:#334155;font-size:12px;vertical-align:middle}
    .appr-table tr:last-child td{border-bottom:0}
    .appr-employee-cell{display:flex;align-items:center;gap:10px}
    .appr-avatar{display:flex;width:32px;height:32px;flex:none;align-items:center;justify-content:center;border-radius:50%;font-size:10px;font-weight:700}
    .appr-employee-name{font-weight:600;color:#1e293b}
    .appr-employee-email{color:#94a3b8;font-size:10px}
    .appr-permit-pill{display:inline-flex;border-radius:999px;padding:3px 10px;font-size:10px;font-weight:600;border:1px solid;white-space:nowrap}
    .appr-time-main{color:#334155}
    .appr-time-sub{display:block;color:#94a3b8;font-size:10px;margin-top:1px}
    .appr-status-pill{display:inline-flex;align-items:center;gap:6px;padding:4px 10px;border-radius:999px;font-size:10px;font-weight:600;white-space:nowrap}
    .appr-status-pill .dot{width:6px;height:6px;border-radius:50%;display:inline-block}
    .appr-status-pill.pending{background:#fff7ed;color:#c2410c}.appr-status-pill.pending .dot{background:#f97316}
    .appr-status-pill.approved{background:#ecfdf5;color:#059669}.appr-status-pill.approved .dot{background:#10b981}
    .appr-status-pill.rejected{background:#fef2f2;color:#dc2626}.appr-status-pill.rejected .dot{background:#ef4444}
    .appr-view-link{background:none;border:0;color:#2563eb;font-size:12px;font-weight:600;cursor:pointer;padding:0}
    .appr-view-link:hover{text-decoration:underline}
    .appr-empty{padding:40px!important;color:#94a3b8!important;text-align:center!important}

    .appr-footer{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;padding:14px 18px}
    .appr-footer-info{color:#64748b;font-size:12px}
    .appr-pager{display:flex;gap:6px}
    .appr-page-btn{display:inline-flex;width:30px;height:30px;align-items:center;justify-content:center;border-radius:8px;border:1px solid #d8e0ea;color:#475569;font-size:12px;text-decoration:none!important}
    .appr-page-btn:hover{background:#f8fafc}
    .appr-page-btn.active{background:#2563eb;border-color:#2563eb;color:#fff}
    .appr-page-btn.disabled{opacity:.4;pointer-events:none}

    .appr-stats{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px;margin-top:16px}
    .appr-stat-card{padding:18px}
    .appr-stat-head{display:flex;justify-content:space-between;color:#475569;font-size:12px}
    .appr-stat-icon{color:#2563eb}.appr-stat-icon svg{width:20px;height:20px}
    .appr-stat-value{margin-top:13px;color:#1e293b;font-size:24px;font-weight:700}
    .appr-stat-change{margin-left:6px;color:#10b981;font-size:10px;font-weight:600}
    .appr-stat-change.warn{color:#dc2626}
    .appr-stat-sub{color:#94a3b8;font-size:11px;margin-top:2px}

    .appr-modal-backdrop{display:none;position:fixed;inset:0;background:rgba(15,23,42,.45);z-index:60;align-items:center;justify-content:center;padding:20px}
    .appr-modal-backdrop.open{display:flex}
    .appr-modal{width:100%;max-width:420px;background:#fff;border-radius:14px;padding:22px;position:relative;box-shadow:0 20px 40px rgba(15,23,42,.2)}
    .appr-modal-close{position:absolute;top:14px;right:14px;border:0;background:none;font-size:18px;color:#94a3b8;cursor:pointer;line-height:1}
    .appr-modal h3{margin:0 0 14px;font-size:16px;color:#1e293b}
    .appr-modal-row{display:flex;justify-content:space-between;gap:12px;padding:8px 0;border-bottom:1px solid #f1f5f9;font-size:12px}
    .appr-modal-row span:first-child{color:#94a3b8}
    .appr-modal-row span:last-child{color:#334155;font-weight:600;text-align:right}
    .appr-modal-actions{display:flex;gap:10px;margin-top:18px}
    .appr-modal-actions form{flex:1}
    .appr-modal-actions button{width:100%;height:38px;border-radius:10px;border:0;font-size:13px;font-weight:600;cursor:pointer}
    .appr-btn-approve{background:#10b981;color:#fff}
    .appr-btn-reject{background:#ef4444;color:#fff}

    html.dark .appr-panel,html.dark .appr-modal{border-color:#334155;background:#1e293b}
    html.dark .appr-header h1,html.dark .appr-modal h3{color:#f1f5f9}
    html.dark .appr-search input,html.dark .appr-select{border-color:#475569;background:#0f172a;color:#cbd5e1}
    html.dark .appr-tabs,html.dark .appr-table th,html.dark .appr-table td{border-color:#334155}
    html.dark .appr-table th{color:#e2e8f0}
    html.dark .appr-table td{color:#cbd5e1}
    html.dark .appr-employee-name{color:#f1f5f9}
    html.dark .appr-btn-outline{background:#0f172a;border-color:#475569;color:#cbd5e1}
    html.dark .appr-modal-row{border-color:#334155}
    html.dark .appr-modal-row span:last-child{color:#e2e8f0}
    html.dark .appr-page-btn{border-color:#475569;color:#cbd5e1}
    html.dark .appr-stat-value{color:#f1f5f9}

    @media(max-width:900px){.appr-stats{grid-template-columns:repeat(1,1fr)}}
</style>

@php
    $tabTitles = ['pending' => 'Pending Permit Requests', 'approved' => 'Approved Permit Requests', 'rejected' => 'Rejected Permit Requests'];
    $statusMeta = ['Request' => ['class' => 'pending', 'label' => 'Pending'], 'approve' => ['class' => 'approved', 'label' => 'Approved'], 'decline' => ['class' => 'rejected', 'label' => 'Rejected']];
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
@endphp

@if(session('status'))
<div class="appr-alert">{{ session('status') }}</div>
@endif

<div class="appr-header">
    <div>
        <h1>{{ $tabTitles[$tab] }}</h1>
        <p>Review and manage the queue of employee leave and remote work applications.</p>
    </div>
    <div class="appr-header-actions">
        <button type="button" class="appr-btn appr-btn-outline" id="apprFilterToggle">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M4 6h16M7 12h10M10 18h4"/></svg>
            Filter
        </button>
        @if($tab === 'pending')
        <form method="POST" action="{{ route('approval.bulk-approve') }}" onsubmit="return confirm('Approve all {{ $pendingVolume }} pending request(s) matching the current filters?');">
            @csrf
            <input type="hidden" name="division" value="{{ request('division') }}">
            <input type="hidden" name="q" value="{{ request('q') }}">
            <button type="submit" class="appr-btn appr-btn-primary" {{ $pendingVolume ? '' : 'disabled' }}>
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                Bulk Approve
            </button>
        </form>
        @endif
    </div>
</div>

<div class="appr-panel appr-filters {{ request()->hasAny(['q', 'division']) ? 'open' : '' }}" id="apprFilterPanel">
    <form method="GET" action="{{ route('approval') }}" class="appr-filter-row">
        <input type="hidden" name="tab" value="{{ $tab }}">
        <div class="appr-search">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/></svg>
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Search by employee name or permit type...">
        </div>
        <select name="division" class="appr-select">
            <option value="">All Divisions</option>
            @foreach($divisions as $division)
            <option value="{{ $division->id }}" {{ (string) request('division') === (string) $division->id ? 'selected' : '' }}>{{ $division->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="appr-filter-apply">Apply</button>
    </form>
</div>

<div class="appr-panel">
    <div class="appr-tabs">
        <a href="{{ route('approval', ['tab' => 'pending'] + request()->only('q', 'division')) }}" class="appr-tab {{ $tab === 'pending' ? 'active' : '' }}">Pending <span class="appr-tab-count">{{ $counts['pending'] }}</span></a>
        <a href="{{ route('approval', ['tab' => 'approved'] + request()->only('q', 'division')) }}" class="appr-tab {{ $tab === 'approved' ? 'active' : '' }}">Approved <span class="appr-tab-count">{{ $counts['approved'] }}</span></a>
        <a href="{{ route('approval', ['tab' => 'rejected'] + request()->only('q', 'division')) }}" class="appr-tab {{ $tab === 'rejected' ? 'active' : '' }}">Rejected <span class="appr-tab-count">{{ $counts['rejected'] }}</span></a>
    </div>

    <div class="appr-table-wrap">
        <table class="appr-table">
            <thead>
                <tr><th>Employee Name</th><th>Permit Type</th><th>Requested Time</th><th>Division</th><th>Status</th><th>Actions</th></tr>
            </thead>
            <tbody>
            @forelse($requests as $r)
                @php
                    $meta = $statusMeta[$r->status] ?? ['class' => 'pending', 'label' => $r->status];
                    $permitColor = $colorFor($r->permission_type);
                    $avatarColor = $colorFor($r->employee_name);
                    $requested = \Carbon\Carbon::parse($r->created_at);
                    $division = $divisionNames[$r->divisi_id] ?? '-';
                @endphp
                <tr>
                    <td>
                        <div class="appr-employee-cell">
                            <span class="appr-avatar" style="background:{{ $avatarColor['bg'] }};color:{{ $avatarColor['fg'] }}">{{ strtoupper(substr($r->employee_name, 0, 2)) }}</span>
                            <span><span class="appr-employee-name">{{ $r->employee_name }}</span><br><span class="appr-employee-email">{{ $r->employee_email }}</span></span>
                        </div>
                    </td>
                    <td><span class="appr-permit-pill" style="background:{{ $permitColor['bg'] }};color:{{ $permitColor['fg'] }};border-color:{{ $permitColor['bd'] }}">{{ $r->permission_type }}</span></td>
                    <td><span class="appr-time-main">{{ $requested->format('Y-m-d') }}</span><span class="appr-time-sub">{{ $requested->format('h:i A') }}</span></td>
                    <td>{{ $division }}</td>
                    <td><span class="appr-status-pill {{ $meta['class'] }}"><span class="dot"></span>{{ $meta['label'] }}</span></td>
                    <td>
                        <button type="button" class="appr-view-link" onclick="apprOpenDetails(this)"
                            data-name="{{ $r->employee_name }}" data-email="{{ $r->employee_email }}"
                            data-type="{{ $r->permission_type }}" data-division="{{ $division }}"
                            data-requested="{{ $requested->format('M d, Y \a\t h:i A') }}"
                            data-status="{{ $meta['label'] }}"
                            data-pending="{{ $r->status === 'Request' ? '1' : '0' }}"
                            data-approve-url="{{ route('dashboard.approved', $r->id) }}"
                            data-decline-url="{{ route('dashboard.declined', $r->id) }}">View Details</button>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="appr-empty">No requests in this view.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="appr-footer">
        <span class="appr-footer-info">Showing {{ $requests->firstItem() ?? 0 }}-{{ $requests->lastItem() ?? 0 }} of {{ $requests->total() }} requests</span>
        @if($requests->hasPages())
        <div class="appr-pager">
            <a href="{{ $requests->previousPageUrl() ?: '#' }}" class="appr-page-btn {{ $requests->onFirstPage() ? 'disabled' : '' }}">&lsaquo;</a>
            @for($p = 1; $p <= $requests->lastPage(); $p++)
                <a href="{{ $requests->url($p) }}" class="appr-page-btn {{ $p === $requests->currentPage() ? 'active' : '' }}">{{ $p }}</a>
            @endfor
            <a href="{{ $requests->nextPageUrl() ?: '#' }}" class="appr-page-btn {{ $requests->hasMorePages() ? '' : 'disabled' }}">&rsaquo;</a>
        </div>
        @endif
    </div>
</div>

<div class="appr-stats">
    <article class="appr-panel appr-stat-card">
        <div class="appr-stat-head"><span>Avg. Response Time</span><span class="appr-stat-icon"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><circle cx="12" cy="12" r="8"/><path d="M12 7v5l3 2"/></svg></span></div>
        <div class="appr-stat-value">{{ $avgResponseHours }}h
            @if($avgResponseChangePct !== null)
                <span class="appr-stat-change {{ $avgResponseChangePct > 0 ? 'warn' : '' }}">{{ $avgResponseChangePct > 0 ? '↑' : '↓' }}{{ abs($avgResponseChangePct) }}%</span>
            @endif
        </div>
        <div class="appr-stat-sub">Last 30 days vs previous 30 days</div>
    </article>
    <article class="appr-panel appr-stat-card">
        <div class="appr-stat-head"><span>Approval Rate</span><span class="appr-stat-icon"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><circle cx="12" cy="12" r="9"/><path d="M8 12l3 3 5-6"/></svg></span></div>
        <div class="appr-stat-value">{{ $approvalRate }}%
            @if($approvalRateChange !== null)
                <span class="appr-stat-change {{ $approvalRateChange < 0 ? 'warn' : '' }}">{{ $approvalRateChange >= 0 ? '↑' : '↓' }}{{ abs($approvalRateChange) }}%</span>
            @endif
        </div>
        <div class="appr-stat-sub">Of requests decided in the last 30 days</div>
    </article>
    <article class="appr-panel appr-stat-card">
        <div class="appr-stat-head"><span>Total Pending Volume</span><span class="appr-stat-icon"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M6 3h9l3 3v15H6zM9 11h6M9 15h6M9 7h3"/></svg></span></div>
        <div class="appr-stat-value">{{ $pendingVolume }}</div>
        <div class="appr-stat-sub">Across {{ $pendingDeptCount }} dept{{ $pendingDeptCount === 1 ? '' : 's' }}</div>
    </article>
</div>

<div class="appr-modal-backdrop" id="apprDetailsModal">
    <div class="appr-modal">
        <button type="button" class="appr-modal-close" onclick="apprCloseDetails()">&times;</button>
        <h3 id="apprModalName">-</h3>
        <div class="appr-modal-row"><span>Email</span><span id="apprModalEmail">-</span></div>
        <div class="appr-modal-row"><span>Permit Type</span><span id="apprModalType">-</span></div>
        <div class="appr-modal-row"><span>Division</span><span id="apprModalDivision">-</span></div>
        <div class="appr-modal-row"><span>Requested Time</span><span id="apprModalRequested">-</span></div>
        <div class="appr-modal-row"><span>Status</span><span id="apprModalStatus">-</span></div>
        <div class="appr-modal-actions" id="apprModalActions"></div>
    </div>
</div>

<script>
    (function () {
        var toggle = document.getElementById('apprFilterToggle');
        var panel = document.getElementById('apprFilterPanel');
        if (toggle) toggle.addEventListener('click', function () { panel.classList.toggle('open'); });
    }());

    function apprOpenDetails(btn) {
        var d = btn.dataset;
        document.getElementById('apprModalName').textContent = d.name;
        document.getElementById('apprModalEmail').textContent = d.email;
        document.getElementById('apprModalType').textContent = d.type;
        document.getElementById('apprModalDivision').textContent = d.division;
        document.getElementById('apprModalRequested').textContent = d.requested;
        document.getElementById('apprModalStatus').textContent = d.status;

        var actions = document.getElementById('apprModalActions');
        actions.innerHTML = '';
        if (d.pending === '1') {
            actions.innerHTML =
                '<form method="GET" action="' + d.approveUrl + '" onsubmit="return confirm(\'Approve this request?\');">' +
                    '<button type="submit" class="appr-btn-approve">Approve</button>' +
                '</form>' +
                '<form method="GET" action="' + d.declineUrl + '" onsubmit="return confirm(\'Reject this request?\');">' +
                    '<button type="submit" class="appr-btn-reject">Reject</button>' +
                '</form>';
        }
        document.getElementById('apprDetailsModal').classList.add('open');
    }

    function apprCloseDetails() {
        document.getElementById('apprDetailsModal').classList.remove('open');
    }

    document.getElementById('apprDetailsModal').addEventListener('click', function (e) {
        if (e.target === this) apprCloseDetails();
    });
</script>
@endsection
