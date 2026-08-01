<!--begin::Modal-->
<div class="modal fade" id="divisiedit" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" data-backdrop="static" >
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Edit Divisi</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                </button>
            </div>
            <div class="modal-body">
                <form action="{{route('divisi.update')}}" method="POST" class="form" id="form-divisi-edit">
                    {{ csrf_field() }}
                    <input type="hidden" name="id" class="form-control" id="divisi-edit-id">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label class="form-control-label" >Nama:</label>
                                <input type="text" name="name" class="form-control" id="edit-name">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                <button type="submit" form="form-divisi-edit" class="btn btn-primary">Ubah</button>
            </div>
        </div>
    </div>
</div>
<!--end::Modal-->