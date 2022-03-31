<div>
    <div class="grid grid-cols-16 gap-6">
        <div class="col-span-12 xxl:col-span-9 grid grid-cols-12 gap-6">
            <div class="col-span-12 flex justify-between items-center mt-8 overflow-x-auto">
                <div wire:ignore class="flex justify-start items-center" style="width: 330px; max-width: 330px">
                    <select name="responsibilityCenter" id="responsibility_center_id"
                        class="input rounded-l-md w-full box border h-10">
                    </select>
                    <span class="rounded-r-md text-gray bg-theme-8 shadow-md mr-2 whitespace-no-wrap"
                        style=" padding: 9px">Responsibility Center</span>
                </div>
                <div wire:ignore class="flex justify-start items-center" style="width: 330px; max-width: 330px">
                    <select wire:model.lazy="allotmentClassId" name="allotmentClass" id="allotment_class_id"
                        class="input rounded-l-md w-full box border h-10">
                        <option value="All">All</option>
                        @foreach ($allotmentClasses as $allotmentClass)
                            <option value="{{ $allotmentClass->id }}">{{ $allotmentClass->code }} -
                                {{ $allotmentClass->class }}</option>
                        @endforeach
                    </select>
                    <span class="rounded-r-md text-gray bg-theme-8 shadow-md mr-2 whitespace-no-wrap"
                        style=" padding: 9px">Allotment Class</span>
                </div>
                <div wire:ignore class="flex justify-start items-center" style="width: 330px; max-width: 330px">
                    <select name="chartOfAccount" id="chart_of_account_id"
                        class="truncate rounded-l-md w-full box border h-10">
                        <option value="All">All</option>
                    </select>
                    <span class="rounded-r-md text-gray bg-theme-8 shadow-md mr-2 whitespace-no-wrap"
                        style=" padding: 9px">Chart of Account</span>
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

            <div class="col-span-12 flex justify-end items-center">
                <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center justify-end">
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
                </div>

                <div class="dropdown ml-2">
                    <button class="dropdown-toggle button text-white bg-theme-1 shadow-md" aria-expanded="false">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>

                    <div class="dropdown-box" style="width: 225px">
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

                            @if ($hasAppropriationAdjustment)
                                <a id="print-report-button" wire:click="checkIfCanGeneratePrintableReport()"
                                    class="flex items-center block p-2 transition duration-300 ease-in-out bg-white dark:bg-dark-1
                                hover:bg-gray-200 dark:hover:bg-dark-2 rounded-md cursor-pointer"
                                    target="_blank">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                    </svg> Print
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- BEGIN: Weekly Top Products -->
            <div class="col-span-12 intro-y">
                <div class="bg-white rounded-md overflow-x-auto box pb-3" style="border: 12px solid white">
                    <table class="min-w-full">
                        <thead>
                            <tr>
                                <th
                                    class="px-3 py-2 border-b-2 border-gray-300 text-left leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                                    DATE OF ENTRY
                                </th>
                                <th
                                    class="px-3 py-2 border-b-2 border-gray-300 text-left text-sm leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                                    APPROPRIATION SOURCE
                                </th>
                                <th
                                    class="px-3 py-2 border-b-2 border-gray-300 text-left leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                                    RESPONSIBILITY CENTER
                                </th>
                                <th
                                    class="px-3 py-2 border-b-2 border-gray-300 text-left text-sm leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                                    CHART OF ACCOUNT
                                </th>
                                <th
                                    class="px-3 py-2 border-b-2 border-gray-300 text-left leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                                    AMOUNT
                                </th>
                                <th
                                    class="px-3 py-2 border-b-2 border-gray-300 text-right text-sm leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                                    PARTICULARS
                                </th>
                            </tr>
                        </thead>
                        @if ($appropriationAdjustments->isNotEmpty())
                            <tbody>
                                @foreach ($appropriationAdjustments as $appropriationAdjustment)
                                    <tr class="intro-x">
                                        <td class="px-3 py-1 border-b border-gray-500 whitespace-no-wrap">
                                            <div class="text-sm leading-5">
                                                {{ date('F j, Y', strtotime($appropriationAdjustment->date_of_entry)) }}
                                            </div>
                                        </td>

                                        <td class="px-3 py-1 border-b border-gray-500">
                                            <div class="text-sm leading-5">
                                                <a href="{{ route('appropriationSources.show', $appropriationAdjustment->appropriationSource->id) }}"
                                                    class="text-blue-600">
                                                    {{ $appropriationAdjustment->appropriationSource->title }}
                                        </td>
                                        </a>
                </div>
                </td>

                <td class="px-3 py-1 border-b border-gray-500">
                    <div class="text-sm leading-5">
                        <a href="{{ route('responsibilityCenters.show', $appropriationAdjustment->responsibilityCenter->id) }}"
                            class="text-blue-600">
                            {{ $appropriationAdjustment->responsibilityCenter->code }} |
                            {{ $appropriationAdjustment->responsibilityCenter->title }}
                        </a>
                    </div>
                </td>

                <td class="px-3 py-1 border-b border-gray-500">
                    <div class="text-sm leading-5">
                        <a href="{{ route('chartOfAccounts.show', $appropriationAdjustment->chartOfAccount->id) }}"
                            class="text-blue-600">
                            {{ $appropriationAdjustment->chartOfAccount->code }} |
                            {{ $appropriationAdjustment->chartOfAccount->name }}
                        </a>
                    </div>
                </td>

                <td class="px-3 py-1 border-b border-gray-500">
                    <div class="text-sm leading-5">
                        @money($appropriationAdjustment->amount ?? 0, 'PHP')
                    </div>
                </td>

                <td class="px-3 py-1 border-b border-gray-500 text-right">
                    <div class="text-sm leading-5">
                        {{ $appropriationAdjustment->reference_number }}
                    </div>
                </td>
                </tr>
                @endforeach
                </tbody>
                @endif
                </table>
            </div>

            @if (method_exists($appropriationAdjustments, 'links'))
                <div class="flex justify-center mt-3">
                    {{ $appropriationAdjustments->links() }}
                </div>
            @endif
        </div>

    </div>
