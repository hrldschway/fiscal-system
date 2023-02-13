<div class="grid grid-cols-16 gap-6">
    <div class="col-span-12 overflow-x-auto">
        <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center mt-8 justify-between">
            <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center">
                <div wire:ignore class="flex justify-end items-center w-full">
                    <select id="responsibility_center_type_id" class="input rounded-l-md w-full box border h-10"
                        name="responsibility_center_type_id"></select>
                    <span class="rounded-r-md text-gray bg-theme-8 shadow-md mr-6 whitespace-no-wrap"
                        style="padding: 9px">
                        Responsibility Center Type
                    </span>
                </div>

                <div wire:ignore class="flex justify-end items-center w-full">
                    <select id="fund_account_id" class="input rounded-l-md w-full box border h-10"
                        name="fund_account_id"></select>
                    <span class="rounded-r-md text-gray bg-theme-8 shadow-md mr-6 whitespace-no-wrap"
                        style="padding: 9px">
                        Fund Account
                    </span>
                </div>
            </div>

            <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center">
                <div class="flex items-center">
                    <label class="text-small text-gray-800 pt-1">Date of Issue</label>
                    <input wire:model="dateOfIssue" id="date_of_issue" type="date" class="input w-full border"
                        name="date_of_issue">
                    <div class="dropdown">
                        <button class="dropdown-toggle button text-white bg-theme-1 shadow-md" aria-expanded="false">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>

                        <div class="dropdown-box" style="width: 250px;">
                            <div class="dropdown-menu__content box dark:bg-dark-1 p-2">
                                <a href="{{ route('signatories.index') }}" target="_blank"
                                    class="flex items-center block p-2 transition duration-300 ease-in-out bg-white dark:bg-dark-1 hover:bg-gray-200 dark:hover:bg-dark-2 rounded-md">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                    </svg> Signatory
                                </a>

                                <a href="{{ route('documentHistories.index', $reportType) }}" target="_blank"
                                    class="flex items-center block p-2 transition duration-300 ease-in-out bg-white dark:bg-dark-1 hover:bg-gray-200 dark:hover:bg-dark-2 rounded-md">
                                    <svg xmlns="http://www.w3.org/2000/svg" stroke="currentColor" fill="none"
                                        class="h-6 w-6 pt-1" viewBox="0 0 24 24" stroke-width="1">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8zM1.173 8a13.133 13.133 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.133 13.133 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5c-2.12 0-3.879-1.168-5.168-2.457A13.134 13.134 0 0 1 1.172 8z">
                                        </path>
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5zM4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0z">
                                        </path>
                                    </svg>View Requested Reports
                                </a>

                                @can('print_saaob_report')
                                    <a wire:click="printReport()"
                                        class="flex items-center block p-2 transition duration-300 ease-in-out bg-white dark:bg-dark-1
                                    hover:bg-gray-200 dark:hover:bg-dark-2 rounded-md cursor-pointer"
                                        target="_blank">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                        </svg> Print
                                    </a>
                                @endcan

                                @can('print_saaob_report')
                                    <a href="{{ route('reports.saaob.lumpSumExcel', [
                                        'responsibilityCenterTypeId' => $responsibilityCenterTypeId,
                                        'fundAccountId' => $fundAccountId,
                                        'startDate' => $startDate,
                                        'endDate' => $endDate,
                                    ]) }}"
                                        class="flex items-center block p-2 transition duration-300 ease-in-out bg-white
                                        dark:bg-dark-1 hover:bg-gray-200 dark:hover:bg-dark-2 rounded-md cursor-pointer">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m6.75 12l-3-3m0 0l-3 3m3-3v6m-1.5-15H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                                        </svg> Excel Export
                                    </a>
                                @endcan
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-span-12">
            <div class="intro-y mt-3 flex justify-end">
                <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center justify-end">
                    <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center">
                        <div class="flex justify-start items-center w-full">
                            <input wire:ignore id="dateRange" type="text"
                                class="input w-full h-10 form-control w-56 block mx-auto">
                            <span class="rounded-r-md text-white bg-theme-1 shadow-md whitespace-no-wrap"
                                style=" padding: 9px">
                                Date Range
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-span-12">
            <div class="intro-y mt-8 sm:mt-0 flex justify-center">
                <div wire:loading wire:target="printReport">
                    <div class="col-span-12">
                        <div class="flex items-center justify-center space-x-2 animate-pulse">
                            <div class="w-8 h-8 bg-blue-400 rounded-full"></div>
                            <div class="w-8 h-8 bg-blue-400 rounded-full"></div>
                            <div class="w-8 h-8 bg-blue-400 rounded-full"></div>
                            <div class="w-8 h-8 bg-blue-400 rounded-full"></div>
                            <div class="w-8 h-8 bg-blue-400 rounded-full"></div>
                            <div class="w-8 h-8 bg-blue-400 rounded-full"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div wire:loading.remove>
            <div class="col-span-12 overflow-x-auto">
                <div class="intro-y mt-8 sm:mt-0">
                    <table class="table table-report sm:mt-2">
                        <thead>
                            <tr>
                                <th class="text-left" style="width: 16%">
                                    FUNCTION / PROGRAM PROJECT / ACTIVITY
                                </th>
                                <th class="text-center" style="width: 14%">
                                    ACCOUNT CODE
                                </th>
                                <th class="text-center" style="width: 14%">
                                    APPROPRIATION
                                </th>
                                <th class="text-center" style="width: 14%">
                                    ALLOTMENT
                                </th>
                                <th class="text-center" style="width: 14%">
                                    OBLIGATIONS
                                </th>
                                <th class="text-center" style="width: 14%">
                                    APPROPRIATION BALANCE
                                </th>
                                <th class="text-center" style="width: 14%">
                                    ALLOTMENT BALANCE
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($responsibilityCenterTypes->isNotEmpty())
                                @foreach ($responsibilityCenterTypes as $responsibilityCenterType)
                                    <tr>
                                        <td class="text-left">
                                            <div class="grid grid-flow-row auto-rows-max">
                                                <div class="font-bold uppercase">
                                                    {{ object_get($responsibilityCenterType, 'name') }}
                                                </div>
                                            </div>
                                        </td>
                                        <td colspan="6">&nbsp;</td>
                                    </tr>

                                    @foreach ($responsibilityCenterType->responsibilityCenters as $responsibilityCenter => $allotmentClasses)
                                        <tr>
                                            <td class="text-left">
                                                <div class="grid grid-flow-row auto-rows-max">
                                                    <div class="font-bold">
                                                        {{ strtok($responsibilityCenter, ':') }}
                                                    </div>
                                                    <div>
                                                        {{ substr(strrchr($responsibilityCenter, ':'), 1) }}
                                                    </div>
                                                </div>
                                            </td>
                                            <td colspan="6"></td>
                                        </tr>

                                        @foreach ($allotmentClasses as $allotmentClass => $chartOfAccounts)
                                            @if ($loop->last)
                                                <tr>
                                                    <td class="text-left w-1/2 whitespace-no-wrap">
                                                        <div class="grid grid-flow-row auto-rows-max">
                                                            @foreach ($chartOfAccounts as $chartOfAccount)
                                                                <div class="font-bold">
                                                                    {{ object_get($chartOfAccount, 'chart_of_account_name', null) }}
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    </td>
                                                    <td></td>
                                                    <td class="text-right whitespace-no-wrap">
                                                        <div class="grid grid-flow-row auto-rows-max">
                                                            @foreach ($chartOfAccounts as $chartOfAccount)
                                                                <div class="font-bold">
                                                                    @money($chartOfAccount->appropriation ?? 0, 'PHP')
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    </td>
                                                    <td class="text-right whitespace-no-wrap">
                                                        <div class="grid grid-flow-row auto-rows-max">
                                                            @foreach ($chartOfAccounts as $chartOfAccount)
                                                                <div class="font-bold">
                                                                    @money($chartOfAccount->allotment ?? 0, 'PHP')
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    </td>
                                                    <td class="text-right whitespace-no-wrap">
                                                        <div class="grid grid-flow-row auto-rows-max">
                                                            @foreach ($chartOfAccounts as $chartOfAccount)
                                                                <div class="font-bold">
                                                                    @money($chartOfAccount->obligation ?? 0, 'PHP')
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    </td>
                                                    <td class="text-right whitespace-no-wrap">
                                                        <div class="grid grid-flow-row auto-rows-max">
                                                            @foreach ($chartOfAccounts as $chartOfAccount)
                                                                <div class="font-bold">
                                                                    @money($chartOfAccount->appropriation_balance ?? 0, 'PHP')
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    </td>
                                                    <td class="text-right whitespace-no-wrap">
                                                        <div class="grid grid-flow-row auto-rows-max">
                                                            @foreach ($chartOfAccounts as $chartOfAccount)
                                                                <div class="font-bold">
                                                                    @money($chartOfAccount->allotment_balance ?? 0, 'PHP')
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    </td>
                                                </tr>
                                            @else
                                                <tr>
                                                    <td class="text-left w-1/2 whitespace-no-wrap">
                                                        <div class="grid grid-flow-row auto-rows-max">
                                                            <div class="font-bold italic uppercase">
                                                                {{ $allotmentClass }}
                                                            </div>
                                                            @foreach ($chartOfAccounts as $chartOfAccount)
                                                                <div>
                                                                    {{ object_get($chartOfAccount, 'chart_of_account_name', null) }}
                                                                </div>
                                                            @endforeach
                                                            <div class="italic uppercase font-bold">
                                                                {{ $allotmentClass }}
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="text-center whitespace-no-wrap">
                                                        <div class="grid grid-flow-row auto-rows-max">
                                                            <div>&nbsp;</div>
                                                            @foreach ($chartOfAccounts as $chartOfAccount)
                                                                <div class="whitespace-no-wrap">
                                                                    {{ object_get($chartOfAccount, 'chart_of_account_code', null) }}
                                                                </div>
                                                            @endforeach
                                                            <div class="grid grid-flow-row auto-rows-max">
                                                                &nbsp;
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="text-right whitespace-no-wrap">
                                                        <div class="grid grid-flow-row auto-rows-max">
                                                            <div>&nbsp;</div>
                                                            @foreach ($chartOfAccounts as $chartOfAccount)
                                                                <div>
                                                                    @money($chartOfAccount->appropriation ?? 0, 'PHP')
                                                                </div>
                                                            @endforeach
                                                            <div class="grid grid-flow-row auto-rows-max font-bold">
                                                                @money($chartOfAccounts->sum('appropriation') ?? 0, 'PHP')
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="text-right whitespace-no-wrap">
                                                        <div class="grid grid-flow-row auto-rows-max">
                                                            <div>&nbsp;</div>
                                                            @foreach ($chartOfAccounts as $chartOfAccount)
                                                                <div>
                                                                    @money($chartOfAccount->allotment ?? 0, 'PHP')
                                                                </div>
                                                            @endforeach
                                                            <div class="grid grid-flow-row auto-rows-max font-bold">
                                                                @money($chartOfAccounts->sum('allotment') ?? 0, 'PHP')
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="text-right whitespace-no-wrap">
                                                        <div class="grid grid-flow-row auto-rows-max">
                                                            <div>&nbsp;</div>
                                                            @foreach ($chartOfAccounts as $chartOfAccount)
                                                                <div>
                                                                    @money($chartOfAccount->obligation ?? 0, 'PHP')
                                                                </div>
                                                            @endforeach
                                                            <div class="grid grid-flow-row auto-rows-max font-bold">
                                                                @money($chartOfAccounts->sum('obligation') ?? 0, 'PHP')
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="text-right whitespace-no-wrap">
                                                        <div class="grid grid-flow-row auto-rows-max">
                                                            <div>&nbsp;</div>
                                                            @foreach ($chartOfAccounts as $chartOfAccount)
                                                                <div>
                                                                    @money($chartOfAccount->appropriation_balance ?? 0, 'PHP')
                                                                </div>
                                                            @endforeach
                                                            <div class="grid grid-flow-row auto-rows-max font-bold">
                                                                @money($chartOfAccounts->sum('appropriation_balance') ?? 0, 'PHP')
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="text-right whitespace-no-wrap">
                                                        <div class="grid grid-flow-row auto-rows-max">
                                                            <div>&nbsp;</div>
                                                            @foreach ($chartOfAccounts as $chartOfAccount)
                                                                <div>
                                                                    @money($chartOfAccount->allotment_balance ?? 0, 'PHP')
                                                                </div>
                                                            @endforeach
                                                            <div class="grid grid-flow-row auto-rows-max font-bold">
                                                                @money($chartOfAccounts->sum('allotment_balance'), 'PHP')
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endif
                                        @endforeach
                                    @endforeach

                                    <tr>
                                        <td class="text-left">
                                            <div class="grid grid-flow-row auto-rows-max">
                                                <div class="font-bold uppercase">
                                                    TOTAL {{ object_get($responsibilityCenterType, 'name') }}
                                                </div>
                                            </div>
                                        </td>
                                        <td></td>
                                        <td class="text-right">
                                            <div class="font-bold">
                                                @money($responsibilityCenterType->appropriation ?? 0, 'PHP')
                                            </div>
                                        </td>
                                        <td class="text-right">
                                            <div class="font-bold">
                                                @money($responsibilityCenterType->allotment ?? 0, 'PHP')
                                            </div>
                                        </td>
                                        <td class="text-right">
                                            <div class="font-bold">
                                                @money($responsibilityCenterType->obligation ?? 0, 'PHP')
                                            </div>
                                        </td>
                                        <td class="text-right">
                                            <div class="font-bold">
                                                @money($responsibilityCenterType->appropriation_balance ?? 0, 'PHP')
                                            </div>
                                        </td>
                                        <td class="text-right">
                                            <div class="font-bold">
                                                @money($responsibilityCenterType->allotment_balance ?? 0, 'PHP')
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach

                                @if ($responsibilityCenterTypes->hasPages())
                                    <tr>
                                        <td colspan="7">
                                            <div class="content-center">
                                                {{ $responsibilityCenterTypes->links() }}
                                            </div>
                                        </td>
                                    </tr>
                                @endif
                            @else
                                <tr>
                                    <td class="text-center" colspan="7">
                                        <div class="my-4">
                                            <img class="mx-auto w-1/4"
                                                src="{{ asset('dist/images/empty-states/chart-of-account.png') }}">
                                            <div class="mx-auto">
                                                @if ($selectedResponsibilityCenterType || $selectedFundAccount)
                                                    <div class="block text-base text-center truncate mt-3">
                                                        No Lump Sum Report Found For
                                                    </div>
                                                    <div class="block text-sm text-center truncate mt-3">
                                                        @if ($selectedResponsibilityCenterType)
                                                            {{ $responsibilityCenterTypeText }}
                                                        @elseif($selectedFundAccount)
                                                            {{ $fundAccountText }}
                                                        @endif
                                                    </div>
                                                @else
                                                    <div class="block text-base text-center truncate mt-3">
                                                        No Lump Sum Report
                                                    </div>
                                                    <div class="block text-sm text-center truncate mt-3">
                                                        There is no lump sum report available.
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div wire:loading.block>
            <div
                class="w-full block p-6 bg-white rounded-lg border border-gray-200 shadow-md hover:bg-gray-100 dark:bg-gray-800 dark:border-gray-700 dark:hover:bg-gray-700">
                <div class="overflow-x-auto">
                    <img class="mx-auto w-1/6" src="{{ asset('dist/images/empty-states/chart-of-account.png') }}">
                    <div class="mx-auto">
                        <div class="block text-3xl text-center truncate mt-3">
                            Loading SAAOB Lump Sum
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            renderResponsibilityCenterTypeSelect();
            renderFundAccountSelect();
            renderDateRangeInput();

            $('#responsibility_center_type_id').on('change', function(e) {
                @this.set('responsibilityCenterTypeId', e.target.value);
            });

            $('#fund_account_id').on('change', function(e) {
                @this.set('fundAccountId', e.target.value);
            });

            window.addEventListener('show-created-document', event => {
                const documentURL = event.detail.documentURL;
                if (documentURL) {
                    window.open(documentURL, "_blank");
                }
            });
        });

        function renderResponsibilityCenterTypeSelect() {
            $('#responsibility_center_type_id').select2({
                placeholder: 'Select a responsibility center type.',
                width: "200px",
                ajax: {
                    url: "{{ route('reports.responsibilityCenterTypes') }}",
                    data: function(params) {
                        var query = {
                            search: params.term,
                            page: params.page || 1
                        }

                        return query;
                    },
                    processResults: function(data) {
                        return {
                            results: data.results,
                            pagination: {
                                more: data.hasMorePages,
                            },
                        };
                    }
                },
            });

            var $newOption = $("<option selected='selected'></option>")
                .val("{{ $responsibilityCenterTypeId }}")
                .text(@this.responsibilityCenterTypeText);
            $("#responsibility_center_type_id").append($newOption).trigger('change');
        }

        function renderFundAccountSelect() {
            $('#fund_account_id').select2({
                placeholder: 'Select a fund account.',
                width: '200px',
                ajax: {
                    url: "{{ route('reports.accounting.fundAccounts') }}",
                    data: function(params) {
                        var query = {
                            search: params.term,
                            page: params.page || 1
                        }
                        return query;
                    },
                    processResults: function(data) {
                        return {
                            results: data.results,
                            pagination: {
                                more: data.hasMorePages,
                            },
                        };
                    }
                }
            });

            var $newOption = $("<option selected='selected'></option>")
                .val(@this.fundAccountId)
                .text(@this.fundAccountText);
            $("#fund_account_id").append($newOption).trigger('change');
        }

        function renderDateRangeInput() {
            const dateRange = $('#dateRange');
            let options = {
                autoApply: true,
                startDate: new Date(@this.startDate),
                endDate: new Date(@this.endDate),
                minDate: new Date(@this.selectedYear, 0, 1),
                maxDate: new Date(@this.selectedYear, 11, 31),
                singleMode: false,
                numberOfColumns: 2,
                numberOfMonths: 2,
                showWeekNumbers: true,
                format: 'MMMM DD, YYYY',
                dropdowns: {
                    minYear: @this.selectedYear,
                    maxYear: @this.selectedYear,
                    months: true,
                },
                onSelect: function(startDate, endDate) {
                    @this.setDateRange(startDate, endDate);
                }
            }
            const dateRangePicker = new Litepicker({
                element: document.getElementById('dateRange'),
                ...options,
            });
        }
    </script>
@endpush
