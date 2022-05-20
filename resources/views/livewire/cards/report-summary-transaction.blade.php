<div class="grid grid-cols-16">
    <div class="col-span-12 grid grid-cols-12">
        <div class="intro-y col-span-12 flex flex-wrap justify-between sm:flex-no-wrap items-center mt-5 mb-6">
            <div class="w-full sm:w-auto mt-3 sm:mt-0 sm:ml-auto md:ml-0">
                <div class="w-56 relative text-gray-700 dark:text-gray-300">
                    <input wire:model="search" type="text" class="input w-56 box pr-10 placeholder-theme-13"
                        placeholder="Search...">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                        class="feather feather-search w-4 h-4 absolute my-auto inset-y-0 mr-3 right-0">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </div>
            </div>

            <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center justify-end">
                <div class="flex justify-start items-center">
                    <select wire:model.lazy="paymentStatus" name="paymentStatus" id="paymentStatus"
                        class="input rounded-l-md w-full box border h-10">
                        <option value="all">All</option>
                        <option value="paid">Paid</option>
                        <option value="unpaid">Unpaid</option>
                        <option value="Canceled">Canceled</option>
                    </select>
                    <button class="rounded-r-md text-gray bg-theme-8 shadow-md mr-2"
                        style=" padding: 9px">Paid/Unpaid</button>
                </div>
                <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center">
                    <div class="flex justify-end items-center w-full">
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
        </div>

        <div class="col-span-12 mb-6 mt-2">
            <div class="grid grid-cols-12 gap-6">
                <div class="col-span-12 sm:col-span-4 intro-y">
                    <div class="report-box zoom-in">
                        <div class="box p-5">
                            <div class="text-xl font-bold leading-8">@money($totalAmount ?? 0, 'PHP')</div>
                            <div class="text-base text-gray-600 mt-1">Total Amount of All OBR</div>
                        </div>
                    </div>
                </div>

                <div class="col-span-12 sm:col-span-4 intro-y">
                    <div class="report-box zoom-in">
                        <div class="box p-5">
                            <div class="text-2xl font-bold leading-8">@money($totalUnpaid ?? 0, 'PHP')</div>
                            <div class="text-base text-gray-600 mt-1">Total Amount of Unpaid OBR</div>
                        </div>
                    </div>
                </div>

                <div class="col-span-12 sm:col-span-4 intro-y">
                    <div class="report-box zoom-in">
                        <div class="box p-5">
                            <div class="text-xl font-bold leading-8">@money($totalPaid ?? 0, 'PHP')</div>
                            <div class="text-base text-gray-600 mt-1">Total Paid Vouchers</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="dropdown flex col-span-12 justify-end">
            <button class="dropdown-toggle button text-white bg-theme-1 shadow-md" aria-expanded="false">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>

            <div class="dropdown-box">
                <div class="dropdown-menu__content box dark:bg-dark-1 p-2">
                    <a href="{{ route('signatories.index') }}" target="_blank"
                        class="flex items-center block p-2 transition duration-300 ease-in-out bg-white dark:bg-dark-1 hover:bg-gray-200 dark:hover:bg-dark-2 rounded-md">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                        </svg> Signatory
                    </a>

                    <a href="{{ route('documentHistories.index', $reportType) }}" target="_blank"
                        class="flex items-center block p-2 transition duration-300 ease-in-out bg-white dark:bg-dark-1 hover:bg-gray-200 dark:hover:bg-dark-2 rounded-md">
                        <svg xmlns="http://www.w3.org/2000/svg" stroke="currentColor" fill="none" class="h-6 w-6 pt-1"
                            viewBox="0 0 24 24" stroke-width="1">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8zM1.173 8a13.133 13.133 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.133 13.133 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5c-2.12 0-3.879-1.168-5.168-2.457A13.134 13.134 0 0 1 1.172 8z" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5zM4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0z" />
                        </svg> View Requested Reports
                    </a>

                    @can('print_summary_transactions')
                        @if ($isPrintable)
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
                        @endif
                    @endcan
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

        <div class="col-span-12 mt-6 intro-y">
            <div class="bg-white rounded-md overflow-x-auto box pb-3" style="border: 12px solid white">
                @if ($cards->isNotEmpty())
                    <table class="min-w-full">
                        <thead>
                            <tr>
                                <th
                                    class="px-3 py-2 border-b-2 border-gray-300 text-left leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                                    OBR No.
                                </th>
                                <th
                                    class="px-3 py-2 border-b-2 border-gray-300 text-left text-sm leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                                    DATE OF ENTRY
                                </th>
                                <th
                                    class="px-3 py-2 border-b-2 border-gray-300 text-left leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                                    VOUCHER No. & Date
                                </th>
                                <th
                                    class="px-3 py-2 border-b-2 border-gray-300 text-left text-sm leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                                    PAYEE
                                </th>
                                <th
                                    class="px-3 py-2 border-b-2 border-gray-300 text-left leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                                    PARTICULARS
                                </th>
                                <th
                                    class="px-3 py-2 border-b-2 border-gray-300 text-left leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                                    STATUS
                                </th>
                                <th
                                    class="px-3 py-2 border-b-2 border-gray-300 text-right leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                                    TOTAL AMOUNT
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($cards as $card)
                                <tr class="intro-x">
                                    <td class="px-3 py-1 border-b border-gray-500 whitespace-no-wrap">
                                        <div class="text-sm leading-5">
                                            {{ $card->obligation_number }}
                                        </div>
                                    </td>

                                    <td class="px-3 py-1 border-b border-gray-500">
                                        <div class="text-sm leading-5">
                                            {{ date('F j, Y', strtotime($card->created_at)) }}
                                        </div>
                                    </td>

                                    <td class="px-3 py-1 border-b border-gray-500">
                                        <div class="text-sm leading-5">
                                            @if ($card->voucher)
                                                <a href="{{ route('vouchers.show', $card->voucher->id) }}">
                                                    {{ $card->voucher->reference_number }} -
                                                    @money($card->voucher->amount ?? 0, 'PHP') <span class="text-red-400">|</span>
                                                    {{ $card->accounting_received_date }}
                                                </a>
                                            @endif
                                        </div>
                                    </td>

                                    <td class="px-3 py-1 border-b border-gray-500">
                                        <div class="text-sm leading-5">
                                            <a class="text-theme-1 dark:text-theme-10 truncate"
                                                @if ($card->payeeable_type == 'App\Models\Employee') href="{{ route('employees.show', $card->payeeable_id) }}"
                                                @elseif ($card->payeeable_type == 'App\Models\Creditor')
                                                    href="{{ route('creditors.show', $card->payeeable_id) }}" @endif>
                                                {{ $card->payeeable->name }}
                                            </a>
                                        </div>
                                    </td>

                                    <td class="px-3 py-1 border-b border-gray-500">
                                        <div class="text-sm leading-5">
                                            @php
                                                $itemCount = 1;
                                            @endphp

                                            @foreach ($card->cardItems as $cardItem)
                                                {{ $cardItem->chartOfAccount->name }}

                                                @if ($card->cardItems->count() > 1 && $itemCount < $card->cardItems->count())
                                                    @php
                                                        $itemCount += 1;
                                                    @endphp
                                                    |
                                                @endif
                                            @endforeach
                                        </div>
                                    </td>

                                    <td class="px-3 py-1 border-b border-gray-500">
                                        <div class="text-sm leading-5">
                                            @if ($card->modeOfPayment)
                                                <div
                                                    class="py-1 px-2 rounded-full text-xs bg-theme-9 text-white cursor-pointer font-medium text-center">
                                                    Paid</div>
                                            @else
                                                <div
                                                    class="py-1 px-2 rounded-full text-xs bg-theme-11 text-white cursor-pointer font-medium text-center">
                                                    Unpaid</div>
                                            @endif
                                        </div>
                                    </td>

                                    <td class="px-3 py-1 border-b border-gray-500 text-right">
                                        <div class="text-sm leading-5">
                                            @money($card->amount ?? 0, 'PHP')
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
                        <span class="text-3xl font-normal leading-normal">No summary transaction found.</span>
                    </div>
                    {{-- <img class="center" src="{{ asset('dist/images/document.png') }}"> --}}
                @endif
            </div>

            @if (method_exists($cards, 'links'))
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
            renderDateRangeInput();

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
                } else {
                    $('#process-printable-indicator').addClass('hidden');
                }
            });
        });


        $('#paymentStatus').on('change', function(e) {
            @this.set('paymentStatus', e.target.value);
        });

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
