<div class="grid grid-cols-16 gap-6">
    <div class="col-span-12 xxl:col-span-12 grid grid-cols-12 gap-6">
        <div class="col-span-12 xxl:col-span-12 grid grid-cols-12 gap-6">
            <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center mt-8 justify-between">
                <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center">
                    <div wire:ignore class="flex justify-end items-center w-full">
                        <select id="responsibilityCenterId" class="input rounded-l-md box border h-10"
                            name="responsibility_center_id"></select>
                        <span class="rounded-r-md text-gray bg-theme-8 shadow-md mr-1 whitespace-no-wrap"
                            style="padding: 9px">
                            Responsibility Center
                        </span>
                    </div>
                    <div wire:ignore class="flex justify-end items-center w-full">
                        <select class="input rounded-l-md w-full box border h-10" id="allotmentClassId"
                            name="allotment_class_id">
                            <option value="">All</option>
                        </select>
                        <span class="rounded-r-md text-gray bg-theme-8 shadow-md whitespace-no-wrap"
                            style=" padding: 9px">
                            Allotment Class
                        </span>
                    </div>
                </div>

                <div class="intro-y flex flex-wrap sm:flex-no-wrap items-center justify-end">
                    <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center">
                        <div class="flex justify-start items-center w-full">
                            <input wire:ignore id="dateRange" type="text"
                                class="input w-full h-10 form-control w-56 block mx-auto">
                            <button wire:click="setDateRange"
                                class="rounded-r-md text-white bg-theme-1 shadow-md whitespace-no-wrap"
                                style=" padding: 9px">
                                Apply Period Covered
                            </button>
                        </div>
                    </div>
                    
                    <div class="dropdown ml-2">
                        <button class="dropdown-toggle button text-white bg-theme-1 shadow-md" aria-expanded="false">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>

                        <div class="dropdown-box">
                            <div class="dropdown-menu__content box dark:bg-dark-1 p-2">
                                <a href="{{ route('signatories.index') }}" target="_blank"
                                class="flex items-center block p-2 transition duration-300 ease-in-out bg-white dark:bg-dark-1 hover:bg-gray-200 dark:hover:bg-dark-2 rounded-md">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" 
                                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                    </svg> Signatory
                                </a>

                                @if ($responsibilityCenter)
                                    <a href="{{ route('reports.print.allotmentRelease', [
                                            'responsibilityCenter' => $responsibilityCenter, 
                                            'allotmentClassId' => $allotmentClassId,
                                            'startDate' => $startDate,
                                            'endDate' => $endDate
                                        ]) }}"
                                        class="flex items-center block p-2 transition duration-300 ease-in-out bg-white dark:bg-dark-1 hover:bg-gray-200 dark:hover:bg-dark-2 rounded-md" target="_blank">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1"fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                        </svg> Print
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- @if ($responsibilityCenter)
                        <a href="{{ route('reports.print.allotmentRelease', ['responsibilityCenter' => $responsibilityCenter, 
                            'allotmentClassId' => $allotmentClassId, 'startDate' => $startDate, 'endDate' => $endDate]) }}" target="_blank"
                            class="items-center hidden px-4 py-2 space-x-3 text-gray-600 transition-colors duration-200 ml-6
                        transform border rounded-lg lg:flex dark:text-gray-200 dark:border-gray-200 hover:bg-gray-100 
                        dark:hover:bg-gray-700 focus:outline-none">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" class="feather feather-printer w-4 h-4 mr-2">
                                <polyline points="6 9 6 2 18 2 18 9"></polyline>
                                <path
                                    d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2">
                                </path>
                                <rect x="6" y="14" width="12" height="8"></rect>
                            </svg>
                            Print
                        </a>
                    @endif --}}
                </div>
            </div>
            
            <div class="col-span-12 overflow-x-auto mt-6">
                <div class="intro-y mt-8 sm:mt-0">
                    <div class="col-span-12 mt-6">
                        <div class="intro-y overflow-auto lg:overflow-visible mt-8 sm:mt-0">
                            @if ($responsibilityCenter)
                                <table class="table table-report sm:mt-2">
                                    <thead>
                                        <tr>
                                            <th class="text-left">
                                                DATED
                                            </th>
                                            <th class="text-center">
                                                REFERENCE NO.
                                            </th>
                                            <th class="text-center">
                                                SOURCE
                                            </th>
                                            <th class="text-center">
                                                AMOUNT
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="text-left">
                                                <div class="grid grid-flow-row auto-rows-max">
                                                    <div class="font-bold">
                                                        {{ Str::upper(object_get($responsibilityCenter->responsibilityCenterType, 'name', null)) }}
                                                    </div>
                                                    <div class="font-bold">
                                                        {{ $responsibilityCenter->code }}
                                                    </div>
                                                    <div>
                                                        {{ $responsibilityCenter->title }}
                                                    </div>
                                                </div>
                                            </td>
                                            <td colspan="3"></td>
                                        </tr>
                                        @foreach ($allotmentClasses as $allotmentClassKey => $chartOfAccounts)
                                            @php $allotmentClass = App\Models\AllotmentClass::find($allotmentClassKey) @endphp
                                            <tr>
                                                <td class="text-left">
                                                    <div class="grid grid-flow-row auto-rows-max">
                                                        <div class="font-bold italic">
                                                            {{ Str::upper($allotmentClass->class) }}
                                                        </div>
                                                        @foreach ($chartOfAccounts as $chartOfAccount)
                                                            <div class="ml-4">{{ $chartOfAccount->name }}
                                                            </div>
                                                            @php
                                                                $allotmentReleaseOrderItems = $chartOfAccount
                                                                    ->allotmentReleaseOrderItems()
                                                                    ->whereHas('allotmentReleaseOrder', function ($query) use ($startDate, $endDate) {
                                                                        $query->whereBetween('date_of_issue', [$startDate, $endDate]);
                                                                    })
                                                                    ->get();
                                                            @endphp
                                                            @foreach ($allotmentReleaseOrderItems as $allotmentReleaseOrderItem)
                                                                <div class="ml-8">
                                                                    {{ $allotmentReleaseOrderItem->allotmentReleaseOrder->date_of_issue }}
                                                                </div>
                                                            @endforeach
                                                            <div>&nbsp;</div>
                                                        @endforeach
                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    <div class="grid grid-flow-row auto-rows-max">
                                                        <div>&nbsp;</div>
                                                        @foreach ($chartOfAccounts as $chartOfAccount)
                                                            <div class="ml-4">&nbsp;</div>
                                                            @php
                                                                $allotmentReleaseOrderItems = $chartOfAccount
                                                                    ->allotmentReleaseOrderItems()
                                                                    ->whereHas('allotmentReleaseOrder', function ($query) use ($startDate, $endDate) {
                                                                        $query->whereBetween('date_of_issue', [$startDate, $endDate]);
                                                                    })
                                                                    ->get();
                                                            @endphp
                                                            @foreach ($allotmentReleaseOrderItems as $allotmentReleaseOrderItem)
                                                                <div>
                                                                    {{ object_get($allotmentReleaseOrderItem, 'reference_no', 'Reference No.') }}
                                                                </div>
                                                            @endforeach
                                                            <div>&nbsp;</div>
                                                        @endforeach
                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    <div class="grid grid-flow-row auto-rows-max">
                                                        <div>&nbsp;</div>
                                                        @foreach ($chartOfAccounts as $chartOfAccount)
                                                            <div class="ml-4">&nbsp;</div>
                                                            @php
                                                                $allotmentReleaseOrderItems = $chartOfAccount
                                                                    ->allotmentReleaseOrderItems()
                                                                    ->whereHas('allotmentReleaseOrder', function ($query) use ($startDate, $endDate) {
                                                                        $query->whereBetween('date_of_issue', [$startDate, $endDate]);
                                                                    })
                                                                    ->get();
                                                            @endphp
                                                            @foreach ($allotmentReleaseOrderItems as $allotmentReleaseOrderItem)
                                                                <div>
                                                                    {{ Str::title(Str::snake(class_basename($allotmentReleaseOrderItem->allotmentReleaseOrder), ' ')) }}
                                                                </div>
                                                            @endforeach
                                                            <div>&nbsp;</div>
                                                        @endforeach
                                                    </div>
                                                </td>
                                                <td class="text-right">
                                                    <div class="grid grid-flow-row auto-rows-max">
                                                        <div>&nbsp;</div>
                                                        @foreach ($chartOfAccounts as $chartOfAccount)
                                                            <div class="ml-4">&nbsp;</div>
                                                            @php
                                                                $allotmentReleaseOrderItems = $chartOfAccount
                                                                    ->allotmentReleaseOrderItems()
                                                                    ->whereHas('allotmentReleaseOrder', function ($query) use ($startDate, $endDate) {
                                                                        $query->whereBetween('date_of_issue', [$startDate, $endDate]);
                                                                    })
                                                                    ->get();
                                                            @endphp
                                                            @foreach ($allotmentReleaseOrderItems as $allotmentReleaseOrderItem)
                                                                <div>
                                                                    ₱{{ number_format($allotmentReleaseOrderItem->total_release, 2) }}
                                                                </div>
                                                            @endforeach
                                                            <div>
                                                                Total {{ $chartOfAccount->code }}:
                                                                ₱{{ number_format($allotmentReleaseOrderItems->sum('total_release'), 2) }}
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @endif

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
            renderResponsibilityCenterSelect();
            renderAllotmentClassSelect();
            renderDateRangeInput();

            $('#responsibilityCenterId').on('change', function(e) {
                @this.set('responsibilityCenterId', e.target.value);
            });

            $('#allotmentClassId').on('change', function(e) {
                @this.set('allotmentClassId', e.target.value);
            });

            window.addEventListener('set-date-range', event => {
                @this.set('dateRange', $('#dateRange').val());
                @this.getDateRange();
                console.log($('#dateRange').val());
            })
        });

        function renderResponsibilityCenterSelect() {
            $('#responsibilityCenterId').select2({
                placeholder: 'Select a responsibility center.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('reports.responsibilityCentersWithAro') }}",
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
        }

        function renderAllotmentClassSelect() {
            $('#allotmentClassId').select2({
                width: '170px',
                dropdownAutoWidth: true,
                ajax: {
                    url: "{{ route('reports.allotmentClasses') }}",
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
        }

        function renderDateRangeInput() {
            const dateRange = $('#dateRange');
            let options = {
                autoApply: true,
                startDate: new Date(@this.selectedYear, 0, 1),
                endDate: new Date(@this.selectedYear, 11, 31),
                minDate: new Date(@this.selectedYear, 0, 1),
                maxDate: new Date(@this.selectedYear, 11, 31),
                singleMode: false,
                numberOfColumns: 2,
                numberOfMonths: 2,
                showWeekNumbers: true,
                format: 'D MMM, YYYY',
                dropdowns: {
                    minYear: @this.selectedYear,
                    maxYear: @this.selectedYear,
                    months: true,
                },
            }

            const dateRangePicker = new Litepicker({
                element: document.getElementById('dateRange'),
                ...options,
            });
        }
    </script>
@endpush
