@extends('layouts.base',[
    'pages'=>'permission-type',
])
@section('modal')
@include('permission-type.create')
@include('permission-type.edit')
@endsection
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
			<h3 class="kt-subheader__title">Jenis Izin</h3>
			<span class="kt-subheader__separator kt-hidden"></span>
			<div class="kt-subheader__breadcrumbs">
				<a href="#" class="kt-subheader__breadcrumbs-home"><i class="flaticon-earth-globe"></i></a>
			</div>
		</div>
		<div class="kt-subheader__toolbar">
			<div class="kt-subheader__wrapper">
				<a href="#" class="btn kt-subheader__btn-daterange" data-toggle="kt-tooltip" title="Select dashboard daterange" data-placement="left">
					<span class="kt-subheader__btn-daterange-title">Today</span>&nbsp;
					<span class="kt-subheader__btn-daterange-date">{{date('d F Y')}}</span>
					<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1" class="kt-svg-icon kt-svg-icon--sm">
						<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
							<rect x="0" y="0" width="24" height="24" />
							<path d="M4.875,20.75 C4.63541667,20.75 4.39583333,20.6541667 4.20416667,20.4625 L2.2875,18.5458333 C1.90416667,18.1625 1.90416667,17.5875 2.2875,17.2041667 C2.67083333,16.8208333 3.29375,16.8208333 3.62916667,17.2041667 L4.875,18.45 L8.0375,15.2875 C8.42083333,14.9041667 8.99583333,14.9041667 9.37916667,15.2875 C9.7625,15.6708333 9.7625,16.2458333 9.37916667,16.6291667 L5.54583333,20.4625 C5.35416667,20.6541667 5.11458333,20.75 4.875,20.75 Z" fill="#000000" fill-rule="nonzero" opacity="0.3" />
							<path d="M2,11.8650466 L2,6 C2,4.34314575 3.34314575,3 5,3 L19,3 C20.6568542,3 22,4.34314575 22,6 L22,15 C22,15.0032706 21.9999948,15.0065399 21.9999843,15.009808 L22.0249378,15 L22.0249378,19.5857864 C22.0249378,20.1380712 21.5772226,20.5857864 21.0249378,20.5857864 C20.7597213,20.5857864 20.5053674,20.4804296 20.317831,20.2928932 L18.0249378,18 L12.9835977,18 C12.7263047,14.0909841 9.47412135,11 5.5,11 C4.23590829,11 3.04485894,11.3127315 2,11.8650466 Z M6,7 C5.44771525,7 5,7.44771525 5,8 C5,8.55228475 5.44771525,9 6,9 L15,9 C15.5522847,9 16,8.55228475 16,8 C16,7.44771525 15.5522847,7 15,7 L6,7 Z" fill="#000000" />
						</g>
					</svg> 
				</a>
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
                    Daftar Jenis Izin
                </h3>
            </div>
            <div class="kt-portlet__head-toolbar">
                <div class="kt-portlet__head-wrapper">
                    <div class="kt-portlet__head-actions">
                        <a href="javascript:;" data-toggle="modal" data-target="#createPermissionType" class="btn btn-brand btn-elevate btn-icon-sm">
                            <i class="la la-plus"></i>
                            Buat 
                        </a>
                    </div>
                </div>
            </div>
        </div>
        {{-- <a href="{{route('permissiontype')}}">button</a> --}}
        <div class="kt-portlet__body">

            <!--begin: Datatable -->
            <div class="row">
                <div class="col-lg-12">
                    <table class="table table-striped- table-bordered table-hover table-checkable dataTable no-footer dtr-inline" id="permissiontype-table" >
                        <thead>
                            <tr role="row">
                                <th>Jenis Izin</th>
                                <th>Waktu (Menit)</th>
                                <th>Limit</th>
                                <th>Divisi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="4"><center>Loading Data</center></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!--end: Datatable -->
        </div>
    </div>
</div>
<!--end content-->
@endsection
@push('script-js')
<script>
$(document).ready(function(){
    var datatable1 = $("#permissiontype-table").DataTable({
        drawCallback:function(){$(".dataTables_paginate > .pagination").addClass("pagination-rounded")},
        responsive:true,
        "bFilter": true,
        bStateSave: true,
        paging:true,
        select:true,
        serverSide:true,
        "bInfo" : false,
        
        ajax:{
            url:'{{ route('permissiontype.ajax') }}',
            type:'post',
            data:{"_token": "{{ csrf_token() }}"},
        },
        columns:[
            { data:'permission_type'},
            { data:'time'},
            { data:'point'},
            { data:'divisi'},
            { data:'actions'},
        ],
    });
    /* javascript begin flash message */
        setTimeout(function(){
            $('.float-alert').addClass('active');
        },100)
        setTimeout(function(){
            $('.float-alert').removeClass('active');
        },2000)
        setTimeout(function(){
            $('.float-alert').addClass('d-none');
        },2100)
    /* javascript end flash message */
});


/* begin form edit */
function editModal(id){
    var id = $(id).data('id');
    $('#createPermissionTypeEdit').modal('show');
    $.get("permission-type/edit/"+id, function(data){
        $('#permission_type_id').val(data.id);
        $('#type_permission-edit').val(data.permission_type);
        $('#time-edit').val(data.time);
        $('#point-edit').val(data.point);
        console.log(data);
    });
}
/* end form edit */

</script>
@endpush