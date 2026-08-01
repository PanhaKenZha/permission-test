@extends('layouts.base', ['pages' => 'divisi'])

@section('modal')
@include('divisi.create')
@include('divisi.edit')
@endsection

@section('content')
<style>
    .dvp-header{display:flex;justify-content:space-between;align-items:flex-start;gap:16px;flex-wrap:wrap;margin-bottom:18px}
    .dvp-header h1{margin:0;font-size:22px;font-weight:700;color:#1e293b}
    .dvp-header p{margin:4px 0 0;color:#64748b;font-size:13px}
    .dvp-btn{display:inline-flex;align-items:center;gap:7px;height:38px;padding:0 16px;border-radius:10px;font-size:13px;font-weight:600;cursor:pointer;border:1px solid transparent;text-decoration:none!important}
    .dvp-btn svg{width:15px;height:15px}
    .dvp-btn-primary{background:#2563eb;color:#fff!important;border-color:#2563eb}
    .dvp-btn-primary:hover{background:#1d4ed8}

    .dvp-alert{margin-bottom:16px;padding:12px 16px;border-radius:10px;font-size:13px}
    .dvp-alert.success{border:1px solid #86efac;background:#ecfdf5;color:#059669}
    .dvp-alert.error{border:1px solid #fca5a5;background:#fef2f2;color:#dc2626}

    .dvp-panel{border:1px solid #d8e0ea;border-radius:14px;background:#fff;box-shadow:0 1px 2px rgba(15,23,42,.03)}

    .dvp-tabs{display:flex;gap:4px;border-bottom:1px solid #e2e8f0;padding:0 18px}
    .dvp-tab{display:inline-flex;align-items:center;padding:14px 4px;margin-right:26px;color:#64748b;font-size:13px;font-weight:600;text-decoration:none!important;border-bottom:2px solid transparent}
    .dvp-tab:hover{color:#2563eb}
    .dvp-tab.active{color:#2563eb;border-color:#2563eb}

    .dvp-table-wrap{overflow-x:auto}
    .dvp-table{width:100%;border-collapse:collapse;min-width:760px}
    .dvp-table th{padding:13px 18px;border-bottom:1px solid #d8e0ea;color:#475569;font-size:9px;text-align:left;text-transform:uppercase;letter-spacing:.03em}
    .dvp-table td{padding:14px 18px;border-bottom:1px solid #e2e8f0;color:#334155;font-size:12px;vertical-align:middle}
    .dvp-table tr:last-child td{border-bottom:0}
    .dvp-name-cell{display:flex;align-items:center;gap:10px}
    .dvp-name-icon{display:flex;width:32px;height:32px;flex:none;align-items:center;justify-content:center;border-radius:10px;font-size:13px;font-weight:700}
    .dvp-name-title{font-weight:600;color:#1e293b}
    .dvp-head-cell{display:flex;align-items:center;gap:9px}
    .dvp-head-avatar{display:flex;width:26px;height:26px;flex:none;align-items:center;justify-content:center;border-radius:50%;background:#e0f4ff;color:#0284c7;font-size:9px;font-weight:700}
    .dvp-head-none{color:#94a3b8;font-style:italic}
    .dvp-status-pill{display:inline-flex;align-items:center;gap:6px;padding:4px 10px;border-radius:999px;font-size:10px;font-weight:600}
    .dvp-status-pill .dot{width:6px;height:6px;border-radius:50%;display:inline-block}
    .dvp-status-pill.active{background:#ecfdf5;color:#059669}.dvp-status-pill.active .dot{background:#10b981}
    .dvp-status-pill.inactive{background:#f8fafc;color:#64748b}.dvp-status-pill.inactive .dot{background:#94a3b8}
    .dvp-actions{display:flex;gap:6px}
    .dvp-icon-btn{display:inline-flex;width:30px;height:30px;align-items:center;justify-content:center;border-radius:8px;border:1px solid #d8e0ea;background:#fff;color:#475569;cursor:pointer;text-decoration:none!important}
    .dvp-icon-btn:hover{background:#f8fafc;color:#2563eb}
    .dvp-icon-btn.danger:hover{background:#fef2f2;color:#dc2626;border-color:#fca5a5}
    .dvp-icon-btn svg{width:14px;height:14px}
    .dvp-empty{padding:40px!important;color:#94a3b8!important;text-align:center!important}

    .dvp-footer{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;padding:14px 18px}
    .dvp-footer-info{color:#64748b;font-size:12px}
    .dvp-pager{display:flex;gap:6px}
    .dvp-page-btn{display:inline-flex;width:30px;height:30px;align-items:center;justify-content:center;border-radius:8px;border:1px solid #d8e0ea;color:#475569;font-size:12px;text-decoration:none!important}
    .dvp-page-btn:hover{background:#f8fafc}
    .dvp-page-btn.active{background:#2563eb;border-color:#2563eb;color:#fff}
    .dvp-page-btn.disabled{opacity:.4;pointer-events:none}

    .dvp-stats{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px;margin-top:16px}
    .dvp-stat-card{padding:18px}
    .dvp-stat-head{color:#475569;font-size:11px;text-transform:uppercase;letter-spacing:.02em}
    .dvp-stat-value{margin-top:13px;color:#1e293b;font-size:24px;font-weight:700}
    .dvp-stat-sub{margin-top:4px;font-size:11px;color:#10b981;font-weight:600}
    .dvp-progress{margin-top:10px;height:6px;border-radius:999px;background:#eef2f7;overflow:hidden}
    .dvp-progress-fill{height:100%;border-radius:999px;background:linear-gradient(90deg,#0ea5e9,#2563eb)}

    html.dark .dvp-panel{border-color:#334155;background:#1e293b}
    html.dark .dvp-header h1{color:#f1f5f9}
    html.dark .dvp-tabs,html.dark .dvp-table th,html.dark .dvp-table td{border-color:#334155}
    html.dark .dvp-table th{color:#e2e8f0}
    html.dark .dvp-table td{color:#cbd5e1}
    html.dark .dvp-name-title{color:#f1f5f9}
    html.dark .dvp-icon-btn{background:#0f172a;border-color:#475569;color:#cbd5e1}
    html.dark .dvp-page-btn{border-color:#475569;color:#cbd5e1}
    html.dark .dvp-stat-value{color:#f1f5f9}
    html.dark .dvp-progress{background:#334155}

    @media(max-width:900px){.dvp-stats{grid-template-columns:1fr}}
</style>

@php
    $palette = [
        ['bg' => '#dbeafe', 'fg' => '#2563eb'],
        ['bg' => '#ccfbf1', 'fg' => '#0d9488'],
        ['bg' => '#ede9fe', 'fg' => '#7c3aed'],
        ['bg' => '#ffedd5', 'fg' => '#ea580c'],
        ['bg' => '#fee2e2', 'fg' => '#dc2626'],
        ['bg' => '#dcfce7', 'fg' => '#16a34a'],
    ];
    $colorFor = function ($seed) use ($palette) {
        return $palette[crc32($seed) % count($palette)];
    };
@endphp

@if(session('success'))
<div class="dvp-alert success">{{ session('success') }}</div>
@endif
@if(session('error'))
<div class="dvp-alert error">{{ session('error') }}</div>
@endif

<div class="dvp-header">
    <div>
        <h1>Divisions</h1>
        <p>Manage and monitor company organizational units and departments.</p>
    </div>
    <div>
        <a href="javascript:;" data-toggle="modal" data-target="#divisicreate" class="dvp-btn dvp-btn-primary">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v14M5 12h14"/></svg>
            Add Division
        </a>
    </div>
</div>

<div class="dvp-panel">
    <div class="dvp-tabs">
        <a href="{{ route('divisi', ['status' => 'all']) }}" class="dvp-tab {{ $statusFilter === 'all' ? 'active' : '' }}">All Divisions</a>
        <a href="{{ route('divisi', ['status' => 'active']) }}" class="dvp-tab {{ $statusFilter === 'active' ? 'active' : '' }}">Active</a>
        <a href="{{ route('divisi', ['status' => 'inactive']) }}" class="dvp-tab {{ $statusFilter === 'inactive' ? 'active' : '' }}">Inactive</a>
    </div>

    <div class="dvp-table-wrap">
        <table class="dvp-table">
            <thead>
                <tr><th>Division Name</th><th>Head of Division</th><th>Total Employees</th><th>Status</th><th>Actions</th></tr>
            </thead>
            <tbody>
            @forelse($divisions as $division)
                @php $color = $colorFor($division->name); @endphp
                <tr>
                    <td>
                        <div class="dvp-name-cell">
                            <span class="dvp-name-icon" style="background:{{ $color['bg'] }};color:{{ $color['fg'] }}">{{ strtoupper(substr($division->name, 0, 1)) }}</span>
                            <span class="dvp-name-title">{{ $division->name }}</span>
                        </div>
                    </td>
                    <td>
                        @if($division->head)
                        <div class="dvp-head-cell">
                            <span class="dvp-head-avatar">{{ strtoupper(substr($division->head->name, 0, 2)) }}</span>
                            <span>{{ $division->head->name }}</span>
                        </div>
                        @else
                        <span class="dvp-head-none">Unassigned</span>
                        @endif
                    </td>
                    <td>{{ number_format($employeeCounts[$division->id] ?? 0) }} Employees</td>
                    <td>
                        <span class="dvp-status-pill {{ $division->is_active ? 'active' : 'inactive' }}"><span class="dot"></span>{{ $division->is_active ? 'Active' : 'Inactive' }}</span>
                    </td>
                    <td>
                        <div class="dvp-actions">
                            <button type="button" class="dvp-icon-btn" title="Edit" data-id="{{ $division->id }}" onclick="editModal(this)">
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M11 4H6a2 2 0 00-2 2v12a2 2 0 002 2h12a2 2 0 002-2v-5M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                            </button>
                            <a href="{{ route('divisi.destroy', $division->id) }}" class="dvp-icon-btn danger" title="Delete" onclick="return confirm('Delete the {{ addslashes($division->name) }} division? This cannot be undone.');">
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M4 7h16M9 7V5a2 2 0 012-2h2a2 2 0 012 2v2m2 0v13a2 2 0 01-2 2H9a2 2 0 01-2-2V7h10z"/></svg>
                            </a>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="dvp-empty">No divisions match the selected filter.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="dvp-footer">
        <span class="dvp-footer-info">Showing {{ $divisions->firstItem() ?? 0 }} to {{ $divisions->lastItem() ?? 0 }} of {{ $divisions->total() }} divisions</span>
        @if($divisions->hasPages())
        <div class="dvp-pager">
            <a href="{{ $divisions->previousPageUrl() ?: '#' }}" class="dvp-page-btn {{ $divisions->onFirstPage() ? 'disabled' : '' }}">&lsaquo;</a>
            @for($p = 1; $p <= $divisions->lastPage(); $p++)
                <a href="{{ $divisions->url($p) }}" class="dvp-page-btn {{ $p === $divisions->currentPage() ? 'active' : '' }}">{{ $p }}</a>
            @endfor
            <a href="{{ $divisions->nextPageUrl() ?: '#' }}" class="dvp-page-btn {{ $divisions->hasMorePages() ? '' : 'disabled' }}">&rsaquo;</a>
        </div>
        @endif
    </div>
</div>

<div class="dvp-stats">
    <article class="dvp-panel dvp-stat-card">
        <div class="dvp-stat-head">Total Divisions</div>
        <div class="dvp-stat-value">{{ $totalDivisions }}</div>
    </article>
    <article class="dvp-panel dvp-stat-card">
        <div class="dvp-stat-head">Active Units</div>
        <div class="dvp-stat-value">{{ $activeUnits }}</div>
        <div class="dvp-progress"><div class="dvp-progress-fill" style="width:{{ $totalDivisions ? round($activeUnits / $totalDivisions * 100) : 0 }}%"></div></div>
    </article>
    <article class="dvp-panel dvp-stat-card">
        <div class="dvp-stat-head">Largest Division</div>
        <div class="dvp-stat-value" style="font-size:18px">{{ $largestDivision->name ?? '-' }}</div>
        <div class="dvp-stat-sub">{{ $largestDivisionPct }}% of total workforce</div>
    </article>
</div>

@endsection

@push('script-js')
<script>
function editModal(el){
    var id = $(el).data('id');
    $.get("{{ url('/divisi/edit') }}/" + id, function (data) {
        $('#divisi-edit-id').val(data.id);
        $('#edit-name').val(data.name);
        $('#edit-head_user_id').val(data.head_user_id || '');
        $('#edit-is_active').val(data.is_active ? '1' : '0');
        $('#edit-description').val(data.description || '');
        $('#edit-total-employees').text(data.total_employees);
        $('#edit-active-permits').text(data.active_permits);
        $('#divisiedit .dvp-modal-subtitle').text('Update the details and configuration for the ' + data.name + ' unit.');
    });
    $('#divisiedit').modal('show');
}
</script>
@endpush
