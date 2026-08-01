<!--begin::Modal-->
<div class="modal fade" id="createPermissionType" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" data-backdrop="static" >
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Buat Jenis Izin</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                </button>
            </div>
            <div class="modal-body">
                <form action="{{route('permission-type.store')}}" method="POST" class="form" id="form-domain">
                    {{ csrf_field() }}
                    <div class="form-group">
                        <div class="row">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label class="form-control-label" >Jenis Izin:</label>
                                    <input type="text" name="permission_type" class="form-control" id="type_permission">
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label class="form-control-label" >Waktu (Menit) :</label>
                                    <input type="number" name="time" class="form-control" value="0" id="time">
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label class="form-control-label"> Limit :</label>
                                    <input type="number" name="point" class="form-control" value="0"  id="point">
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <label >Divisi :</label>
                                    <select class="form-control"  style="width:100%;" id="divisi_id" name="divisi_id[]" multiple="multiple">
                                        <option value="">Select Divisi</option>
                                        @foreach(DB::table('divisi')->get() as $row)
                                        <option value="{{$row->id}}">{{$row->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                           
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                <button type="submit" form="form-domain" class="btn btn-primary">Buat</button>
            </div>
        </div>
    </div>
</div>
<!--end::Modal-->