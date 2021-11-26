<div>
    <div class="grid grid-cols-16">
        <div class="col-span-12 xxl:col-span-9 grid grid-cols-12">
            <div class="intro-y col-span-12 flex flex-wrap justify-between sm:flex-no-wrap items-center mt-5 mb-6">
                <div class="flex justify-start">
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
                <input data-daterange="true" class="datepicker text-center input form-control w-56 block">
            </div>
    
            <div class="col-span-12">
                <div class="intro-y overflow-auto lg:overflow-visible sm:mt-0">
                    <table class="table table-report sm:mt-2">
                        <thead>
                            <tr>
                                <th class="text-left">OBR No.</th>
                                <th class="text-left">DATE OF ENTRY</th>
                                <th class="text-left">VOUCHER No.</th>
                                <th class="text-left">VOUCHER DATE</th>
                                <th class="text-left">PAYEE</th>
                                <th class="text-left">PARTICULARS</th>
                                <th class="text-left">TOTAL AMOUNT</th>
                                <th class="text-right whitespace-no-wrap">ACTION</th>
                            </tr>
                        </thead>
                        @if ($cards->isNotEmpty())
                            <tbody>
                                @foreach ($cards as $card)
                                    <tr class="intro-x">
                                        <td class="text-left">{{ $card->obligation_number }}</td>
                                        <td class="text-left">{{ date('F j, Y', strtotime($card->obligation_number)) }}</td>
                                        <td class="text-left">{{ $card->disbursement_voucher_number }}</td>
                                        <td class="text-left">{{ $card->accounting_received_date }}</td>
                                        <td class="text-left">
                                            <a class="text-theme-1 dark:text-theme-10 truncate"
                                                @if ($card->payeeable_type == 'App\Models\Employee')
                                                    href="{{ route('employees.show', $card->payeeable_id) }}"
                                                @elseif ($card->payeeable_type == 'App\Models\Creditor')
                                                    href="{{ route('creditors.show', $card->payeeable_id) }}"
                                                @endif>
                                                {{ $card->payeeable->name }}
                                            </a>
                                        </td>
                                        <td class="text-left">
                                            @if ($card->chartOfAccount)
                                                {{ $card->chartOfAccount->name }}
                                            @endif
                                        </td>
                                        <td class="text-left">@money($card->amount ?? 0, 'PHP')</td>
                                        <td class="text-right">
                                            <div class="flex justify-end">
                                                @if ($card->tasks->first())
                                                    <a href="{{ route('cards.show', [$card->boards->first()->id, $card->tasks->first()->id, $card->id]) }}" class="mr-2">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-theme-11" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                        </svg>
                                                    </a>  
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        @endif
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
