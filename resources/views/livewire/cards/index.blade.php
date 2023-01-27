<div class="grid grid-cols-16">
    <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center mt-5">
        <div class="flex items-center sm:ml-auto sm:mt-0">
            <a href="{{ route('cards.export', ['sort' => $sort, 'state' => $selectedCardState]) }}"
                class="pr-2 button box flex items-center text-gray-700 dark:text-gray-300 mr-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                Export
            </a>

            <a href="{{ route('documentHistories.index', $reportType) }}" target="_blank"
                class="button box flex items-center text-gray-700 dark:text-gray-300 mr-2">
                <svg xmlns="http://www.w3.org/2000/svg" stroke="currentColor" fill="none" class="h-6 w-6 pt-1"
                    viewBox="0 0 24 24" stroke-width="1">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8zM1.173 8a13.133 13.133 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.133 13.133 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5c-2.12 0-3.879-1.168-5.168-2.457A13.134 13.134 0 0 1 1.172 8z">
                    </path>
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5zM4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0z">
                    </path>
                </svg>
                View Requested Reports
            </a>

            @if ($hasPrintableResponsibilityCenter)
                <a wire:click="checkIfCanGeneratePrintableReport()"
                    class="items-center hidden px-2 py-2 space-x-3 text-gray-600 transition-colors duration-200 ml-6
            transform border rounded-lg lg:flex dark:text-gray-200 dark:border-gray-200 hover:bg-gray-100
            dark:hover:bg-gray-700 focus:outline-none cursor-pointer"
                    target="_blank">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                        stroke-linejoin="round" class="feather feather-printer w-4 h-4 mr-2">
                        <polyline points="6 9 6 2 18 2 18 9"></polyline>
                        <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2">
                        </path>
                        <rect x="6" y="14" width="12" height="8"></rect>
                    </svg>
                    Print Report
                </a>
            @endif
        </div>
    </div>
    <div class="col-span-12 xxl:col-span-12 grid grid-cols-12">
        <div class="intro-y col-span-12 flex flex-wrap justify-between sm:flex-no-wrap items-center mt-5 mb-6">
            <div class="flex justify-start">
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

                <div class="intro-y box col-span-12 lg:col-span-6 ml-5">
                    <div class="flex items-center px-5 py-5 sm:py-0 border-b border-gray-200 dark:border-dark-5">
                        <h2 class="font-medium text-base mr-2">Filter</h2>
                        <div class="dropdown ml-auto sm:hidden">
                            <a class="dropdown-toggle w-5 h-5 block">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                    stroke-linecap="round" stroke-linejoin="round"
                                    class="feather feather-more-horizontal w-5 h-5 text-gray-600 dark:text-gray-300">
                                    <circle cx="12" cy="12" r="1"></circle>
                                    <circle cx="19" cy="12" r="1"></circle>
                                    <circle cx="5" cy="12" r="1"></circle>
                                </svg>
                            </a>
                        </div>
                        @foreach ($cardStates as $cardState)
                            <div class="pos__tabs nav-tabs ml-auto sm:flex">
                                <a data-toggle="tab" data-target="{{ $cardState }}"
                                    wire:click="updateCardState('{{ $cardState }}')"
                                    class="block p-2 bg-white hover:bg-gray-200 dark:hover:bg-dark-2 cursor-pointer
                                @if ($selectedCardState == $cardState) active @endif">
                                    {{ $cardState }}
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center justify-end">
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
        </div>

        <div class="col-span-12 mb-6">
            <div class="grid grid-cols-12 gap-6">
                <div class="col-span-12 sm:col-span-3 intro-y">
                    <div class="report-box zoom-in">
                        <div class="box p-5">
                            <div class="text-2xl font-bold leading-8">@money($totalAmount ?? 0, 'PHP')</div>
                            <div class="text-base text-gray-600 mt-1">Total Amount</div>
                        </div>
                    </div>
                </div>
                <div class="col-span-12 sm:col-span-3 intro-y">
                    <div class="report-box zoom-in">
                        <div class="box p-5">
                            <div class="text-xl font-bold leading-8">@money($inProgressTotalAmount ?? 0, 'PHP')</div>
                            <div class="text-base text-gray-600 mt-1">In-Progress Total Amount</div>
                        </div>
                    </div>
                </div>
                <div class="col-span-12 sm:col-span-3 intro-y">
                    <div class="report-box zoom-in">
                        <div class="box p-5">
                            <div class="text-xl font-bold leading-8">@money($suspendedTotalAmount ?? 0, 'PHP')</div>
                            <div class="text-base text-gray-600 mt-1">Suspended Total Amount</div>
                        </div>
                    </div>
                </div>
                <div class="col-span-12 sm:col-span-3 intro-y">
                    <div class="report-box zoom-in">
                        <div class="box p-5">
                            <div class="text-xl font-bold leading-8">@money($approvedTotalAmount ?? 0, 'PHP')</div>
                            <div class="text-base text-gray-600 mt-1">Approved Total Amount</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-span-12 flex overflow-x-auto justify-between items-center mt-5">
            <div wire:ignore class="flex justify-start items-center" style="width: 330px; max-width: 330px">
                <select name="responsibilityCenter" id="responsibility_center_id"
                    class="input rounded-l-md w-full box border h-10">
                    <option value=""></option>
                </select>
                <button class="rounded-r-md text-gray bg-theme-8 shadow-md mr-2 whitespace-no-wrap"
                    style=" padding: 9px">Responsibility Center</button>
            </div>
            <div wire:ignore class="flex justify-start items-center" style="width: 330px; max-width: 330px">
                <select wire:model.lazy="allotmentClass" name="allotmentClass" id="allotment_class_id"
                    class="input rounded-l-md w-full box border h-10">
                    <option value="all">All</option>
                    @foreach ($allotmentClasses as $allotmentClass)
                        <option value="{{ $allotmentClass->id }}">{{ $allotmentClass->code }} -
                            {{ $allotmentClass->class }}</option>
                    @endforeach
                </select>
                <button class="rounded-r-md text-gray bg-theme-8 shadow-md mr-2 whitespace-no-wrap"
                    style=" padding: 9px">Allotment Class</button>
            </div>
            <div wire:ignore class="flex justify-start items-center" style="width: 330px; max-width: 330px">
                <select name="chartOfAccount" id="chart_of_account_id"
                    class="truncate rounded-l-md w-full box border h-10">
                    <option value="all">All</option>
                </select>
                <button class="rounded-r-md text-gray bg-theme-8 shadow-md mr-2 whitespace-no-wrap"
                    style=" padding: 9px">Chart of Account</button>
            </div>
        </div>

        <div class="col-span-12 flex justify-end mt-5">
            <div class="flex items-center sm:ml-auto sm:mt-0">
                <Label>Sort by Date Created: </Label>
                <a wire:click="updateSort('{{ 'desc' }}')" class="cursor-pointer" style="color:black">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-500" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7l4-4m0 0l4 4m-4-4v18" />
                    </svg>
                </a>
                <a wire:click="updateSort('{{ 'asc' }}')" class="cursor-pointer" style="color:black">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-500" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 17l-4 4m0 0l-4-4m4 4V3" />
                    </svg>
                </a>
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

        <div class="col-span-12 mt-6 intro-y">
            <div class="bg-white rounded-md overflow-x-auto box pb-3" style="border: 12px solid white">

                @if ($cards->isNotEmpty())
                    <table class="min-w-full">
                        <thead>
                            <tr>
                                <th
                                    class="px-3 py-2 border-b-2 border-gray-300 text-left leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                                    DATE OF ENTRY
                                </th>
                                <th
                                    class="px-3 py-2 border-b-2 border-gray-300 text-left text-sm leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                                    OBR #
                                </th>
                                <th
                                    class="px-3 py-2 border-b-2 border-gray-300 text-left text-sm leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                                    PAYEE
                                </th>
                                <th
                                    class="px-3 py-2 border-b-2 border-gray-300 text-center leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                                    AMOUNT
                                </th>
                                <th
                                    class="px-3 py-2 border-b-2 border-gray-300 text-center text-sm leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                                    DEPARTMENT
                                </th>
                                <th
                                    class="px-3 py-2 border-b-2 border-gray-300 text-center text-sm leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                                    STATE
                                </th>
                                <th
                                    class="px-3 py-2 border-b-2 border-gray-300 text-right text-sm leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                                    ACTION
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($cards as $card)
                                <tr class="intro-x">
                                    <td class="px-3 py-1 border-b border-gray-500 whitespace-no-wrap">
                                        <div class="text-sm leading-5">
                                            {{ Carbon\Carbon::parse($card->created_at)->format('F j, Y') }}
                                        </div>
                                    </td>

                                    <td class="px-3 py-1 border-b border-gray-500 whitespace-no-wrap">
                                        <div class="text-sm leading-5">
                                            {{ $card->obligation_number }}
                                        </div>
                                        @foreach ($card->chart_of_accounts as $chartOfAccount)
                                            <div class="flex justify-between">
                                                <span>
                                                    {{ $chartOfAccount->name }}
                                                </span>
                                                <span>
                                                    @money($chartOfAccount->amount ?? 0, 'PHP')
                                                </span>
                                            </div>
                                        @endforeach
                                    </td>

                                    <td class="px-3 py-1 border-b border-gray-500 whitespace-no-wrap">
                                        <div class="text-sm leading-5">
                                            <a class="text-theme-1 dark:text-theme-10 truncate"
                                                href="{{ $card->payeeable_link }}">
                                                {{ $card->payeeable_name }}
                                            </a>
                                        </div>
                                    </td>

                                    <td class="px-3 py-1 border-b border-gray-500 whitespace-no-wrap">
                                        <div class="text-sm leading-5 text-right">
                                            @php
                                                $amount = App\Http\Livewire\Cards\Index::getCardAmount($card);
                                            @endphp
                                            @money($amount, 'PHP')
                                        </div>
                                    </td>

                                    <td class="px-3 py-1 border-b border-gray-500 whitespace-no-wrap">
                                        <div class="text-sm leading-5 text-center">
                                            @if ($card->boards->first())
                                                <a class="text-theme-1 dark:text-theme-10 truncate"
                                                    href="{{ route('boards.board', $card->boards->first()->id) }}">
                                                    {{ $card->boards->first()->department }}
                                                </a>
                                            @endif
                                        </div>
                                    </td>

                                    <td class="px-3 py-1 border-b border-gray-500 whitespace-no-wrap">
                                        <div class="text-sm leading-5 text-center">
                                            <span
                                                class="px-2 py-1 rounded-full whitespace-no-wrap bg-theme-@php echo $card->state == "
                                                Approved" ? "1" : "" ; echo $card->state == "In Progress" ? "9" : "";
                                                echo
                                                $card->state == "Suspended" ? "6" : ""; echo $card->state == "Canceled"
                                                ? "11" : ""; @endphp text-white text-xs">
                                                {{ $card->state }}
                                            </span>
                                        </div>
                                    </td>

                                    <td class="px-3 py-1 border-b border-gray-500">
                                        <div class="flex justify-end">
                                            @if ($card->tasks->first())
                                                <a href="{{ route('cards.show', [$card->boards->first()->id, $card->tasks->first()->id, $card->id]) }}"
                                                    class="mr-2">
                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                        class="h-6 w-6 text-theme-11" fill="none"
                                                        viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="1" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="1"
                                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                    </svg>
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <section class="hero container max-w-screen-lg mx-auto pb-10 pt-10">
                        <img class="mx-auto w-1/6" src="{{ asset('dist/images/document.png') }}"
                            alt="Document logo.">
                    </section>
                    <div class="text-center">
                        <span class="text-3xl font-normal leading-normal">No obligation request found.</span>
                    </div>
                @endif
            </div>

            @if (method_exists($cards, 'links') && $cards->hasPages())
                <div class="flex justify-center mt-3">
                    {{ $cards->links() }}
                </div>
            @endif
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
                @this.set('responsibilityCenter', e.target.value);
            });

            $('#chart_of_account_id').on('change', function(e) {
                @this.set('chartOfAccount', e.target.value);
            });

            $('#allotment_class_id').on('change', function(e) {
                @this.set('allotmentClass', e.target.value);
                @this.set('chartOfAccount', 'all');
                $('#chart_of_account_id').val('all');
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

        function renderResponsibilityCentersSelect() {
            $('#responsibility_center_id').select2({
                placeholder: 'Select a responsibility center.',
                width: "200px",
                ajax: {
                    url: "{{ route('reports.responsibilityCenters') }}",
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
                .val(@this.responsibilityCenter)
                .text(@this.responsibilityCenterText);
            $("#responsibility_center_id").append($newOption).trigger('change');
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

            if ("{{ App\Models\ChartOfAccount::find($chartOfAccount) }}") {
                var $newOption = $("<option selected='selected'></option>")
                    .val("{{ $chartOfAccount }}")
                    .text(
                        "{{ object_get(App\Models\ChartOfAccount::find($chartOfAccount), 'code', null) }} - ({!! object_get(App\Models\ChartOfAccount::find($chartOfAccount), 'name', null) !!})"
                    );
                $("#chart_of_account_id").append($newOption).trigger('change');
            }
        }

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
