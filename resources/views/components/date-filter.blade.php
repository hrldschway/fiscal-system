<div class="d-flex align-items-center justify-content-center flex-wrap">
    <!--begin::Actions-->
    <a href="{{ route(request()->route()->getName(), array_merge(['filter' => 'today'], Route::current()->parameters())) }}" class="btn btn-clean {{ $filter === null || $filter == "today" ? "btn-light" : "" }} btn-sm font-weight-bold font-size-base mr-1">
        Today
    </a>
    {{-- <a href="{{ route(request()->route()->getName(), array_merge(['filter' => 'yesterday'], Route::current()->parameters())) }}" class="btn btn-clean {{ $filter == "yesterday" ? "btn-light" : "" }} btn-sm font-weight-bold font-size-base  mr-1">
        Yesterday
    </a>
    <a href="{{ route(request()->route()->getName(), array_merge(['filter' => 'last7days'], Route::current()->parameters())) }}" class="btn btn-clean {{ $filter == "last7days" ? "btn-light" : "" }} btn-sm font-weight-bold font-size-base  mr-1">
        Last 7 Days
    </a>
    <a href="{{ route(request()->route()->getName(), array_merge(['filter' => 'thismonth'], Route::current()->parameters())) }}" class="btn btn-clean {{ $filter == "thismonth" ? "btn-light" : "" }} btn-sm font-weight-bold font-size-base  mr-1">
        This Month
    </a>
    <a href="{{ route(request()->route()->getName(), array_merge(['filter' => 'lastmonth'], Route::current()->parameters())) }}" class="btn btn-clean {{ $filter == "lastmonth" ? "btn-light" : "" }} btn-sm font-weight-bold font-size-base  mr-1">
        Last Month
    </a> --}}
    <!--end::Actions-->

    <!--begin::Daterange-->
    <a href="#" class="btn btn-sm font-weight-bold mr-2" id="kt_dashboard_daterangepicker" data-toggle="tooltip" title="Select dashboard daterange" data-placement="left">
        <span class="text-muted font-size-base font-weight-bold mr-2" id="kt_dashboard_daterangepicker_title">Custom Date</span>
        <div class="intro-y box col-span-12 lg:col-span-6 ml-5 p-2">
            <div class="sm:ml-auto mt-3 sm:mt-0 relative text-gray-700 dark:text-gray-300">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="feather feather-calendar w-4 h-4 z-10 absolute my-auto inset-y-0 ml-3 left-0"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                <input type="text" class="datepicker form-control sm:w-56 box pl-10" id="kt_dashboard_daterangepicker_date">
            </div>
        </div>
        {{-- <span class="text-primary font-size-base font-weight-bolder" id="kt_dashboard_daterangepicker_date">@if(request()->start){{ date('M j', strtotime(request()->start)) . ' - ' }}@endif @if(request()->end){{ date('M j', strtotime(request()->end)) }}@endif</span> --}}
    </a>
    <!--end::Daterange-->
</div>

@section('script1')
<script>
    $(function(){
        var start = moment("{{ request()->start ?? now() }}");
        var end = moment("{{ request()->end ?? now() }}");
        var startDate = "";
        var endDate = "";
        function cb(start, end, label) {
            var title = '';
            var range = '';

            if ((end - start) < 100 || label == 'Today') {
                title = 'Today:';
                range = start.format('MMM D');
            } else {
                range = start.format('MMM D') + ' - ' + end.format('MMM D');
            }

            $('#kt_dashboard_daterangepicker_date').html(range);
            $('#kt_dashboard_daterangepicker_title').html(title);
        }

        $('#kt_dashboard_daterangepicker').daterangepicker(
       {
          startDate: start,
          endDate: end,
          opens: 'left',
          buttonClasses: ['btn btn-default'],
          applyClass: 'btn-small btn-primary',
          cancelClass: 'btn-small',
          format: 'YYYY-MM-DD',
          separator: ' to ',
          locale: {
              applyLabel: 'Submit',
              fromLabel: 'From',
              toLabel: 'To',
              customRangeLabel: 'Custom Range',
              monthNames: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
              firstDay: 1
          }
        },
        function(start, end, label) {
            console.log("Callback has been called!");
            startDate = start;
            endDate = end;

            cb(start, end, '');

        });

        $(document).on('click', '.daterangepicker .applyBtn', function() {
            if (!startDate) {
                window.location = "{{ route(request()->route()->getName(), Route::current()->parameters()) }}" + "?filter=range&start=" + start.format('YYYY-MM-DD') + "&end=" + start.format('YYYY-MM-DD');
            } else {
                window.location = "{{ route(request()->route()->getName(), Route::current()->parameters()) }}" + "?filter=range&start=" + startDate.format('YYYY-MM-DD') + "&end=" + endDate.format('YYYY-MM-DD');
            }

        });

    })
</script>
@endsection