@extends('layouts.base',[
    'pages'=>'announcement',
])
@section('modal')
@include('announcement.create')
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
			<h3 class="kt-subheader__title">Pengumuman </h3>
			<span class="kt-subheader__separator kt-hidden"></span>
			<div class="kt-subheader__breadcrumbs">
				<a href="#" class="kt-subheader__breadcrumbs-home"><i class="flaticon-earth-globe"></i></a>
			</div>
		</div>
		<div class="kt-subheader__toolbar">
			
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
                    Daftar Pengumuman
                </h3>
            </div>
            <div class="kt-portlet__head-toolbar">
                <div class="kt-portlet__head-toolbar">
                    <div class="kt-portlet__head-wrapper">
                        <div class="kt-portlet__head-actions">
                      
                          
                            <a href="javascript:;" data-toggle="modal" data-target="#announcementcreate" class="btn btn-brand btn-elevate btn-icon-sm">
                                <i class="la la-plus"></i>
                                Buat 
                            </a>
                        </div>
                    </div>
                </div>
               
            </div>
        </div>
        <div class="kt-portlet__body">

            <!--begin: Datatable -->
            <div class="row">
                <div class="col-lg-12">
                    <table class="table table-striped- table-bordered table-hover table-checkable dataTable no-footer dtr-inline" id="announcement-table" >
                        <thead>
                            <tr role="row">
                                <th>Pengumuman</th>
                                <th>Divisi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="3"><center>Loading Data</center></td>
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
    var datatable1 = $("#announcement-table").DataTable({
        drawCallback:function(){$(".dataTables_paginate > .pagination").addClass("pagination-rounded")},
        responsive:true,
        "bFilter": true,
        bStateSave: true,
        paging:true,
        select:true,
        serverSide:true,
        "bInfo" : false,
        ajax:{
            url:'{{ route('announcement.ajax') }}',
            type:'post',
            data:{"_token": "{{ csrf_token() }}"},
        },
        columns:[
            { data:'pengumuman'},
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
    $('#announcementedit').modal('show');
    $.get("announcement/edit/"+id, function(data){
        $('#announcement-edit-id').val(data.id);
        $('#edit-pengumuman').val(data.pengumuman);
    });
}
/* end form edit */

</script>
@endpush
