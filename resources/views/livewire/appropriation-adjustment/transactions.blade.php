<div>
    <div class="flex flex-col sm:flex-row items-center p-5 border-b border-gray-200">
        <h2 class="font-medium text-base mr-auto">
            Appropriation Adjustment Transactions
        </h2>
    </div>

    <div class="p-5 overflow-x-auto" id="basic-table">
        <div class="preview" style="display: block; opacity: 1;">
            <div class="overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr>
                            <th class="border-b-2 dark:border-dark-5 whitespace-nowrap">Date Entry</th>
                            <th class="border-b-2 dark:border-dark-5 whitespace-nowrap">Reference</th>
                            <th class="border-b-2 dark:border-dark-5 whitespace-nowrap">Augmentation</th>
                            <th class="border-b-2 dark:border-dark-5 whitespace-nowrap">Amount</th>
                            <th class="border-b-2 dark:border-dark-5 whitespace-nowrap">User</th>
                        </tr>
                    </thead>
                    @if ($appropriationAdjustmentTransactions->isNotEmpty())
                        <tbody>
                            @foreach ($appropriationAdjustmentTransactions as $appropriationAdjustmentTransaction)
                                <tr>
                                    <td class="border-b dark:border-dark-5">
                                        {{ $appropriationAdjustmentTransaction->appropriationAdjustment->date_of_entry }}
                                    </td>
                                    
                                    <td class="border-b dark:border-dark-5">
                                        {{ $appropriationAdjustmentTransaction->reference }}
                                    </td>

                                    <td class="border-b dark:border-dark-5">
                                        @if ($appropriationAdjustmentTransaction->augmentation)
                                            <a href="{{ route('augmentations.show', $appropriationAdjustmentTransaction->augmentation->id) }}" class="text-theme-1 dark:text-theme-10 truncate">
                                                {{ $appropriationAdjustmentTransaction->augmentation->reference_number }}
                                            </a>
                                        @endif
                                    </td>

                                    <td class="border-b dark:border-dark-5">
                                        @if ($appropriationAdjustmentTransaction->augmentation && $appropriationAdjustmentTransaction->state == 'Subtract')
                                            -
                                        @endif
                                        @money($appropriationAdjustmentTransaction->amount ?? 0, 'PHP')
                                    </td>

                                    <td class="border-b dark:border-dark-5">
                                        {{ $appropriationAdjustmentTransaction->user->name }}
                                    </td>

                                    {{-- <td class="border-b dark:border-dark-5 text-right">
                                        <div class="flex justify-end">
                                            <a href="{{ route('responsibilityCenters.show', $responsibilityCenter->id) }}" class="mr-2">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-theme-11" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                            </a>

                                            <a href="{{ route('responsibilityCenters.edit', ['from' => url()->current(), $responsibilityCenter->id]) }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-theme-11" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </a>

                                            <form action="{{ route('responsibilityCenters.destroy', ['from' => url()->current(), $responsibilityCenter->id]) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                
                                                <button type="submit" class="ml-2">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-theme-11" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td> --}}
                                </tr>
                            @endforeach
                        </tbody>
                    @endif
                </table>

                @if(method_exists($appropriationAdjustmentTransactions, 'links'))
                    <div class="flex  flex-start"> 
                        {{ $appropriationAdjustmentTransactions->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
