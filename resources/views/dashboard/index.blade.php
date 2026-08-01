@extends('layouts.base',[
	'pages'=>'dashboard'
])
@section('content')
<!-- begin:: Subheader -->
<style>
	@import url('https://fonts.googleapis.com/css2?family=Poppins&display=swap');

a {
    color: #fff;
    text-decoration: none
}


.ticker {
    display: flex;
    flex-wrap: wrap;
    width: 80%;
    height: 30px;
    margin: 0 auto
}

.news {
	color: white;
    width: 76%;
    background: #cc4444;
    padding: 0 2%
}

.title {
	color:white;
    width: 20%;
    text-align: center;
    background: #c81c1c;
    position: relative
}

.title h5 {
    font-size: 14px;
    margin: 10% 0
}

.news marquee {
    font-size: 14px;
    margin-top: 12px
}

.news-content p {
    margin-right: 41px;
    display: inline
}
</style>
<div class="kt-subheader   kt-grid__item" id="kt_subheader">
	<div class="kt-container  kt-container--fluid ">
		<div class="kt-subheader__main">
			<h3 class="kt-subheader__title">Dashboard</h3>
			<span class="kt-subheader__separator kt-hidden"></span>
			<div class="kt-subheader__breadcrumbs">
				<a href="#" class="kt-subheader__breadcrumbs-home"><i class="flaticon2-shelter"></i></a>
				<span class="kt-subheader__breadcrumbs-separator"></span>
				<a href="" class="kt-subheader__breadcrumbs-link">Dashboard Bar</a>
			</div>
		</div>
		@if($announ)
			<div class="container" style="width:65%">
				<div class="ticker">
					<div class="title">
						<h5>Announcement</h5>
					</div>
					<div class="news">
						<marquee class="news-content">
							<p>{{$announ->pengumuman}}</p>
						</marquee>
					</div>
				</div>
			</div>
		@endif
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
<!-- begin:: Content -->
<div class="kt-container  kt-container--fluid  kt-grid__item kt-grid__item--fluid">
	<!--Begin::Dashboard 4-->
	<!--Begin::Row-->
	<div class="row">
		
		<div class="col-xl-12">
			<!--begin:: Widgets/Order Statistics-->
			<div class="kt-portlet kt-portlet--height-fluid">
				<div class="kt-portlet__head">
					<div class="kt-portlet__head-label">
						<h3 class="kt-portlet__head-title">
							Daftar Karyawan Izin
						</h3>
					</div>
					<div class="kt-portlet__head-toolbar">
					<div class="form-inline">
					<form action="{{route('export-excel')}}" method="get" id="form-export">
                            <input type="text" class="form-control datepicker" name="fromdate" placeholder="from" readonly required>
                            <input type="text" class="form-control datepicker" name="todate" placeholder="to" readonly required>
                        </form>
                        &nbsp;
                        <button type="submit" form="form-export" class="btn btn-brand btn-elevate btn-icon-sm">
                            <i class="fa fa-file-export"></i>
                            Export
                        </button>
						<button type="reload" onClick="refreshPage()" class="btn btn-brand btn-elevate btn-icon-sm d-none">
							Reload 
							<span id="count-notif3" class="" style="color:white; background-color:red; padding: 2px;">0</span>    
                        </button>
					</div>	
						
					</div>
				</div>
				<div class="kt-portlet__body kt-portlet__body--fluid">
					<div class="kt-widget12">
						    <!--begin: Datatable -->
							<div class="row">
								<div class="col-lg-12">
									<table class="table table-striped- table-bordered table-hover table-checkable dataTable no-footer dtr-inline" id="requests-table" >
										<thead>
											<tr role="row">
												<th style="width:9%"> <input type="button" id='acc_record' class="btn btn-sm btn-success" value='&#x2713;' ><input type="button" id='delete_record' class="btn btn-sm ml-1 btn-danger" value='X' ></th>
												<th style="width:10%">Nama</th>
												<th style="width:8%">Divisi</th>
												<th style="width:10%">Izin</th>
												<th style="width:7%">Waktu</th>
												<th style="width:7%"> Status</th>
												<th style="width:10%">Waktu Izin</th>
												<th style="width:10%">Batas Waktu</th>
												<th style="width:10%">Hasil</th>
												<th style="width:8%">Status Izin</th>
												<th style="width:11%">Aksi</th>
											</tr>
										</thead>
										<tbody>
											<tr>
												<td colspan="11"><center>Loading Data</center></td>
											</tr>
										</tbody>
									</table>
								</div>
							</div>
				
							<!--end: Datatable -->
						<div class="kt-widget12__chart" style="height:150px;">
							&nbsp;
						</div>
					</div>
				</div>
			</div>
			<!--end:: Widgets/Order Statistics-->
		</div>
	</div>
	<!--End::Row-->
	<!--End::Dashboard 4-->
