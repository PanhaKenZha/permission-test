<!--begin::Modal-->
<div class="modal fade" id="headcreate" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" data-backdrop="static" >
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Buat Data Admin & Kepala</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                </button>
            </div>
            <div class="modal-body">
                <form action="{{route('head.store')}}" method="POST" class="form" id="form-employee">
                    {{ csrf_field() }}
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label class="form-control-label" >Nama:</label>
                                <input type="text" name="name" class="form-control" id="name">
                            </div>
                            <div class="form-group">
                                <label class="form-control-label" >Email:</label>
                                <input type="text" name="email" class="form-control" id="email">
                            </div>
                            <div class="form-group">
                                <label class="form-control-label" >Peran:</label>
                                <select name="role" id="role" class="form-control select2" style="width:100%">
                                    <option value=""selected>Select a Role</option>
                                    <option value="head">Head</option>
                                    <option value="admin">Admin</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label >Divisi :</label>
                                <select class="form-control"  style="width:100%;" id="divisi_id" name="divisi_id[]" multiple="multiple">
                                    <option value="">Select Divisi</option>
                                    @foreach(DB::table('divisi')->get() as $row)
                                    <option value="{{$row->id}}">{{$row->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-control-label" >Password:</label>
                                <input type="password" name="password" class="form-control" id="password">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                <button type="submit" form="form-employee" class="btn btn-primary">Buat</button>
            </div>
        </div>
    </div>
</div>
<!--end::Modal-->