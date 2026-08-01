<script src="{{ asset('js/admin.js') }}"></script>
<script src="{{ asset('js/moment.js') }}"></script>
<script>
    $(function () {
        if ($.fn.select2) {
            $('.select2').select2({ placeholder: 'Select a Role' });
            $('#divisi_id').select2({ placeholder: 'Select a division', maximumSelectionLength: 100 });
        }
        if ($.fn.datepicker) {
            $('.datepicker').datepicker({ todayHighlight: true, orientation: 'bottom left', format: 'yyyy-mm-dd' });
        }
    });
</script>
@stack('script-js')
