<div>
    <div class="grid grid-cols-16 gap-6">
        <div class="col-span-12 xxl:col-span-12 grid grid-cols-12 gap-6">
            <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center mt-8 justify-between">
                <div class="intro-y flex flex-wrap sm:flex-no-wrap items-center">
                    <div class="w-full sm:w-auto mt-3 sm:mt-0 sm:ml-auto md:ml-0">
                        <div class="w-56 relative text-gray-700 dark:text-gray-300">
                            <input wire:model="search" type="text" class="input w-56 box pr-10 placeholder-theme-13" placeholder="Search...">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                                class="feather feather-search w-4 h-4 absolute my-auto inset-y-0 mr-3 right-0">
                                <circle cx="11" cy="11" r="8"></circle>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center justify-end">
                    <div wire:ignore class="flex justify-start items-center" style="width: 250px; max-width: 250px">
                        <select wire:model="selectedState" name="state" id="state" class="input rounded-l-md w-full box border h-10">
                            <option value="All">All</option>
                            @foreach($cardStates as $cardState)
                                  <option value="{{ $cardState }}">{{ $cardState }}</option>
                              @endforeach
                        </select>
                        <button class="rounded-r-md text-gray bg-theme-8 shadow-md mr-2 whitespace-no-wrap" style=" padding: 9px">State</button>
                    </div>

                    <div wire:ignore class="flex justify-start items-center" style="width: 330px; max-width: 330px">
                        <select wire:model="selectedFundAccount" name="fund_account_id" id="fund_account_id" class="input rounded-l-md w-full box border h-10">
                            <option value="All">All</option>
                            @foreach ($fundAccounts as $fundAccount)
                                <option value="{{ $fundAccount->id }}">
                                    {{ $fundAccount->code }} - {{ $fundAccount->name }}
                                </option>
                            @endforeach
                        </select>
                        <button class="rounded-r-md text-gray bg-theme-8 shadow-md mr-2 whitespace-no-wrap" style=" padding: 9px">Fund Account</button>
                    </div>

                    <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center">
                        <div class="flex justify-start items-center w-full">
                            <input wire:ignore id="dateRange" type="text" class="input w-full h-10 form-control w-56 block mx-auto">
                            <button wire:click="setDateRange" class="rounded-r-md text-white bg-theme-1 shadow-md whitespace-no-wrap"
                                style=" padding: 9px">
                                Apply Date Range
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex col-span-12 justify-end">
                <div class="dropdown">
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
        
                                @if ($cards->isNotEmpty())
                                    @can('print_accounting_report')
                                        <a href="{{ route('reports.print.accountingReport', [
                                                'selectedFundAccount' => $selectedFundAccount,
                                                'startDate' => $startDate,
                                                'endDate' => $endDate
                                            ]) }}" class="flex items-center block p-2 transition duration-300 ease-in-out bg-white dark:bg-dark-1 hover:bg-gray-200 dark:hover:bg-dark-2 rounded-md" target="_blank">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1"fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                            </svg> Print
                                        </a>
                                    @endcan
    
                                    @can('export_accounting_report')
                                        <a href="{{ route('reports.export.accountingExport', [
                                                'selectedFundAccount' => $selectedFundAccount,
                                                'startDate' => $startDate,
                                                'endDate' => $endDate
                                            ]) }}" class="flex items-center block p-2 transition duration-300 ease-in-out bg-white dark:bg-dark-1 hover:bg-gray-200 dark:hover:bg-dark-2 rounded-md" target="_blank">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                            </svg> Export
                                        </a>
                                    @endcan
                                @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-span-12 intro-y">
                <div class="bg-white rounded-md overflow-x-auto box pb-3" style="border: 12px solid white">
                    <table class="min-w-full">
                        <thead>
                            <tr>
                                <th class="text-xs px-3 py-2 border-b-2 border-gray-300 text-left leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                                    OBR NO.
                                </th>
                                <th class="text-xs px-3 py-2 border-b-2 border-gray-300 text-left text-xs leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                                    VOUCHER NO.
                                </th>
                                <th class="text-xs px-3 py-2 border-b-2 border-gray-300 text-left leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                                    REVIEWER
                                </th>
                                <th class="text-xs px-3 py-2 border-b-2 border-gray-300 text-left text-xs leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                                    APPROVER
                                </th>
                                <th class="text-xs px-3 py-2 border-b-2 border-gray-300 text-left leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                                    TRANSACTION DATE
                                </th>
                                <th class="text-xs px-3 py-2 border-b-2 border-gray-300 text-left text-xs leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                                    FUND
                                </th>
                                <th class="text-xs px-3 py-2 border-b-2 border-gray-300 text-left leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                                    DATE RECEIVED
                                </th>
                                <th class="text-xs px-3 py-2 border-b-2 border-gray-300 text-left text-xs leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                                    DATE FORWARDED
                                </th>
                                <th class="text-xs px-3 py-2 border-b-2 border-gray-300 text-left text-xs leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                                    STATUS  
                                </th>
                                <th class="text-xs px-3 py-2 border-b-2 border-gray-300 text-right text-xs leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                                    AMOUNT
                                </th>
                            </tr>
                        </thead>
                        @if ($cards->isNotEmpty())
                            <tbody>
                                @foreach ($cards as $card)
                                    <tr class="intro-x">
                                        <td class="text-xs px-3 py-1 border-b border-gray-500 whitespace-no-wrap">
                                            <div class="text-xs leading-5">
                                                {{ $card->obligation_number }}
                                            </div>
                                        </td>
                    
                                        <td class="text-xs px-3 py-1 border-b border-gray-500 whitespace-no-wrap">
                                            <div class="text-xs leading-5">
                                                @if ($card->voucher)
                                                    {{ $card->voucher->reference_number }}
                                                @endif
                                            </div>
                                        </td>
                    
                                        <td class="text-xs px-3 py-1 border-b border-gray-500 whitespace-no-wrap">
                                            <div class="text-xs leading-5">
                                                {{ $card->reviewer }}
                                            </div>
                                        </td>

                                        <td class="text-xs px-3 py-1 border-b border-gray-500 whitespace-no-wrap">
                                            <div class="text-xs leading-5">
                                                {{ $card->approver }}
                                            </div>
                                        </td>

                                        <td class="text-xs px-3 py-1 border-b border-gray-500 whitespace-no-wrap">
                                            <div class="text-xs leading-5">
                                                {{ Carbon\Carbon::parse($card->created_at)->format('F j, Y') }}
                                            </div>
                                        </td>

                                        <td class="text-xs px-3 py-1 border-b border-gray-500 whitespace-no-wrap">
                                            <div class="text-xs leading-5">
                                                {{ $card->fund_account }}
                                            </div>
                                        </td>

                                        <td class="text-xs px-3 py-1 border-b border-gray-500 whitespace-no-wrap">
                                            <div class="text-xs leading-5">
                                                {{ Carbon\Carbon::parse($card->accounting_received_date)->format('F j, Y') }}
                                            </div>
                                        </td>

                                        <td class="text-xs px-3 py-1 border-b border-gray-500 whitespace-no-wrap">
                                            <div class="text-xs leading-5">
                                                @if ($card->accounting_forwarded_date)
                                                {{ Carbon\Carbon::parse($card->accounting_forwarded_date)->format('F j, Y') }}
                                                @endif
                                            </div>
                                        </td>

                                        <td class="text-xs px-3 py-1 border-b border-gray-500 whitespace-no-wrap">
                                            <div class="text-xs leading-5">
                                                <span class="px-2 py-1 text-xs rounded-full whitespace-no-wrap bg-theme-@php echo $card->state == "Approved" ? "1" : "" ; echo $card->state == "In Progress" ? "9" : ""; echo
                                                    $card->state == "Suspended" ? "6" : ""; echo $card->state == "Canceled" ? "11" : "";
                                                    @endphp text-white text-xs">
                                                    {{ $card->state }}
                                                </span>
                                            </div>
                                        </td>

                                        <td class="text-xs px-3 py-1 border-b border-gray-500 text-right whitespace-no-wrap">
                                            <div class="text-xs leading-5">
                                                @money($card->amount ?? 0, 'PHP')
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        @endif
                    </table>
                </div>

                @if(method_exists($cards, 'links'))
                    <div class="flex justify-center mt-3"> 
                        {{ $cards->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</div>


@push('scripts')
    <script>
        $(document).ready(function() {
            renderDateRangeInput();
            renderFundAccountsSelect();

            window.addEventListener('set-date-range', event => {
                @this.set('dateRange', $('#dateRange').val());
                @this.getDateRange();
                console.log($('#dateRange').val());
            })

            $('#fund_account_id').on('change', function (e) {
                @this.set('selectedFundAccount', e.target.value);
            });

            $('#state').on('change', function (e) {
                @this.set('selectedState', e.target.value);
            });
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

        function renderFundAccountsSelect() {
            $('#fund_account_id').select2({
                placeholder: 'Select a fund account.',
                width: "200px"
            });
        }
    </script>
@endpush