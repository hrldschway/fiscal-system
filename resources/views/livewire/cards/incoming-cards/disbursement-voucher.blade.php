@if($incomingCards->count() > 0)
<div class="overflow-x-auto">
    <h2 class="intro-y text-xl font-medium mr-auto mt-2">Incoming Cards</h2>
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
                            {{ $incomingCard->chartOfAccount->code . ' | ' . $incomingCard->chartOfAccount->name }}
                        </div>
                    </td>

                    <td class="px-6 py-1 border-b border-gray-500">
                        <div class="text-sm leading-5 text-blue-900">
                            @money($incomingCard->amount ?? 0, 'PHP')
                        </div>
                    </td>

                    <td class="px-6 py-1 border-b border-gray-500">
                        <div class="text-sm leading-5 text-blue-900">
                            @if ($incomingCard->voucher)
                                {{ $incomingCard->voucher->reference_number }} - @money($incomingCard->voucher->amount ?? 0, 'PHP')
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
</div>
@endif