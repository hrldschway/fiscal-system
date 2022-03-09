@if($incomingCards->count() > 0)
<div class="overflow-x-auto p-1">
    <div class="flex items-center justify-between w-full">
        <h2 class="intro-y text-xl font-medium mr-auto mt-2">Incoming Cards</h2>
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
    <table class="min-w-full">
        <thead>
            <tr>
                <th class="px-6 py-3 border-b-2 border-gray-300 text-left leading-4 text-blue-500 uppercase whitespace-no-wrap tracking-wider">
                    OBR
                </th>
                <th class="px-6 py-3 border-b-2 border-gray-300 text-left text-sm leading-4 text-blue-500 uppercase whitespace-no-wrap tracking-wider">
                    Payee
                </th>
                <th class="px-6 py-3 border-b-2 border-gray-300 text-left text-sm leading-4 text-blue-500 uppercase whitespace-no-wrap tracking-wider">
                    Responsibility Center
                </th>
                <th class="px-6 py-3 border-b-2 border-gray-300 text-left text-sm leading-4 text-blue-500 uppercase whitespace-no-wrap tracking-wider">
                    Chart of Account
                </th>
                <th class="px-6 py-3 border-b-2 border-gray-300 text-left text-sm leading-4 text-blue-500 uppercase whitespace-no-wrap tracking-wider">
                    Amount
                </th>
                <th class="px-6 py-3 border-b-2 border-gray-300 text-left text-sm leading-4 text-blue-500 uppercase whitespace-no-wrap tracking-wider">
                    Voucher #
                </th>
                <th class="px-6 py-3 border-b-2 border-gray-300 text-center text-sm leading-4 text-blue-500 uppercase whitespace-no-wrap tracking-wider">
                    Action
                </th>
            </tr>
        </thead>
        <tbody class="bg-transparent">
            @foreach ($incomingCards as $incomingCard)
                <tr>
                    <td class="px-6 py-1 border-b border-gray-500 whitespace-no-wrap">
                        <div class="text-sm leading-5 text-blue-900">
                            {{ $incomingCard->obligation_number }}
                        </div>
                    </td>

                    <td class="px-6 py-1 border-b border-gray-500">
                        <div class="text-sm leading-5 text-blue-900">
                            {{ $incomingCard->payeeable->name }}
                        </div>
                    </td>

                    <td class="px-6 py-1 border-b border-gray-500">
                        <div class="text-sm leading-5 text-blue-900">
                            {{ $incomingCard->responsibilityCenter->code . ' | ' . $incomingCard->responsibilityCenter->title }}
                        </div>
                    </td>

                    <td class="px-6 py-1 border-b border-gray-500">
                        <div class="text-sm leading-5 text-blue-900">
                            <div class="text-center"> 
                                <a href="javascript:;" data-toggle="modal" data-target="#basic-modal-preview-{{ $incomingCard->id }}" class="flex justify-center">
                                    View COA
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="feather feather-eye block ml-2 text-orange-500"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                </a> 
                            </div> 
                            <div id="basic-modal-preview-{{ $incomingCard->id }}" class="modal" tabindex="-1" aria-hidden="true"> 
                                <div class="modal-dialog flex justify-center mt-10"> 
                                    <div class="modal-content" style="width: 500px; background-color:white"> 
                                        <a data-dismiss="modal" href="javascript:;" class="flex justify-end p-2"> <i data-feather="x" class="w-8 h-8 text-red-500"></i> </a>
                                        <div class="modal-body px-5 pb-5 rounded flex flex-col">
                                            <span class="text-xl font-medium mb-2 text-center">{{ $incomingCard->payeeable->name }}</span>
                                            <ul>  
                                                @foreach ($incomingCard->cardItems as $cardItem)
                                                <li>
                                                    <span class="text-lg">&bull;</span>
                                                    {{ $cardItem->chartOfAccount->code . ' | ' . $cardItem->chartOfAccount->name }}
                                                </li>
                                                @endforeach
                                            </ul>
                                        </div> 
                                    </div> 
                                </div>
                            </div> 
                        </div>
                    </td>

                    <td class="px-6 py-1 border-b border-gray-500">
                        <div class="text-sm leading-5 text-blue-900">
                            @money($incomingCard->amount ?? 0, 'PHP')
                        </div>
                    </td>

                    <td class="px-6 py-1 border-b border-gray-500">
                        <div class="text-sm leading-5 text-blue-900 flex items-center">
                            @if ($incomingCard->voucher)
                                {{ $incomingCard->voucher->reference_number }} - @money($incomingCard->voucher->amount ?? 0, 'PHP')
                                @if ($board->department == App\Enums\Department::ACCOUNTING)
                                    <button wire:key="detach-voucher-{{ $incomingCard->voucher->id }}"
                                        wire:click="detachVoucher({{ $incomingCard->id }})" class="ml-1" title="Detach Voucher">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x-square block mx-auto text-red-600">
                                            <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                                            <line x1="9" y1="9" x2="15" y2="15"></line><line x1="15" y1="9" x2="9" y2="15"></line>
                                        </svg>
                                    </button>
                                @endif
                            @else
                                No voucher attached.
                            @endif
                        </div>
                    </td>

                    @if ($incomingCard->voucher)
                        <td wire:key="accept-button-{{ $incomingCard->id }}" class="px-6 py-1 whitespace-no-wrap border-b border-gray-500 text-right">
                            <button wire:click="acceptCard('{{ $incomingCard->id }}')" class="px-3 py-1 border-blue-500 border text-blue-500 rounded transition duration-300 mr-1 hover:bg-blue-700 hover:text-white focus:outline-none">
                                Accept
                            </button>
                        </td>
                    @else
                        <td class="px-6 py-1 whitespace-no-wrap border-b border-gray-500 text-right">
                            <a href="{{ route('vouchers.attachVoucher', [$board->id, $incomingCard->id]) }}" class="px-3 py-1 border-blue-500 border text-blue-500 rounded transition duration-300 mr-1 hover:bg-blue-700 hover:text-white focus:outline-none">
                                Attach Voucher
                            </a>
                        </td>
                    @endif
                </tr>
            @endforeach
        </tbody>
    </table>
    @if (method_exists($incomingCards, 'links'))
        <div class="flex flex-start mt-2">
            {{ $incomingCards->links() }}
        </div>
    @endif
</div>
@endif