</div>
<!-- end:: Content -->
@endsection
@push('script-js')
<script>

Pusher.logToConsole = true;
    var pusher = new Pusher('10960b014aff81235f62', {
      cluster: 'ap1'
    });

    var channel = pusher.subscribe('refreshadm');
    channel.bind('refreshadm-event', function(data) {
      $('#requests-table').DataTable().ajax.reload();
    });
	function refreshPage()
	{
		datatable1.ajax.reload(null, false);
	}

  	$.fn.dataTable.ext.errMode = 'none';
    var datatable1 = $("#requests-table").DataTable({
        drawCallback:function(){$(".dataTables_paginate > .pagination").addClass("pagination-rounded")},
        responsive:true,
        "bFilter": true,
        bStateSave: true,
        paging:true,
        select:true,
        serverSide:true,
        "bInfo" : false,
        
        ajax:{
            url:'{{ route('requestpermission.ajax') }}',
            type:'post',
            data:{"_token": "{{ csrf_token() }}"},
        },
        columns:[
            { data:'cb'},
            { data:'employee_name'},
			{ data:'divisi'},
            { data:'permission_type'},
            { data:'time'},
			{ data:'status'},
			{ data:"time_permission"},
			{ data:"time_limit"},
			{ data:'time_result'},
			{ data:'status_permission'},
            { data:'actions'},
        ],
    });
	$('#requests-table tbody').on( 'change', 'tr td:first-child', function () {
    console.log( datatable1.row( this ).data() );
} );

function checkcheckbox(){
	// Total checkboxes
	var length = $('.delete_check').length;

	// Total checked checkboxes
	var totalchecked = 0;
	$('.delete_check').each(function(){
	if($(this).is(':checked')){
		totalchecked+=1;
	}
	});

	// Checked unchecked checkbox
	if(totalchecked == length){
	$("#checkall").prop('checked', true);
	}else{
	$('#checkall').prop('checked', false);
	}
}

// Delete record
$('#delete_record').click(function(){

	var deleteids_arr = [];
	// Read all checked checkboxes
	$("input:checkbox[class=delete_check]:checked").each(function () {
	deleteids_arr.push($(this).val());
	});

	// Check checkbox checked or not
	if(deleteids_arr.length > 0)
	{

		// Confirm alert
		var confirmdelete = confirm("Do you really want to decline request?");
		if (confirmdelete == true) 
		{
			console.log(deleteids_arr);
			$.ajax({
               url: '{{ route('selected.decline') }}',
               type: 'post',
               data: {"_token": "{{ csrf_token() }}", "deleteids_arr": deleteids_arr},
               success: function(response){
                  dataTable.ajax.reload();
               }
            });
			
		} 
	}
});

$('#acc_record').click(function(){

var deleteids_arr = [];
// Read all checked checkboxes
$("input:checkbox[class=delete_check]:checked").each(function () {
deleteids_arr.push($(this).val());
});

// Check checkbox checked or not
if(deleteids_arr.length > 0)
{

	// Confirm alert
	var confirmdelete = confirm("Do you really want to approve request?");
	if (confirmdelete == true) 
	{
		console.log(deleteids_arr);
		$.ajax({
		   url: '{{ route('selected.approve') }}',
		   type: 'post',
		   data: {"_token": "{{ csrf_token() }}", "deleteids_arr": deleteids_arr},
		   success: function(response){
			datatable1.ajax.reload(null, false);
		   }
		});
		
	} 
}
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

function diapproved(id){
	var id = $(id).data('id');
	$.get("{{url('/approved')}}/"+id,function(data){
		datatable1.ajax.reload(null, false);
	})
	$('#time-limit').val("test");
	
}

function declined(id){
	var id = $(id).data('id');
	$.get("{{url('/declined')}}/"+id,function(data){
		datatable1.ajax.reload(null, false);
	})
}

// setInterval(() => {
// 	$.get("{{url('counnewrecord')}}",function(data){
// 		if(data == 1){
// 			$.get("{{url('updatecount')}}");
// 			playSound();
// 			datatable1.ajax.reload(null, false);
// 		}
// 	})
// }, 1000);

function playSound() {
	const audio = new Audio('ring/eventually.mp3');
	audio.play();
}
</script>
@endpush