@extends('../layout/' . $layout)

@section('subhead')
<title>Dashboard - Fiscal System</title>
@endsection

@section('subcontent')
<div class="grid grid-cols-12 ">
    <div class="col-span-12 xxl:col-span-9 grid grid-cols-12 gap-6">
        <!-- BEGIN: General Report -->
        <div class="col-span-12 mt-8">
            <div class="intro-y flex items-center h-10">
                <h2 class="text-lg font-medium truncate mr-5">General Report</h2>
                <a href="" class="ml-auto flex text-theme-1 dark:text-theme-10">
                    <i data-feather="refresh-ccw" class="w-4 h-4 mr-3"></i> Reload Data
                </a>
            </div>

            <div class="col-span-12 intro-y">
                <div class="report-box zoom-in">
                    <div class="box p-5">
                        <div id="chart" style="height: 300px;"></div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-12 gap-6 mt-5">
                <div class="col-span-12 sm:col-span-6 intro-y">
                    <div class="report-box zoom-in">
                        <div class="box p-5">
                            <div class="flex justify-end">
                                <i data-feather="clipboard" class="report-box__icon text-theme-10"></i>
                            </div>
                            <div class="text-3xl font-bold leading-8 mt-6">100</div>
                            <div class="text-base text-gray-600 mt-1">In-Progress</div>
                        </div>
                    </div>
                </div>
                <div class="col-span-12 sm:col-span-6 intro-y">
                    <div class="report-box zoom-in">
                        <div class="box p-5">
                            <div class="flex justify-end">
                                <i data-feather="book-open" class="report-box__icon text-theme-11"></i>
                            </div>
                            <div class="text-3xl font-bold leading-8 mt-6">25</div>
                            <div class="text-base text-gray-600 mt-1">Suspended</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-12 gap-6 mt-5">
                <div class="col-span-12 sm:col-span-6 xl:col-span-3 intro-y">
                    <div class="report-box zoom-in">
                        <div class="box p-5">
                            <div class="flex justify-end">
                                <i data-feather="clipboard" class="report-box__icon text-theme-10"></i>
                            </div>
                            <div class="text-3xl font-bold leading-8 mt-6">100</div>
                            <div class="text-base text-gray-600 mt-1">Budget</div>
                        </div>
                    </div>
                </div>
                <div class="col-span-12 sm:col-span-6 xl:col-span-3 intro-y">
                    <div class="report-box zoom-in">
                        <div class="box p-5">
                            <div class="flex justify-end">
                                <i data-feather="book-open" class="report-box__icon text-theme-11"></i>
                            </div>
                            <div class="text-3xl font-bold leading-8 mt-6">25</div>
                            <div class="text-base text-gray-600 mt-1">Accounting</div>
                        </div>
                    </div>
                </div>
                <div class="col-span-12 sm:col-span-6 xl:col-span-3 intro-y">
                    <div class="report-box zoom-in">
                        <div class="box p-5">
                            <div class="flex justify-end">
                                <i data-feather="tablet" class="report-box__icon text-theme-10"></i>
                            </div>
                            <div class="text-3xl font-bold leading-8 mt-6">25</div>
                            <div class="text-base text-gray-600 mt-1">Treasury</div>
                        </div>
                    </div>
                </div>
                <div class="col-span-12 sm:col-span-6 xl:col-span-3 intro-y">
                    <div class="report-box zoom-in">
                        <div class="box p-5">
                            <div class="flex justify-end">
                                <i data-feather="tablet" class="report-box__icon text-theme-10"></i>
                            </div>
                            <div class="text-3xl font-bold leading-8 mt-6">25</div>
                            <div class="text-base text-gray-600 mt-1">Mayor's Office</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- END: General Report -->
    </div>
</div>


<!-- Todo: move to local -->
<!-- Charting library -->
<script src="https://unpkg.com/echarts/dist/echarts.min.js"></script>
<!-- Chartisan -->
<script src="https://unpkg.com/@chartisan/echarts/dist/chartisan_echarts.js"></script>
<!-- Your application script -->
<script>
  const chart = new Chartisan({
    el: '#chart',
    url: "@chart('general_chart')",
    hooks: new ChartisanHooks()
    .legend()
    .colors()
    .tooltip()
    // .axis(false)
    // .datasets([
    //   { type: 'pie', radius: ['40%', '60%'] },
    //   { type: 'pie', radius: ['10%', '30%'] },
    // ]),
  });
</script>
@endsection
