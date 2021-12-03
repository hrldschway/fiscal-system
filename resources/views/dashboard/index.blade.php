@extends('../layout/' . $layout)

@section('subhead')
<title>Dashboard - Fiscal System</title>
@endsection

@section('subcontent')
<div class="grid grid-cols-12 ">
    <div class="col-span-12 xxl:col-span-12 grid grid-cols-12 gap-6">
        <!-- BEGIN: General Report -->
        <div class="col-span-12 mt-8">
            <div class="intro-y flex items-center h-10">
                <h2 class="text-lg font-medium truncate mr-5">Budget Quick Action</h2>
            </div>

			<div class="grid grid-cols-12 gap-6 mt-5">
                <div class="col-span-12 sm:col-span-4 intro-y">
                    <div class="report-box zoom-in">
                        <div class="box p-5">
							<a href="{{ route('allotmentReleaseOrders.index') }}">
								<div class="flex justify-end">
									<svg class="report-box__icon text-green-500" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
										<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5" />
									</svg>
								</div>
								<div class="text-3xl font-bold leading-8 mt-6">{{ $totalAllotmentReleaseOrderItemUnapproved }}</div>
								<div class="text-base text-gray-800 mt-1">Number of Allotment Release Order for approval</div>
							</a>
                        </div>
                    </div>
                </div>
            </div>

		</div>
	</div>
