@extends('layouts.base',[
    'pages'=>'employee',
])
@section('css-stack')
<style>
/* begin flash message */
.float-alert{
position: absolute;
top: 70px;
right: -270px;
width: 250px;
color: #fff;
padding: 10px 15px 10px 20px;
z-index: 99;
border-radius: 10px;
transition: right .5s ease;
}
.float-alert i{
    font-size: 20px;
}
.float-alert span{
    font-size: 18px;
}
.float-alert.active{
    right: 10px;
     transition: right .5s ease;
}
/* end flash message */
</style>
<!-- begin flash message-->
@if(session()->has('success'))
<div class="bg-success float-alert">
	<i class="flaticon2-shield text-white"></i><span>&nbsp;Success</span>
	<p class="mt-2">{{session()->get('success')}}</p>
</div>
@endif
@if(session()->has('error'))
<div class="bg-danger float-alert">
	<i class="flaticon2-shield text-white"></i><span>&nbsp;Error</span>
	<p class="mt-2">{{session()->get('error')}}</p>
</div>
@endif
<!-- end flash message-->
@endsection
@section('content')
<!-- begin:: Subheader -->
<div class="kt-subheader   kt-grid__item" id="kt_subheader">
	<div class="kt-container  kt-container--fluid ">
		<div class="kt-subheader__main">
			<h3 class="kt-subheader__title">Karyawan</h3>
			<span class="kt-subheader__separator kt-hidden"></span>
			<div class="kt-subheader__breadcrumbs">
				<a href="#" class="kt-subheader__breadcrumbs-home"><i class="flaticon-earth-globe"></i></a>
			</div>
		</div>
		
	</div>
</div>
<!-- end:: Subheader -->
<!--content -->
<div class="kt-container  kt-container--fluid  kt-grid__item kt-grid__item--fluid">
    <div class="kt-portlet kt-portlet--mobile">
        <div class="kt-portlet__head kt-portlet__head--lg">
            <div class="kt-portlet__head-label">
                <span class="kt-portlet__head-icon">
                    <i class="kt-font-brand flaticon-earth-globe"></i>
                </span>
                <h3 class="kt-portlet__head-title">
                    Edit Karyawan 
                </h3>
            </div>
            <div class="kt-portlet__head-toolbar">
                <div class="kt-portlet__head-toolbar">
                    <div class="kt-portlet__head-wrapper">
                        <div class="kt-portlet__head-actions">
                            <a href="{{route('employee')}}"  class="btn btn-brand btn-elevate btn-icon-sm">
                                <i class="la la-minus"></i>
                                Kembali 
                            </a>
                        </div>
                    </div>
                </div>
               
            </div>
        </div>
        <div class="kt-portlet__body">
            <div class="row">
                <div class="col-lg-12">
                    <form action="{{route('employee.update')}}" method="POST" class="form" id="form-employee-edit">
                        {{ csrf_field() }}
                        <input type="hidden" name="id" value="{{$employee->id}}" id="employee-edit-id">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <label class="form-control-label" >Nama :</label>
                                    <input type="text" name="name" value="{{$employee->name}}" class="form-control" id="name-edit">
                                </div>
                                <div class="form-group">
                                    <label class="form-control-label" >Email:</label>
                                    <input type="text" name="email" class="form-control" value="{{$employee->email}}" id="email-edit">
                                </div>
                                <div class="form-group">
                                    <label >Divisi:</label>
                                    <select class="form-control" id="divisi_id" style="width:100%;" name="divisi_id">
                                        <option value="">Select Divisi</option>
                                      
                                        @foreach(DB::table('divisi')->get() as $row)
                                        <option @if($employee->divisi_id == $row->id) {{"selected"}} @endif value="{{ $row->id }}" >{{ $row->name}}</option>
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
            </div>
        </div>
        <div class="kt-portlet__foot">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            <button type="submit" form="form-employee-edit" class="btn btn-primary">Ubah</button>
        </div>
    </div>
</div>
<!--end content-->
@endsection
@push('script-js')

@endpush
