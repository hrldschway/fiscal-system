<div>
    <div class="flex flex-col sm:flex-row items-center p-5 border-b border-gray-200">
        <h2 class="font-medium text-base mr-auto">
            Appropriation Adjustment Transactions
        </h2>
    </div>

    <div class="col-span-12 intro-y">
        <div class="bg-white rounded-md overflow-x-auto box" style="border: 12px solid white">
            <table class="min-w-full">
                <thead>
                    <tr>
                        <th class="px-3 py-2 border-b-2 border-gray-300 text-left leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                            DATE ENTRY
                        </th>
                        <th class="px-3 py-2 border-b-2 border-gray-300 text-left text-sm leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                            REFERENCE
                        </th>
                        <th class="px-3 py-2 border-b-2 border-gray-300 text-left text-sm leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                            AUGMENTATION
                        </th>
                        <th class="px-3 py-2 border-b-2 border-gray-300 text-left text-sm leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                            AMOUNT
                        </th>
                        <th class="px-3 py-2 border-b-2 border-gray-300 text-right text-sm leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                            USER
                        </th>
                    </tr>
                </thead>
                @if ($appropriationAdjustmentTransactions->isNotEmpty())
                    <tbody>
                        @foreach ($appropriationAdjustmentTransactions as $appropriationAdjustmentTransaction)
                            <tr class="intro-x">
                                <td class="px-3 py-1 border-b border-gray-500 whitespace-no-wrap">
                                    <div class="text-sm leading-5">
                                        {{ date('F j, Y', strtotime($appropriationAdjustmentTransaction->date_of_entry)) }}
                                    </div>
                                </td>
            
                                <td class="px-3 py-1 border-b border-gray-500 whitespace-no-wrap">
                                    <div class="text-sm leading-5">
                                        {{ $appropriationAdjustmentTransaction->reference }}
                                    </div>
                                </td>

                                <td class="px-3 py-1 border-b border-gray-500 whitespace-no-wrap">
                                    <div class="text-sm leading-5">            
                                        @if ($appropriationAdjustmentTransaction->augmentation)
                                            <a href="{{ route('augmentations.show', $appropriationAdjustmentTransaction->augmentation->id) }}" class="text-blue-600">
                                                {{ $appropriationAdjustmentTransaction->augmentation->reference_number }}
                                            </a>
                                        @endif
                                    </div>
                                </td>

                                <td class="px-3 py-1 border-b border-gray-500 whitespace-no-wrap">
                                    <div class="text-sm leading-5">
                                        @money($appropriationAdjustmentTransaction->amount ?? 0, 'PHP')
                                    </div>
                                </td>

                                <td class="px-3 py-1 border-b border-gray-500 whitespace-no-wrap text-right">
                                    <div class="text-sm leading-5">
                                        {{ $appropriationAdjustmentTransaction->user->name }}
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                @endif
            </table>
        </div>

        @if(method_exists($appropriationAdjustmentTransactions, 'links'))
            <div class="flex justify-center mt-3"> 
                {{ $appropriationAdjustmentTransactions->links() }}
            </div>
        @endif
    </div>

</div>