</div>
<div class="grid grid-cols-12 ">
    <div class="col-span-12 xxl:col-span-12 grid grid-cols-12 gap-6">
        <!-- BEGIN: General Report -->
        <div class="col-span-12 mt-8">
            <div class="intro-y flex items-center h-10">
                <h2 class="text-lg font-medium truncate mr-5">General Report</h2>
            </div>

            <div class="grid grid-cols-12 gap-6 mt-5">
                <div class="col-span-12 sm:col-span-4 intro-y">
                    <div class="report-box zoom-in">
                        <div class="box p-5">
                            <div class="flex justify-end">
                                <i data-feather="play" class="report-box__icon text-theme-10"></i>
                            </div>
                            <div class="text-3xl font-bold leading-8 mt-6">{{ $cardsInProgressCount }}</div>
                            <div class="text-base text-gray-800 mt-1">In-Progress Cards</div>
                        </div>
                    </div>
                </div>
                <div class="col-span-12 sm:col-span-4 intro-y">
                    <div class="report-box zoom-in">
                        <div class="box p-5">
                            <div class="flex justify-end">
                                <i data-feather="alert-triangle" class="report-box__icon text-theme-11"></i>
                            </div>
                            <div class="text-3xl font-bold leading-8 mt-6">{{ $cardsSuspendedCount }}</div>
                            <div class="text-base text-gray-800 mt-1">Suspended Cards</div>
                        </div>
                    </div>
                </div>
                <div class="col-span-12 sm:col-span-4 intro-y">
                    <div class="report-box zoom-in">
                        <div class="box p-5">
                            <div class="flex justify-end">
                                <i data-feather="award" class="report-box__icon text-green-500"></i>
                            </div>
                            <div class="text-3xl font-bold leading-8 mt-6">{{ $cardsApprovedCount }}</div>
                            <div class="text-base text-gray-800 mt-1">Approved Cards</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-12 gap-6 mt-5">
                <div class="col-span-12 sm:col-span-6 xl:col-span-4 intro-y">
                    <div class="report-box zoom-in">
                        <div class="box p-5">
                            <div class="flex justify-end">
                                <i data-feather="file-text" class="report-box__icon text-theme-10"></i>
                            </div>
                            <div class="text-3xl font-bold leading-8 mt-6">
                                @if ($budget)
                                    <?php $totalDepartmentCards = 0; // Todo: to improve, count via relationship? ?>
                                    @foreach($budget->tasks as $task)
                                        <?php $totalDepartmentCards += $task->cards->count() ?>
                                    @endforeach
                                    {{ $totalDepartmentCards }}
                                @endif
                            </div>
                            <div class="text-base text-gray-800 mt-1">Cards in Budget</div>
                        </div>
                    </div>
                </div>
                <div class="col-span-12 sm:col-span-6 xl:col-span-4 intro-y">
                    <div class="report-box zoom-in">
                        <div class="box p-5">
                            <div class="flex justify-end">
                                <i data-feather="file-text" class="report-box__icon text-theme-11"></i>
                            </div>
                            <div class="text-3xl font-bold leading-8 mt-6">
                                @if ($accounting)
                                    <?php $totalDepartmentCards = 0; // Todo: to improve, count via relationship? ?>
                                    @foreach($accounting->tasks as $task)
                                        <?php $totalDepartmentCards += $task->cards->count() ?>
                                    @endforeach
                                    {{ $totalDepartmentCards }}
                                @endif
                            </div>
                            <div class="text-base text-gray-800 mt-1">Cards in Accounting</div>
                        </div>
                    </div>
                </div>
                <div class="col-span-12 sm:col-span-6 xl:col-span-4 intro-y">
                    <div class="report-box zoom-in">
                        <div class="box p-5">
                            <div class="flex justify-end">
                                <i data-feather="file-text" class="report-box__icon text-theme-12"></i>
                            </div>
                            <div class="text-3xl font-bold leading-8 mt-6">
                                @if ($treasury)
                                    <?php $totalDepartmentCards = 0; // Todo: to improve, count via relationship? ?>
                                    @foreach($treasury->tasks as $task)
                                        <?php $totalDepartmentCards += $task->cards->count() ?>
                                    @endforeach
                                    {{ $totalDepartmentCards }}
                                @endif
                            </div>
                            <div class="text-base text-gray-800 mt-1">Cards in Treasury</div>
                        </div>
                    </div>
                </div>
                {{-- <div class="col-span-12 sm:col-span-6 xl:col-span-3 intro-y">
                    <div class="report-box zoom-in">
                        <div class="box p-5">
                            <div class="flex justify-end">
                                <i data-feather="file-text" class="report-box__icon text-theme-13"></i>
                            </div>
                            <div class="text-3xl font-bold leading-8 mt-6">
                                @if ($mayorsOffice)
                                    <?php $totalDepartmentCards = 0; // Todo: to improve, count via relationship? ?>
                                    @foreach($mayorsOffice->tasks as $task)
                                        <?php $totalDepartmentCards += $task->cards->count() ?>
                                    @endforeach
                                    {{ $totalDepartmentCards }}
                                @endif
                            </div>
                            <div class="text-base text-gray-800 mt-1">Cards in Mayor's Office</div>
                        </div>
                    </div>
                </div> --}}
            </div>

            <div class="w-full intro-y mt-10 flex gap-6">
                <div class="report-box zoom-in w-1/2">
                    <div class="col-span-12 box p-5">
                        <div id="general_chart" style="height: 350px;"></div>
                    </div>
                </div>
                <div class="flex flex-col w-1/2 gap-6">
                    <div class="report-box zoom-in">
                        <div class="box p-5">
                            <div class="text-3xl font-bold leading-8 mt-6">
                                @money($inProgressTotalAmount ?? 0, 'PHP')
                            </div>
                            <div class="text-base text-gray-800 mt-1">In-Progress Total Amount</div>
                        </div>
                    </div>
                    <div class="report-box zoom-in">
                        <div class="box p-5">
                            <div class="text-3xl font-bold leading-8 mt-6">
                                @money($suspendedTotalAmount ?? 0, 'PHP')
                            </div>
                            <div class="text-base text-gray-800 mt-1">Suspended Total Amount</div>
                        </div>
                    </div>
                    <div class="report-box zoom-in">
                        <div class="box p-5">
                            <div class="text-3xl font-bold leading-8 mt-6">
                                @money($approvedTotalAmount ?? 0, 'PHP')
                            </div>
                            <div class="text-base text-gray-800 mt-1">Approved Total Amount</div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <!-- END: General Report -->
    </div>
</div>
@endsection


@section('script')

<script type="text/javascript" src="<?php echo asset('dist/js/charts/echarts.min.js'); ?>"></script>
<script type="text/javascript" src="<?php echo asset('dist/js/charts/chartisan_echarts.js'); ?>"></script>

<script>
    const chart = new Chartisan({
        el: '#general_chart',
        url: "@chart('general_chart')",
        hooks: new ChartisanHooks()
        .legend()
        .colors()
        .datasets([
            { type: 'pie' }
        ])
        .axis(false)
        .tooltip()
    });
</script>

@endsection
