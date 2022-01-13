<div class="grid grid-cols-16 gap-6">
    <div class="col-span-12 grid grid-cols-12 gap-6">
        <div class="col-span-12 grid grid-cols-12 gap-6">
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

                @can('print_saaob_report')
                    <div class="intro-y mt-8 sm:mt-0 flex justify-end">
                        <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center justify-end mr-3">
                            <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center">
                                <div class="flex justify-start items-center w-full">
                                    <input wire:ignore id="dateRange" type="text"
                                        class="input w-full h-10 form-control w-56 block mx-auto">
                                    <button wire:click="setDateRange"
                                        class="rounded-r-md text-white bg-theme-1 shadow-md whitespace-no-wrap"
                                        style=" padding: 9px">
                                        Apply Date Range
                                    </button>
                                </div>
                            </div>
                        </div>

                        <a href="{{ route('reports.print.lumpSum') }}" target="_blank"
                            class="items-center hidden px-4 py-2 space-x-3 text-gray-600 transition-colors duration-200 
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
                    </div>
                @endcan
            </div>
            
            <div class="col-span-12 overflow-x-auto">
                <div class="intro-y mt-8 sm:mt-0">
                    <table class="table table-report sm:mt-2">
                        <thead>
                            <tr>
                                <th class="text-left">
                                    FUNCTION / PROGRAM PROJECT / ACTIVITY
                                </th>
                                <th class="text-center">
                                    ACCOUNT CODE
                                </th>
                                <th class="text-center">
                                    APPROPRIATION
                                </th>
                                <th class="text-center">
                                    ALLOTMENT
                                </th>
                                <th class="text-center">
                                    OBLIGATIONS
                                </th>
                                <th class="text-center">
                                    APPROPRIATION BALANCE
                                </th>
                                <th class="text-center">
                                    ALLOTMENT BALANCE
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-left">
                                    <div class="grid grid-flow-row auto-rows-max">
                                        <div class="font-bold">
                                            GENERAL PUBLIC SERVICES
                                        </div>
                                        <div class="font-bold">
                                            1011
                                        </div>
                                        <div>
                                            Executive Services
                                        </div>
                                    </div>
                                </td>
                                <td colspan="6"></td>
                            </tr>
                            <tr>
                                <td class="text-left w-1/2">
                                    <div class="grid grid-flow-row auto-rows-max">
                                        <div class="font-bold italic">
                                            Allotment Class
                                        </div>
                                        <div>Chart Of Accounts</div>
                                        <div>Chart Of Accounts</div>
                                        <div class="italic uppercase">Total Allotment Class
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <div>@money(111, 'PHP')</div>
                                    <div>@money(111, 'PHP')</div>
                                    <div class="grid grid-flow-row auto-rows-max">
                                        1-101
                                    </div>
                                </td>
                                <td class="text-center">
                                    <div class="grid grid-flow-row auto-rows-max">
                                        <div>@money(111, 'PHP')</div>
                                        <div>@money(111, 'PHP')</div>
                                        <div>
                                            @money(1234.23, 'PHP')
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <div class="grid grid-flow-row auto-rows-max">
                                        <div>@money(111, 'PHP')</div>
                                        <div>@money(111, 'PHP')</div>
                                        <div>
                                            @money(1234.23, 'PHP')
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <div class="grid grid-flow-row auto-rows-max">
                                        <div>@money(111, 'PHP')</div>
                                        <div>@money(111, 'PHP')</div>
                                        <div>
                                            @money(1234.23, 'PHP')
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <div class="grid grid-flow-row auto-rows-max">
                                        <div>@money(111, 'PHP')</div>
                                        <div>@money(111, 'PHP')</div>
                                        <div>
                                            @money(1234.23, 'PHP')
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <div class="grid grid-flow-row auto-rows-max">
                                        <div>@money(111, 'PHP')</div>
                                        <div>@money(111, 'PHP')</div>
                                        <div>
                                            @money(1234.23, 'PHP')
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            renderDateRangeInput();

            window.addEventListener('set-date-range', event => {
                @this.set('dateRange', $('#dateRange').val());
                @this.getDateRange();
            })
        });

        function renderDateRangeInput() {
            console.log(@this.selectedYear);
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
