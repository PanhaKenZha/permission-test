@extends('layouts.base',[
    'pages'=>'employee',
])
@section('modal')
@include('employee.create')

@endsection
@section('css-stack')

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
		<div class="kt-subheader__toolbar">
			<div class="kt-subheader__wrapper">
                <a href="{{asset('download/template-employee.xlsx')}}" class="btn btn-warning btn-elevate btn-icon-sm">
                    <i class="fa fa-file-import"></i>
                    Download Template 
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
                    Daftar Karyawan 
                </h3>
            </div>
            <div class="kt-portlet__head-toolbar">
                <div class="kt-portlet__head-toolbar">
                    <div class="kt-portlet__head-wrapper">
                        <div class="kt-portlet__head-actions">
                            <div class="dropdown dropdown-inline">
                                <form action="{{route('employeeimport-excel')}}" method="POST" id="form-import" enctype="multipart/form-data">
                                    {{ csrf_field() }}
                                    <input type="file" class="form-control" name="import">
                                </form>
                            </div>
                            &nbsp;
                            <button type="submit" form="form-import" class="btn btn-brand btn-elevate btn-icon-sm">
                                <i class="fa fa-file-export"></i>
                                Import
                            </button>
                            <a href="javascript:;" data-toggle="modal" data-target="#employeeCreate" class="btn btn-brand btn-elevate btn-icon-sm">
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
                    <table class="table table-striped- table-bordered table-hover table-checkable dataTable no-footer dtr-inline" id="employee-table" >
                        <thead>
                            <tr role="row">
                                <th>Nama</th>
                                <th>Email</th>
                                <th>divisi</th>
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
    var datatable1 = $("#employee-table").DataTable({
        drawCallback:function(){$(".dataTables_paginate > .pagination").addClass("pagination-rounded")},
        responsive:true,
        "bFilter": true,
        bStateSave: true,
        paging:true,
        select:true,
        serverSide:true,
        "bInfo" : false,
        ajax:{
            url:'{{ route('employee.ajax') }}',
            type:'post',
            data:{"_token": "{{ csrf_token() }}"},
        },
        columns:[
            { data:'name'},
            { data:'email'},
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
    $('#employeeedit').modal('show');
    $.get("employee/edit/"+id, function(data){
        $('#employee-edit-id').val(data.id);
        $('#name-edit').val(data.name);
        $('#email-edit').val(data.email);
        console.log(data);
    });
}
/* end form edit */

</script>
@endpush
