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

            @can('print_accounting_report')
                @if ($cards->isNotEmpty())
                    <div class="col-span-12 overflow-x-auto">
                        <div class="intro-y sm:mt-0 flex justify-end">
                            <a href="{{ route('reports.print.accountingReport', [
                                    'selectedFundAccount' => $selectedFundAccount,
                                    'startDate' => $startDate,
                                    'endDate' => $endDate
                                ]) }}" target="_blank"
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
                    </div>
                @endif
            @endcan
            
            <div class="col-span-12 overflow-x-auto">
                <div class="intro-y sm:mt-0">
                    <table class="table table-report sm:mt-2">
                        <thead>
                            <tr>
                                <th class="text-left whitespace-no-wrap">OBR No.</th>
                                <th class="text-left whitespace-no-wrap">Voucher No.</th>
                                <th class="text-left whitespace-no-wrap">Reviewer</th>
                                <th class="text-left whitespace-no-wrap">Approver</th>
                                <th class="text-left whitespace-no-wrap">Transaction Date</th>
                                <th class="text-left whitespace-no-wrap">Fund</th>
                                <th class="text-left whitespace-no-wrap">Date Received</th>
                                <th class="text-left whitespace-no-wrap">Date Forwarded</th>
                                <th class="text-left whitespace-no-wrap">Status</th>
                                <th class="text-right whitespace-no-wrap">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($cards as $card)
                            <tr class="intro-x h-auto">
                                <td class="text-left text-xs">
                                    {{ $card->obligation_number }}
                                </td>

                                <td class="text-left text-xs">
                                    @if ($card->voucher)
                                        {{ $card->voucher->reference_number }}
                                    @endif
                                </td>
                                
                                <td class="text-left text-xs">
                                    {{ $card->reviewer }}
                                </td>

                                <td class="text-left text-xs">
                                    {{ $card->approver }}
                                </td>

                                <td class="text-left text-xs">
                                    {{ Carbon\Carbon::parse($card->created_at)->format('F j, Y') }}
                                </td>

                                <td class="text-left text-xs">
                                    {{ $card->fund_account }}
                                </td>

                                <td class="text-left text-xs">
                                    {{ Carbon\Carbon::parse($card->accounting_received_date)->format('F j, Y') }}
                                </td>

                                <td class="text-left text-xs">
                                    {{ $card->accounting_forwarded_date }}
                                </td>

                                <td class="text-left">
                                    <span
                                        class="px-2 py-1 text-xs rounded-full whitespace-no-wrap bg-theme-@php echo $card->state == "
                                        Approved" ? "1" : "" ; echo $card->state == "In Progress" ? "9" : ""; echo
                                        $card->state == "Suspended" ? "6" : ""; echo $card->state == "Canceled" ? "11" : "";
                                        @endphp text-white text-xs">{{ $card->state }}</span>
                                </td>

                                <td class="text-right text-xs">
                                    @money($card->amount ?? 0, 'PHP')
                                </td>
                                @endforeach
                        </tbody>
                    </table>

                    @if(method_exists($cards, 'links'))
                        <div class="flex  flex-start">
                            {{ $cards->links() }}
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