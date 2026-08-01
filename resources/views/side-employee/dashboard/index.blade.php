@extends('layouts.base-employee',[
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
@media only screen and (max-width: 600px) {
  .custom-mobile-toolbar {
		margin-top:10px;
		width:100%;
  }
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
				<a href="" class="kt-subheader__breadcrumbs-link">Dashboard</a>
			</div>
		</div>
		@if($announ)
			<div class="container">
				<div class="ticker">
					<div class="news">
						<marquee class="news-content">
							<p>{{$announ->pengumuman}}</p>
						</marquee>
					</div>
				</div>
			</div>
		@endif
		<div class="kt-subheader__toolbar custom-mobile-toolbar">
			<div class="kt-subheader__wrapper">
				<a href="javascript:;" class="btn kt-subheader__btn-daterange" data-toggle="kt-tooltip" title="Select dashboard daterange" data-placement="left">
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
		<div class="col-xl-4">
			<!--begin:: Widgets/Quick Stats-->
			<div class="row">
				@foreach($permissionType as $row)
				<div class="col-lg-6">
					<div class="kt-portlet">
						<div class="kt-portlet__body kt-portlet__body--fluid">
							<div class="kt-widget26">
								<div class="kt-widget26__content">
									<span class="kt-widget26__number">{{$row->permission_type}}</span>
									@if($row->point == 0)
									<span class="kt-widget26__desc ">{{$row->time}} Menit</span>
									@else 
									<span class="kt-widget26__desc ">{{$row->time}} Menit | {{$row->point}} Limit</span>
									@endif
									
								</div>
								<div class="kt-widget26__chart" style="height:50px; width: 230px;">
									<div class="kt-section__content kt-section__content--solid">
										@if($row->point == 0)
											<a  href="javascript:;" data-id="{{$row->id}}" onclick="permissionunlimited(this)" class="btn btn-warning  btn-sm"><i class="flaticon2-telegram-logo"></i>Minta Izin</a>
										@else 
											<a  href="javascript:;" data-id="{{$row->id}}" onclick="permission(this)" class="btn btn-facebook btn-sm"><i class="flaticon2-telegram-logo"></i>Minta Izin</a>
										@endif
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				@endforeach
			
			</div>
			<!--end:: Widgets/Quick Stats-->
		</div>
		<div class="col-xl-8">
			<!--begin:: Widgets/Order Statistics-->
			<div class="kt-portlet kt-portlet--height-fluid">
				<div class="kt-portlet__head">
					<div class="kt-portlet__head-label">
						<h3 class="kt-portlet__head-title">
							Daftar Cek Status Izin
						</h3>
					</div>
					<div class="kt-portlet__head-toolbar">
						@php 
							if($timer != null){
								$time = $timer;
							}else{
								$time = 0;
							}
						@endphp
						<input type="hidden" class="gettimer" id="getTimer" value="{{$time}}">
						<form action="{{url("karyawan/dashboard/overtime")}}" method="POST" id="form-over-time">
							{{ csrf_field() }}
							@php
								$employeeid="";
								if(isset($employee->id)){
									$employeeid = $employee->id;
								}else{
									$employeeid = 0;
								}
							@endphp 

							<input type="hidden" name="overtimerid" value="{{$employeeid}}">
						</form>
						
						<div class="form-control ">Waktu Izin <span id="time">00:00</span> Menit</div>
					</div>
				</div>
				<div class="kt-portlet__body kt-portlet__body--fluid">
					<div class="kt-widget12">
						<div class="row">
							<div class="col-lg-12">
								<table class="table table-striped- table-bordered table-hover table-checkable dataTable no-footer dtr-inline" id="dashboard-employe-table" >
									<thead>
										<tr role="row">
											<th>Izin</th>
											<th>Waktu</th>
											<th>Status</th>
											<th>Waktu Izin</th>
											<th>Batas Izin</th>
											<th>Hasil</th>
											<th>Status Izin</th>
											<th>Disetujui Oleh</th>
											<th>Aksi</th>
										</tr>
									</thead>
									<tbody>
										<tr>
											<td colspan="9"><center>Loading Data</center></td>
										</tr>
									</tbody>
								</table>
							</div>
						</div>
						<div class="kt-widget12__chart" style="height:50px;">
							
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

var pusher = new Pusher('10960b014aff81235f62', {
      cluster: 'ap1'
    });

    var channel = pusher.subscribe('refreshemp');
	channel.bind('refreshemp-event', function(data) {
		$.get("{{ url('/karyawan/runtimer')}}",function(data){
			console.log(data);
			$.each(data, function(index, row) {
				if(row.status == 'approve' && row.cek_employee == 1){
				window.location.href = "{{URL::to('karyawan/confirmation')}}"+"/"+row.id;
			}else if(row.status == 'decline' && row.cek_employee == 1){
				window.location.href = "{{URL::to('karyawan/confirmation')}}"+"/"+row.id;
			}
			});
		});
      $('#dashboard-employe-table').DataTable().ajax.reload(null, false);
    });
	
  	$.fn.dataTable.ext.errMode = 'none';
    var employee = $("#dashboard-employe-table").DataTable({
        drawCallback:function(){$(".dataTables_paginate > .pagination").addClass("pagination-rounded")},
        responsive:true,
        "bFilter": true,
		stateSave: true,
        paging:true,
        select:true,
        serverSide:true,
        "bInfo" : false,
        
		
        ajax:{
            url:'{{ route('employee.requestpermission.ajax') }}',
            type:'post',
            data:{"_token": "{{ csrf_token() }}"},
        },
        columns:[
            { data:'permission_type'},
            { data:'time'},
            { data:'status'},
			{ data:'time_permission'},
			{ data:'time_limit'},
			{ data:"time_result"},
			{ data:'status_permission'},
			{ data:'approve_by'},
			{ data:'actions'},
        ],
    });


	function permission(id){
		var id = $(id).data('id');
		$.ajax({
			url:'{{ route('employee.requestpostpermission') }}',
			type:'POST',
			data:{"_token": "{{ csrf_token() }}","id":id},
			success:function(response){
				console.log(response);
				if(response.status == true){
					var text = response.message;
					swal.fire({
						title: "Peringatan!",
						text: ""+text+"",
						type: "error",
					
					});
				}else if(response.active == true){
					var text = response.message;
					swal.fire({
						title: "Peringatan!",
						text: ""+text+"",
						type: "error",
					});
				}else{
					employee.ajax.reload(null, false); 
				}
				
			},
		});
	}

	function permissionunlimited(id){
		var id = $(id).data('id');
		$.ajax({
			url:'{{ route('employee.requestpostpermissionunlimited') }}',
			type:'POST',
			data:{"_token": "{{ csrf_token() }}","id":id},
			success:function(response){
				if(response.active == true){
					var text = response.message;
					var text = response.message;
					swal.fire({
						title: "Peringatan!",
						text: ""+text+"",
						type: "error",
					});
				}else{
					employee.ajax.reload(false); 
				}
				
			},
		});
	}

	var timer = 60 * $('#getTimer').val();
	if (localStorage.getItem("counter")) {
		if (localStorage.getItem("counter") <= 0) {
			value = timer;
		} else {
			value = localStorage.getItem("counter");
		}
	} else {
		value = timer;
	}
	var minutes = parseInt(value / 60, 10);
	var seconds = parseInt(value % 60, 10);
	minutes = minutes < 10 ? "0" + minutes : minutes;
	seconds = seconds < 10 ? "0" + seconds : seconds;
	document.getElementById('time').innerHTML = minutes +":"+seconds;
	var counter = function() {
		if (value <= 0) {
			localStorage.setItem("counter", timer);
			value = timer;
		} else {
			--value;
			if(value <= 0){
				$('#form-over-time').submit();
				clearInterval(interval);
			}
			localStorage.setItem("counter", value);
		}
		var minutes = parseInt(value / 60, 10);
		var seconds = parseInt(value % 60, 10);
		minutes = minutes < 10 ? "0" + minutes : minutes;
		seconds = seconds < 10 ? "0" + seconds : seconds;
	
		
		document.getElementById('time').innerHTML = minutes+ ":" +seconds;
	};

	function stopPermission(){
	
		localStorage.removeItem("counter");
		clearInterval(interval);
	}

	var interval = setInterval(function() {
		
		counter(); 
	}, 1000);






</script>
@endpush


