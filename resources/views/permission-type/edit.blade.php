<!--begin::Modal-->
<div class="modal fade" id="createPermissionTypeEdit" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" data-backdrop="static" >
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Edit Jenis Izin</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                </button>
            </div>
            <div class="modal-body">
                <form action="{{route('permission-type.update')}}" method="POST" class="form" id="form-permission-edit">
                    {{ csrf_field() }}
                    <input type="hidden" name="id" id="permission_type_id" >
                    <div class="form-group">
                        <div class="row">
                            <div class="col-lg-4">
                                <label class="form-control-label" >Jenis Izin :</label>
                                <input type="text" name="permission_type" class="form-control" id="type_permission-edit">
                            </div>
                            <div class="col-lg-4">
                                <label class="form-control-label" >Waktu (Menit) :</label>
                                <input type="number" name="time" class="form-control" value="0" id="time-edit">
                            </div>
                            <div class="col-lg-4">
                                <label class="form-control-label" >Limit :</label>
                                <input type="number" name="point" class="form-control" value="0" id="point-edit">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                <button type="submit" form="form-permission-edit" class="btn btn-primary">Ubah</button>
            </div>
        </div>
    </div>
</div>
<!--end::Modal-->