</div>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            renderResponsibilityCentersSelect();
            renderAllotmentClassesSelect();
            renderChartOfAccountsSelect();
            renderDateRangeInput();

            $('#responsibility_center_id').on('change', function(e) {
                @this.set('responsibilityCenterId', e.target.value);
            });

            $('#chart_of_account_id').on('change', function(e) {
                @this.set('chartOfAccountId', e.target.value);
            });

            $('#allotment_class_id').on('change', function(e) {
                @this.set('allotmentClassId', e.target.value);
                $('#chart_of_account_id').empty();
                renderChartOfAccountsSelect(e.target.value);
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

            Livewire.hook('message.sent', (message, component) => {
                if (message.updateQueue[0].payload.event == 'printReport' || message.updateQueue[0].payload
                    .method == 'printReport') {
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

        function renderResponsibilityCentersSelect() {
            $('#responsibility_center_id').select2({
                placeholder: 'Select a responsibility center.',
                width: "300px",
                ajax: {
                    url: "{{ route('reports.responsibilityCentersWithAppropriationAdjustments') }}",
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
                .val(@this.responsibilityCenterId)
                .text(@this.responsibilityCenterText);
            $("#responsibility_center_id").append($newOption).trigger('change');
        }

        function renderAllotmentClassesSelect() {
            $('#allotment_class_id').select2({
                placeholder: 'Select a allotment class.',
                width: "300px"
            });

            var $newOption = $("<option selected='selected'></option>")
                .val(@this.allotmentClassId)
                .text(@this.allotmentClassText);
            $("#allotment_class_id").append($newOption).trigger('change');
        }

        function renderChartOfAccountsSelect(allotmentClassId = null) {
            $('#chart_of_account_id').select2({
                width: "300px",
                ajax: {
                    url: "{{ route('cards.chartOfAccounts') }}",
                    data: function(params) {
                        var query = {
                            selectedAllotmentClass: allotmentClassId,
                            search: params.term,
                            page: params.page || 1
                        }

                        return query;
                    },
                    processResults: function(data) {
                        console.log(data.results);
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
