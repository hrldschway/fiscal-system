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
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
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
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 pt-1" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8zM1.173 8a13.133 13.133 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.133 13.133 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5c-2.12 0-3.879-1.168-5.168-2.457A13.134 13.134 0 0 1 1.172 8z" />
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5zM4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0z" />
                                    </svg> View Requested Reports
                                </a>

                                <a wire:click="printReport()" wire:loading.class.remove="cursor-pointer"
                                    wire:loading.class.add="pointer-events-none" wire:target="printReport"
                                    class="flex items-center block p-2 transition duration-300 ease-in-out bg-white
                                    dark:bg-dark-1 hover:bg-gray-200 dark:hover:bg-dark-2 rounded-md cursor-pointer">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                    </svg> Print
                                </a>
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

            <div class="col-span-12 overflow-x-auto mt-6">
                <div class="intro-y mt-8 sm:mt-0">
                    <div class="col-span-12 mt-6">
                        <div class="intro-y overflow-auto lg:overflow-visible mt-8 sm:mt-0">
                            @foreach ($responsibilityCenters as $responsibilityCenter)
                                <table class="table table-report sm:mt-2">
                                    <thead>
                                        <tr>
                                            <th class="w-3/6 text-left">
                                                DATED
                                            </th>
                                            <th class="w-1/6 text-center">
                                                REFERENCE NO.
                                            </th>
                                            <th class="w-1/6 text-center">
                                                SOURCE
                                            </th>
                                            <th class="w-1/6 text-right">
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

                                        @livewire('reports.allotment-release.allotment-class-index', [
                                        'responsibilityCenterId' => $responsibilityCenter->id,
                                        'startDate' => $startDate, 'endDate' => $endDate,
                                        'allotmentClassId' => object_get($selectedAllotmentClass, 'id', 'all')
                                        ], key('allotment-release-allotment-class-' . $responsibilityCenter->id . '-' .
                                        now()))
                                    </tbody>
                                </table>
                            @endforeach

                            @if (method_exists($responsibilityCenters, 'links'))
                                <div class="flex justify-center">
                                    {{ $responsibilityCenters->links() }}
                                </div>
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
                @this.set('selectedResponsibilityCenterId', e.target.value);
            });

            $('#allotmentClassId').on('change', function(e) {
                @this.set('allotmentClassId', e.target.value);
            });

            window.addEventListener('set-date-range', event => {
                @this.set('dateRange', $('#dateRange').val());
                @this.getDateRange();
            });

            window.addEventListener('show-created-document', event => {
                const documentURL = event.detail.documentURL;
                if (documentURL) {
                    window.open(documentURL, "_blank");
                }
            });
        });

        function renderResponsibilityCenterSelect() {
            $('#responsibilityCenterId').select2({
                placeholder: 'Select a responsibility center.',
                width: '170px',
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

            const allResponsibilityCenter = $("<option selected='selected'></option>")
                .val(@this.selectedResponsibilityCenterId).text(@this.responsibilityCenterText);
            $("#responsibilityCenterId").append(allResponsibilityCenter).trigger('change');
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

            const selectedAllotmentClass = $("<option selected='selected'></option>")
                .val(@this.allotmentClassId).text("{{ object_get($selectedAllotmentClass, 'class', 'All') }}");
            $("#allotmentClassId").append(selectedAllotmentClass).trigger('change');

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
