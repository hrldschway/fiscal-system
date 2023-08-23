<div class="col-span-12 grid grid-cols-12 gap-6">
    <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center mt-8 justify-between">
        <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center justify-between">
            <div wire:ignore class="flex justify-end items-center w-full">
                <select id="responsibility_center_type_id" name="responsibility_center_type_id"
                    class="input rounded-l-md w-full box border h-10">
                    <option value="all">All</option>
                </select>
                <span class="rounded-r-md text-gray bg-theme-8 shadow-md mr-6 whitespace-no-wrap z-10 -ml-1"
                    style="padding: 9.10px; margin-bottom: 0.1px">
                    Responsibility Center Type
                </span>
            </div>

            <div wire:ignore class="flex justify-end items-center w-full">
                <select id="responsibilityCenterId" name="responsibility_center_id"
                    class="input rounded-l-md w-full box border h-10">
                    <option value="all">All</option>
                </select>
                <span class="rounded-r-md text-gray bg-theme-8 mr-6 shadow-md whitespace-no-wrap z-10 -ml-1"
                    style="padding: 9.10px; margin-bottom: 0.1px">
                    Responsibility Center
                </span>
            </div>

            <div wire:ignore class="flex justify-end items-center w-full">
                <select id="allotmentClassId" name="allotment_class_id"
                    class="input rounded-l-md w-full box border h-10">
                    <option value="all">All</option>
                </select>
                <span class="rounded-r-md text-gray bg-theme-8 shadow-md whitespace-no-wrap z-10 -ml-1"
                    style="padding: 9.10px; margin-bottom: 0.1px">
                    Allotment Class
                </span>
            </div>
        </div>
    </div>

    <div class="col-span-12">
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

            <div class="dropdown ml-2">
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
                                    d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8zM1.173 8a13.133 13.133 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.133 13.133 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5c-2.12 0-3.879-1.168-5.168-2.457A13.134 13.134 0 0 1 1.172 8z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5zM4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0z" />
                            </svg> View Requested Reports
                        </a>

                        @can('print_saaob_report')
                            <a id="print-report-button" wire:click="checkIfCanGeneratePrintableReport()"
                                wire:loading.class="pointer-events-none" wire:loading.class.remove="cursor-pointer"
                                wire:target="checkIfCanGeneratePrintableReport"
                                class="flex items-center block p-2 transition duration-300 ease-in-out bg-white
                                    dark:bg-dark-1 hover:bg-gray-200 dark:hover:bg-dark-2 rounded-md cursor-pointer">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                </svg> Print
                            </a>
                        @endcan
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="process-printable-indicator" class="col-span-12 hidden">
        <div class="intro-y mt-8 sm:mt-0 flex justify-center">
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

    <div class="col-span-12 preview border-separate border rounded-xl bg-white" wire:loading>
        <div class="overflow-x-auto">
            <img class="mx-auto w-1/4" src="{{ asset('dist/images/empty-states/chart-of-account.png') }}">
            <div class="w-full flex justify-center flex-col">

                <div class="block text-base text-center truncate">
                    <button disabled type="button"
                        class="p-3 text-white bg-blue-700 hover:bg-blue-800 
                    focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center 
                    dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                        <svg role="status" class="inline w-4 h-4 mr-3 text-white animate-spin" viewBox="0 0 100 101"
                            fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z"
                                fill="#E5E7EB" />
                            <path
                                d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z"
                                fill="currentColor" />
                        </svg>
                        Processing...
                    </button>
                </div>
                <div class="block text-sm text-center truncate mt-3 mb-6">
                    Fetching the requested SAAOB Report.
                </div>
            </div>
        </div>
    </div>

    <div class="col-span-12 overflow-x-auto intro-y" wire:loading.remove>
        <table class="table border-separate border rounded-xl bg-white mt-5">
            <tr>
                <th class="text-left" style="width: 25%">
                    FUNCTION / PROGRAM PROJECT / ACTIVITY
                </th>
                <th class="text-center" style="width: 12.5%">
                    ACCOUNT CODE
                </th>
                <th class="text-right" style="width: 12.5%">
                    APPROPRIATION
                </th>
                <th class="text-right" style="width: 12.5%">
                    ALLOTMENT
                </th>
                <th class="text-right" style="width: 12.5%">
                    OBLIGATIONS
                </th>
                <th class="text-right" style="width: 12.5%">
                    APPROPRIATION BALANCE
                </th>
                <th class="text-right" style="width: 12.5%">
                    ALLOTMENT BALANCE
                </th>
            </tr>
        </table>

        @foreach ($responsibilityCenters as $responsibilityCenter)
            <table class="table border-separate border rounded-tl-xl rounded-tr-xl bg-white mt-3">
                <tr>
                    <td class="text-left" colspan="7">
                        <div class="grid grid-flow-row auto-rows-max">
                            <div class="font-bold">
                                {{ Str::upper($responsibilityCenter->name) }}
                            </div>
                            <div class="font-bold">
                                {{ $responsibilityCenter->code }}
                            </div>
                            <div>
                                {{ $responsibilityCenter->title }}
                            </div>
                        </div>
                    </td>
                </tr>
            </table>

            @foreach ($responsibilityCenter->allotmentClasses as $allotmentClassKey => $chartOfAccounts)
                @php
                    $allotmentClass = App\Models\AllotmentClass::find($allotmentClassKey);
                @endphp
                <table class="table border-separate border bg-gray-100">
                    <tr>
                        <td class="text-left" colspan="7">
                            <div class="grid grid-flow-row auto-rows-max">
                                <div class="font-bold italic">
                                    {{ Str::upper($allotmentClass->class) }}
                                </div>
                            </div>
                        </td>
                    </tr>
                </table>

                <table
                    class="border-separate border bg-white py-2 px-4
                @if ($loop->last) rounded-bl-xl rounded br-xl @endif"
                    style="width: 100%">
                    @foreach ($chartOfAccounts as $chartOfAccount)
                        <tr>
                            <td class="text-left" style="width: 25%">
                                {{ $chartOfAccount->name }}
                            </td>

                            <td class="text-center" style="width: 12.5%">
                                {{ $chartOfAccount->code }}
                            </td>

                            <td class="text-right" style="width: 12.5%">
                                @money($chartOfAccount->appropriation ?? 0, 'PHP')
                            </td>

                            <td class="text-right" style="width: 12.5%">
                                @money($chartOfAccount->allotment ?? 0, 'PHP')
                            </td>

                            <td class="text-right" style="width: 12.5%">
                                @money($chartOfAccount->obligation ?? 0, 'PHP')
                            </td>

                            <td class="text-right" style="width: 12.5%">
                                @money($chartOfAccount->appropriationBalance ?? 0, 'PHP')
                            </td>

                            <td class="text-right" style="width: 12.5%">
                                @money($chartOfAccount->allotmentBalance ?? 0, 'PHP')
                            </td>
                        </tr>
                    @endforeach
                </table>
            @endforeach
        @endforeach

        @if (method_exists($responsibilityCenters, 'links'))
            <div class="content-center mt-4">
                {{ $responsibilityCenters->links() }}
            </div>
        @endif
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            renderResponsibilityCenterTypeSelect();
            renderResponsibilityCenterSelect();
            renderAllotmentClassSelect();
            renderDateRangeInput();

            $('#responsibility_center_type_id').on('change', function(e) {
                @this.set('responsibilityCenterTypeId', e.target.value);

                $("#responsibilityCenterId").append(
                    $("<option selected='selected'></option>").val('all').text('All')
                ).trigger('change');

                $("#allotmentClassId").append(
                    $("<option selected='selected'></option>").val('all').text('All')
                ).trigger('change');
            });

            $('#responsibilityCenterId').on('change', function(e) {
                @this.set('responsibilityCenterId', e.target.value);
            });

            $('#allotmentClassId').on('change', function(e) {
                @this.set('allotmentClassId', e.target.value);
            });

            window.addEventListener('set-date-range', event => {
                @this.set('dateRange', $('#dateRange').val());
                @this.getDateRange();
            });

            window.addEventListener('has-queued-report', event => {
                showHasReportAlertMessage();
            });

            window.addEventListener('show-created-document', event => {
                const documentURL = event.detail.documentURL;
                if (documentURL) {
                    window.open(documentURL, "_blank");
                }
            });

            Livewire.hook('message.sent', (message, component) => {
                if (message.updateQueue[0].payload.event == 'printReport' ||
                    message.updateQueue[0].payload.method == 'printReport') {
                    $('#process-printable-indicator').removeClass('hidden');
                    $('#print-report-button').removeClass('cursor-pointer');
                    $('#print-report-button').addClass('pointer-events-none');
                } else {
                    $('#process-printable-indicator').addClass('hidden');
                    $('#print-report-button').addClass('cursor-pointer');
                    $('#print-report-button').removeClass('pointer-events-none');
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
                .text("{{ object_get($responsibilityCenterType, 'name', 'All') }}");
            $("#responsibility_center_type_id").append($newOption).trigger('change');
        }

        function renderResponsibilityCenterSelect(responsibilityCenterTypeId = null) {
            const responsibilityCenterType = @this.responsibilityCenterTypeId;
            $('#responsibilityCenterId').select2({
                placeholder: 'Select a responsibility center.',
                width: "200px",
                ajax: {
                    url: "{{ route('reports.responsibilityCenters') }}",
                    data: function(params) {
                        var query = {
                            responsibilityCenterType,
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
                .val(@this.responsibilityCenterId).text(@this.responsibilityCenterText);
            $("#responsibilityCenterId").append($newOption).trigger('change');
        }

        function renderAllotmentClassSelect() {
            $('#allotmentClassId').select2({
                placeholder: 'Select an allotment class.',
                width: '200px',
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
