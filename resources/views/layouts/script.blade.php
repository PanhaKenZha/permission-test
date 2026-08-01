		<!-- begin::Global Config(global config for global JS sciprts) -->
		<script>
			var KTAppOptions = {
				"colors": {
					"state": {
						"brand": "#716aca",
						"light": "#ffffff",
						"dark": "#282a3c",
						"primary": "#5867dd",
						"success": "#34bfa3",
						"info": "#36a3f7",
						"warning": "#ffb822",
						"danger": "#fd3995"
					},
					"base": {
						"label": ["#c5cbe3", "#a1a8c3", "#3d4465", "#3e4466"],
						"shape": ["#f0f3ff", "#d9dffa", "#afb4d4", "#646c9a"]
					}
				}
			};
		</script>
		<!-- end::Global Config -->
		

		<!--begin::Global Theme Bundle(used by all pages) -->
		<script src="{{ asset('demo8/assets/plugins/global/plugins.bundle.js')}}" type="text/javascript"></script>
		<script src="{{ asset('demo8/assets/js/scripts.bundle.js')}}" type="text/javascript"></script>
		<!--end::Global Theme Bundle -->

		<!--begin::Page Vendors(used by this page) -->
		<script src="{{ asset('demo8/assets/plugins/custom/fullcalendar/fullcalendar.bundle.js')}}" type="text/javascript"></script>
		<script src="{{ asset('demo8/assets/plugins/custom/gmaps/gmaps.js')}}" type="text/javascript"></script>
		<!--end::Page Vendors -->
		<!--datatable-->
		<script src="{{ asset('demo8/assets/plugins/custom/datatables/datatables.bundle.js')}}" type="text/javascript"></script>
		<!--end datatable -->
		<!--begin::Page Scripts(used by this page) -->
		<script src="{{ asset('demo8/assets/js/pages/dashboard.js')}}" type="text/javascript"></script>
		<!--end::Page Scripts -->

		<script>
			$('.select2').select2({
				placeholder: "Select a Role"
			});
			$('#divisi_id').select2({
				placeholder: "Select an divisi",
				maximumSelectionLength: 100
			});

			$('.datepicker').datepicker({
				
				todayHighlight: true,
				orientation: "bottom left",
				format: 'yyyy-mm-dd',
				
			});
		</script>
		<script src="{{ asset('js/moment.js')}}" type="text/javascript"></script>
		
		<script src="https://js.pusher.com/7.0/pusher.min.js"></script>	
		@stack('script-js')

        <script>
		
            
        </script>