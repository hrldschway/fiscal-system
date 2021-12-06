<div>
    <div class="grid grid-cols-16 gap-6">
        <div class="col-span-12 xxl:col-span-9 grid grid-cols-12 gap-6">
            <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center mt-8 justify-between">
                <div class="intro-y flex flex-wrap sm:flex-no-wrap items-center">
                    <a href="{{ route('appropriationAdjustments.create') }}">
                        <button class="button text-white bg-theme-1 shadow-md mr-2">Add New Appropriation
                            Adjustment</button>
                    </a>
                    <div class="w-full sm:w-auto mt-3 sm:mt-0 sm:ml-auto md:ml-0">
                        <div class="w-56 relative text-gray-700 dark:text-gray-300">
                            <input wire:model="search" type="text" class="input w-56 box pr-10 placeholder-theme-13"
                                placeholder="Search...">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round"
                                class="feather feather-search w-4 h-4 absolute my-auto inset-y-0 mr-3 right-0">
                                <circle cx="11" cy="11" r="8"></circle>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-span-12 flex justify-start items-center mt-5 overflow-x-auto">
                <div wire:ignore class="flex justify-start items-center" style="width: 330px; max-width: 330px">
                    <select wire:model.lazy="responsibilityCenterId" name="responsibilityCenter"
                        id="responsibility_center_id" class="input rounded-l-md w-full box border h-10">
                        <option value="All">All</option>
                        @foreach ($responsibilityCenters as $responsibilityCenter)
                            <option value="{{ $responsibilityCenter->id }}">
                                {{ $responsibilityCenter->code }} - {{ $responsibilityCenter->title }}
                            </option>
                        @endforeach
                    </select>
                    <span class="rounded-r-md text-gray bg-theme-8 shadow-md mr-2 whitespace-no-wrap" style=" padding: 9px">Responsibility Center</span>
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
                    <span class="rounded-r-md text-gray bg-theme-8 shadow-md mr-2 whitespace-no-wrap" style=" padding: 9px">Allotment Class</span>
                </div>
                <div wire:ignore class="flex justify-start items-center" style="width: 330px; max-width: 330px">
                    <select name="chartOfAccount" id="chart_of_account_id"
                        class="truncate rounded-l-md w-full box border h-10">
                        <option value="All">All</option>
                    </select>
                    <span class="rounded-r-md text-gray bg-theme-8 shadow-md mr-2 whitespace-no-wrap" style=" padding: 9px">Chart of Account</span>
                </div>
            </div>

            <div class="col-span-12 flex justify-end items-center mt-5">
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
                @if ($responsibilityCenter)
                    <a href="{{ route('reports.print.appropriationAdjustment', [
                        'responsibilityCenter' => $responsibilityCenter, 
                        'responsibilityCenterId' => $responsibilityCenterId, 
                        'chartOfAccountId' => $chartOfAccountId, 
                        'allotmentClassId' => $allotmentClassId, 
                        'startDate' => $startDate, 
                        'endDate' => $endDate]) }}" target="_blank"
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
                @endif
            </div>

            <!-- BEGIN: Weekly Top Products -->
            <div class="col-span-12 mt-6 overflow-x-auto">
                <div class="intro-y mt-8 sm:mt-0">
                    <table class="table table-report sm:mt-2">
                        <thead>
                            <tr>
                                <th class="text-left">DATE OF ENTRY</th>
                                <th class="text-left">APPROPRIATION SOURCE</th>
                                <th class="text-left">RESPONSIBILITY CENTER</th>
                                <th class="text-left">CHART OF ACCOUNT</th>
                                <th class="text-left">AMOUNT</th>
                                <th class="text-left">PARTICULARS</th>
                                <th class="text-right whitespace-no-wrap">ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($appropriationAdjustments as $appropriationAdjustment)
                                <tr class="intro-x h-auto">
                                    <td class="text-left">
                                        {{ date('F j, Y', strtotime($appropriationAdjustment->date_of_entry)) }}</td>
                                    <td class="text-left">
                                        <a href="{{ route('appropriationSources.show', $appropriationAdjustment->appropriationSource->id) }}" class="text-theme-1 dark:text-theme-10 truncate">
                                            {{ $appropriationAdjustment->appropriationSource->title }}</td>
                                        </a>    
                                    <td class="text-left">
                                        <a href="{{ route('responsibilityCenters.show', $appropriationAdjustment->responsibilityCenter->id) }}" class="text-theme-1 dark:text-theme-10 truncate">
                                            {{ $appropriationAdjustment->responsibilityCenter->code }} |
                                            {{ $appropriationAdjustment->responsibilityCenter->title }}
                                        </a>
                                    </td>
                                    <td class="text-left">
                                        <a href="{{ route('chartOfAccounts.show', $appropriationAdjustment->chartOfAccount->id) }}" class="text-theme-1 dark:text-theme-10 truncate">
                                            {{ $appropriationAdjustment->chartOfAccount->code }} |
                                            {{ $appropriationAdjustment->chartOfAccount->name }}
                                        </a>
                                    </td>
                                    <td class="text-left">@money($appropriationAdjustment->amount ?? 0, 'PHP')</td>
                                    <td class="text-left">{{ $appropriationAdjustment->reference_number }}</td>
                                    <td class="text-right">
                                        <div class="flex justify-end">
                                            <a href="{{ route('appropriationAdjustments.show', $appropriationAdjustment->id) }}"
                                                class="mr-2">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-theme-11"
                                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="1" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="1"
                                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                            </a>
                                            <a
                                                href="{{ route('appropriationAdjustments.edit', $appropriationAdjustment->id) }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-theme-11"
                                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="1"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </a>
                                            <form
                                                action="{{ route('appropriationAdjustments.destroy', $appropriationAdjustment->id) }}"
                                                method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="ml-2">
                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                        class="h-6 w-6 text-theme-11" fill="none" viewBox="0 0 24 24"
                                                        stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="1"
                                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                            @endforeach
                        </tbody>
                    </table>
                    @if (method_exists($appropriationAdjustments, 'links'))
                        <div class="flex  flex-start">
                            {{ $appropriationAdjustments->links() }}
                        </div>
                    @endif
                </div>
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
        });

        function renderResponsibilityCentersSelect() {
            $('#responsibility_center_id').select2({
                placeholder: 'Select a responsibility center.',
                width: "200px"
            });
        }

        function renderAllotmentClassesSelect() {
            $('#allotment_class_id').select2({
                placeholder: 'Select a allotment class.',
                width: "200px"
            });
        }

        function renderChartOfAccountsSelect(allotmentClassId = null) {
            $('#chart_of_account_id').select2({
                width: "200px",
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
