<!--begin::Modal-->
<div class="modal fade" id="announcementcreate" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" data-backdrop="static" >
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Buat Pengumuman</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                </button>
            </div>
            <div class="modal-body">
                <form action="{{route('announcement.store')}}" method="POST" class="form" id="form-announcement">
                    {{ csrf_field() }}
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label class="form-control-label" >Pengumuman:</label>
                                <input type="text" name="pengumuman" class="form-control" id="name">
                            </div>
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
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                <button type="submit" form="form-announcement" class="btn btn-primary">Buat</button>
            </div>
        </div>
    </div>
</div>
<!--end::Modal-->