<!--begin::Modal-->
<div class="modal fade" id="divisiedit" tabindex="-1" role="dialog" aria-labelledby="editDivisionLabel" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog dvp-modal-dialog" role="document">
        <div class="modal-content dvp-modal-content">
            <div class="modal-header dvp-modal-header">
                <div>
                    <h5 class="modal-title dvp-modal-title" id="editDivisionLabel">Edit Division</h5>
                    <p class="dvp-modal-subtitle">Update the details and configuration for this unit.</p>
                </div>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">&times;</button>
            </div>
            <div class="modal-body dvp-modal-body">
                <form action="{{ route('divisi.update') }}" method="POST" id="form-divisi-edit">
                    @csrf
                    <input type="hidden" name="id" id="divisi-edit-id">
                    <div class="dvp-form-row">
                        <div class="dvp-form-group">
                            <label>Division Name</label>
                            <input type="text" name="name" class="dvp-input" id="edit-name" required>
                        </div>
                        <div class="dvp-form-group">
                            <label>Head of Division</label>
                            <select name="head_user_id" class="dvp-input" id="edit-head_user_id">
                                <option value="">Select division head</option>
                                @foreach($heads as $head)
                                <option value="{{ $head->id }}">{{ $head->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="dvp-form-group">
                        <label>Status</label>
                        <select name="is_active" class="dvp-input" id="edit-is_active">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                    <div class="dvp-form-group">
                        <label>Description</label>
                        <textarea name="description" class="dvp-input dvp-textarea" id="edit-description" rows="3" placeholder="Briefly describe the purpose and scope of this division..."></textarea>
                    </div>
                    <div class="dvp-form-group">
                        <label>Division Statistics</label>
                        <div class="dvp-stats-box">
                            <div class="dvp-stat-tile">
                                <span class="dvp-stat-label">Total Employees</span>
                                <span class="dvp-stat-num" id="edit-total-employees">0</span>
                            </div>
                            <div class="dvp-stat-tile">
                                <span class="dvp-stat-label">Active Permits</span>
                                <span class="dvp-stat-num" id="edit-active-permits">0</span>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer dvp-modal-footer">
                <button type="button" class="dvp-btn-cancel" data-dismiss="modal">Cancel</button>
                <button type="submit" form="form-divisi-edit" class="dvp-btn-submit">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M5 13l4 4L19 7"/></svg>
                    Save Changes
                </button>
            </div>
        </div>
    </div>
</div>
<!--end::Modal-->
