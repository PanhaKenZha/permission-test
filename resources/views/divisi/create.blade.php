<style>
    .dvp-modal-dialog{max-width:520px;margin:1.75rem auto}
    .dvp-modal-content{border-radius:16px;overflow:hidden}
    .dvp-modal-header{display:flex;align-items:flex-start;justify-content:space-between;padding:20px 22px}
    .dvp-modal-title{margin:0;font-size:17px;font-weight:700}
    .dvp-modal-subtitle{margin:4px 0 0;font-size:12px;color:#64748b;max-width:380px}
    .dvp-modal-header .close{margin:0;padding:0;font-size:22px;line-height:1;color:#94a3b8;opacity:1;text-shadow:none;background:none;border:0}
    .dvp-modal-header .close:hover{color:#475569}
    .dvp-modal-body{padding:4px 22px 20px}
    .dvp-form-row{display:flex;gap:14px;flex-wrap:wrap;margin-bottom:14px}
    .dvp-form-group{flex:1;min-width:200px;margin-bottom:14px}
    .dvp-form-row .dvp-form-group{margin-bottom:0}
    .dvp-form-group label{display:block;margin-bottom:6px;font-size:12px;font-weight:600}
    .dvp-input{width:100%;height:42px;border:1px solid #d3dce7;border-radius:10px;background:#f8fafc;padding:0 13px;color:#334155;font-size:13px;outline:0;box-sizing:border-box}
    .dvp-input:focus{border-color:#2563eb;box-shadow:0 0 0 3px rgba(37,99,235,.12)}
    .dvp-textarea{height:auto;min-height:80px;padding:10px 13px;resize:vertical}
    .dvp-toggle-row{display:flex;align-items:center;gap:10px}
    .dvp-toggle-row>span:first-child{font-size:12px;font-weight:600;flex:1}
    .dvp-toggle-label{font-size:12px;color:#64748b}
    .dvp-switch{position:relative;display:inline-block;width:40px;height:22px;flex:none}
    .dvp-switch input{opacity:0;width:0;height:0;position:absolute}
    .dvp-switch-slider{position:absolute;inset:0;background:#cbd5e1;border-radius:999px;transition:.15s;cursor:pointer}
    .dvp-switch-slider:before{content:"";position:absolute;left:3px;top:3px;width:16px;height:16px;border-radius:50%;background:#fff;transition:.15s}
    .dvp-switch input:checked+.dvp-switch-slider{background:#2563eb}
    .dvp-switch input:checked+.dvp-switch-slider:before{transform:translateX(18px)}
    .dvp-note{display:flex;gap:10px;padding:12px 14px;border-radius:10px;background:#eff6ff;border-left:3px solid #2563eb;font-size:11px;color:#475569;margin-top:4px}
    .dvp-note svg{width:16px;height:16px;flex:none;color:#2563eb;margin-top:1px}
    .dvp-note strong{display:block;color:#1e293b;margin-bottom:2px;font-size:12px}
    .dvp-modal-footer{display:flex;justify-content:flex-end;gap:10px;padding:16px 22px}
    .dvp-btn-cancel{height:38px;padding:0 18px;border-radius:10px;border:1px solid #d8e0ea;background:#fff;color:#475569;font-size:13px;font-weight:600;cursor:pointer}
    .dvp-btn-cancel:hover{background:#f8fafc}
    .dvp-btn-submit{display:inline-flex;align-items:center;gap:7px;height:38px;padding:0 18px;border-radius:10px;border:0;background:#2563eb;color:#fff!important;font-size:13px;font-weight:600;cursor:pointer;text-decoration:none!important}
    .dvp-btn-submit:hover{background:#1d4ed8}
    .dvp-btn-submit svg{width:14px;height:14px}
    .dvp-stats-box{display:grid;grid-template-columns:repeat(2,1fr);gap:10px;margin-bottom:14px}
    .dvp-stats-box.dvp-stats-box-3{grid-template-columns:repeat(3,1fr)}
    .dvp-stat-tile{padding:12px;border-radius:10px;background:#f8fafc;border:1px solid #eef1f5}
    .dvp-stat-label{display:block;font-size:10px;color:#94a3b8;text-transform:uppercase;letter-spacing:.02em}
    .dvp-stat-num{display:block;font-size:18px;font-weight:700;color:#1e293b;margin-top:4px}

    html.dark .dvp-modal-subtitle{color:#94a3b8}
    html.dark .dvp-input{background:#0f172a;border-color:#475569;color:#e2e8f0}
    html.dark .dvp-btn-cancel{background:#0f172a;border-color:#475569;color:#cbd5e1}
    html.dark .dvp-note{background:#0f2744;color:#cbd5e1}
    html.dark .dvp-note strong{color:#f1f5f9}
    html.dark .dvp-stat-tile{background:#0f172a;border-color:#334155}
    html.dark .dvp-stat-num{color:#f1f5f9}
    html.dark .dvp-toggle-label{color:#94a3b8}
</style>

<!--begin::Modal-->
<div class="modal fade" id="divisicreate" tabindex="-1" role="dialog" aria-labelledby="createDivisionLabel" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog dvp-modal-dialog" role="document">
        <div class="modal-content dvp-modal-content">
            <div class="modal-header dvp-modal-header">
                <div>
                    <h5 class="modal-title dvp-modal-title" id="createDivisionLabel">Create Division</h5>
                    <p class="dvp-modal-subtitle">Set up a new organizational unit within the company infrastructure.</p>
                </div>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">&times;</button>
            </div>
            <div class="modal-body dvp-modal-body">
                <form action="{{ route('divisi.store') }}" method="POST" id="form-divisi-create">
                    @csrf
                    <div class="dvp-form-row">
                        <div class="dvp-form-group">
                            <label>Division Name</label>
                            <input type="text" name="name" class="dvp-input" placeholder="e.g. Creative Engineering" required>
                        </div>
                        <div class="dvp-form-group">
                            <label>Head of Division</label>
                            <select name="head_user_id" class="dvp-input">
                                <option value="">Select division head</option>
                                @foreach($heads as $head)
                                <option value="{{ $head->id }}">{{ $head->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="dvp-form-group dvp-toggle-row">
                        <span>Initial Status</span>
                        <label class="dvp-switch">
                            <input type="checkbox" name="is_active" value="1" checked>
                            <span class="dvp-switch-slider"></span>
                        </label>
                        <span class="dvp-toggle-label">Active Status</span>
                    </div>
                    <div class="dvp-form-group">
                        <label>Description</label>
                        <textarea name="description" class="dvp-input dvp-textarea" rows="3" placeholder="Briefly describe the purpose and scope of this division..."></textarea>
                    </div>
                    <div class="dvp-note">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><circle cx="12" cy="12" r="9"/><path d="M12 8h.01M11 12h1v4h1"/></svg>
                        <div>
                            <strong>Administrative Note</strong>
                            <p style="margin:0">New divisions are automatically logged in the audit trail. Head of Division must have an existing active employee record to be selected.</p>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer dvp-modal-footer">
                <button type="button" class="dvp-btn-cancel" data-dismiss="modal">Cancel</button>
                <button type="submit" form="form-divisi-create" class="dvp-btn-submit">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v14M5 12h14"/></svg>
                    Create Division
                </button>
            </div>
        </div>
    </div>
</div>
<!--end::Modal-->
