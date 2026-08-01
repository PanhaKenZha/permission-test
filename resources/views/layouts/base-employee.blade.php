<!DOCTYPE html>
<html lang="en">
	<!-- begin::Head -->
	<head>
		<base href="">
		<meta charset="utf-8" />
		<title> Permission System | Dashboard</title>
		<meta name="description" content="Latest updates and statistic charts">
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
		<meta name="csrf-token" content="{{ csrf_token() }}">
		@include('partial-employee.css')
	</head>
	<!-- end::Head -->

	<!-- begin::Body -->
	<body style="background-image: url({{asset('demo8/assets/media/bg/bg-group.jpg')}})" class="kt-quick-panel--right kt-demo-panel--right kt-offcanvas-panel--right kt-header--fixed kt-header-mobile--fixed kt-subheader--enabled kt-subheader--transparent kt-page--loading">
		<!-- begin:: Page -->
		
        <!-- begin:: Header Mobile -->
		@include('partial-employee.header-mobile')
		<!-- end:: Header Mobile -->
		
		
        <div class="kt-grid kt-grid--hor kt-grid--root">
			<div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--ver kt-page">
				<div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor kt-wrapper" id="kt_wrapper">
					@include('partial-employee.header')
					<div class="kt-container  kt-container--fluid  kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor kt-grid--stretch">
						<div class="kt-body kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor kt-grid--stretch" id="kt_body">
							<div class="kt-content  kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor" id="kt_content">
								@yield('css-stack')
								@yield('modal')
								@yield('content')
							</div>
						</div>
					</div>
                    @include('partial-employee.footer')
				</div>
			</div>
		</div>
		<!-- end:: Page -->

		<!-- begin::Quick Panel -->
        {{-- Space --}}
		<!-- end::Quick Panel -->

	    <!--begin toolbar chat and chat-->
        @include('partial-employee.chat')
		<!--End toolbar chat and chat-->

		@include('layouts.script')	
	</body>
	<!-- end::Body -->
</html>