<!--begin::Modal-->
<div class="modal fade" id="announcementedit" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" data-backdrop="static" >
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Edit Pengumuman</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                </button>
            </div>
            <div class="modal-body">
                <form action="{{route('announcement.update')}}" method="POST" class="form" id="form-announcement-edit">
                    {{ csrf_field() }}
                    <input type="hidden" name="id" class="form-control" id="announcement-edit-id">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label class="form-control-label" >Nama:</label>
                                <input type="text" name="pengumuman" class="form-control" id="edit-pengumuman">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label >Divisi :</label>
                                <select class="form-control"  style="width:100%;" id="divisi_edit_id" name="divisi_id[]" multiple="multiple">
                                    <option value="">Select Divisi</option>
                                    @php
                                        $announ = App\Announcement::find(id);  
                                    @endphp
                                    @php $selected = explode(",", $announ->divisi_id); @endphp
                                    @foreach(DB::table('divisi')->get() as $row)
                                    <option value="{{ $row->id }}" {{ (in_array($row->id, $selected)) ? 'selected' : '' }}>{{ $row->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                <button type="submit" form="form-announcement-edit" class="btn btn-primary">Ubah</button>
            </div>
        </div>
    </div>
</div>
<!--end::Modal-->