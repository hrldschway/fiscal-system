<div>
    <div class="intro-y flex justify-between w-full mt-8">
        <h2 class="text-lg font-medium text-gray-800 whitespace-no-wrap">
            Allotment Release Order Items
        </h2>

        <div>

            <a href="{{ route('allotmentReleaseOrders.addItem', $allotmentReleaseOrder->id) }}">
                <button class="button text-white bg-theme-1 shadow-md mr-2">
                    Add Item
                </button>
            </a>
            @if (
                $toApproveAroItemsCount &&
                    auth()->user()->hasAnyRole(['Super Admin', 'Budget Admin']))
                @if (!$isSelectable)
                    <button wire:click="approveAll" class="button text-white bg-theme-1 shadow-md mr-2">
                        Approve All
                    </button>
                    <button wire:click="selectItems" class="button text-black bg-theme-8 shadow-md mr-2">
                        Select Items
                    </button>
                @else
                    <button wire:click="approveMarked"
                        class="button text-white bg-theme-1 shadow-md mr-2
                            @if (empty($selectedAllotmentReleaseOrderItems)) cursor-not-allowed @endif"
                        @if (empty($selectedAllotmentReleaseOrderItems)) disabled @endif>
                        Approve Marked
                    </button>
                    <button wire:click="cancelSelect" class="button text-white bg-theme-6 shadow-md mr-2">
                        Cancel
                    </button>
                @endif
            @endif
        </div>

    </div>

    <div class="col-span-12 mt-6 intro-y">
        <div class="bg-white rounded-md overflow-x-auto box" style="border: 12px solid white">
            <table class="min-w-full">
                <thead>
                    <tr>
                        @if ($isSelectable)
                            <th
                                class="px-3 py-2 border-b-2 border-gray-300 text-xs text-left leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                                <input type="checkbox" wire:model="selectAll"
                                    class="input flex-none border border-gray-500" style="height: 13px; width:13px" />
                            </th>
                        @endif
                        <th
                            class="text-xs px-3 py-2 border-b-2 border-gray-300 text-left leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                            ID
                        </th>
                        <th
                            class="text-xs px-3 py-2 border-b-2 border-gray-300 text-left leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                            OBJECT OF EXPENDITURES
                        </th>
                        <th
                            class="text-xs px-3 py-2 border-b-2 border-gray-300 text-left leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                            TOTAL APPROPRIATION
                        </th>
                        <th
                            class="text-xs px-3 py-2 border-b-2 border-gray-300 text-left leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                            RESERVED
                        </th>
                        <th
                            class="text-xs px-3 py-2 border-b-2 border-gray-300 text-left leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                            NET PROGRAM
                        </th>
                        <th
                            class="text-xs px-3 py-2 border-b-2 border-gray-300 text-left leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                            PRIOR RELEASE
                        </th>
                        <th
                            class="text-xs px-3 py-2 border-b-2 border-gray-300 text-left leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                            THIS RELEASE
                        </th>
                        <th
                            class="text-xs px-3 py-2 border-b-2 border-gray-300 text-left leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                            TOTAL RELEASE
                        </th>
                        <th
                            class="text-xs px-3 py-2 border-b-2 border-gray-300 text-left leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                            BALANCE APPROPRIATION
                        </th>
                        <th
                            class="text-xs px-3 py-2 border-b-2 border-gray-300 text-left leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                            STATE
                        </th>
                        <th
                            class="text-xs px-3 py-2 border-b-2 border-gray-300 text-right leading-4 text-gray-600 uppercase whitespace-no-wrap tracking-wider">
                            ACTION
                        </th>
                    </tr>
                </thead>
                @if ($allotmentReleaseOrderItems->isNotEmpty())
                    <tbody>
                        @foreach ($allotmentReleaseOrderItems as $allotmentReleaseOrderItem)
                            <tr class="intro-x">
                                @if ($isSelectable)
                                    <td class="px-3 py-1 border-b border-gray-500 whitespace-no-wrap text-xs">
                                        @if ($allotmentReleaseOrderItem->state == App\Enums\AroState::FOR_APPROVAL)
                                            <input type="checkbox" wire:model="selectedAllotmentReleaseOrderItems"
                                                wire:key="aro-item-{{ $allotmentReleaseOrderItem->id }}"
                                                value="{{ $allotmentReleaseOrderItem->id }}"
                                                class="input flex-none border border-gray-500"
                                                style="height: 13px; width:13px" />
                                        @endif
                                    </td>
                                @endif
                                <td class="px-3 py-1 border-b border-gray-500 whitespace-no-wrap">
                                    <div class="text-xs leading-5">
                                        {{ $allotmentReleaseOrderItem->id }}
                                    </div>
                                </td>

                                <td class="px-3 py-1 border-b border-gray-500 whitespace-no-wrap">
                                    <div class="text-xs leading-5">
                                        <a href="{{ route('chartOfAccounts.show', $allotmentReleaseOrderItem->chartOfAccount->id) }}"
                                            class="text-blue-600">
                                            {{ object_get($allotmentReleaseOrderItem->chartOfAccount, 'code', null) }}
                                            ({{ object_get($allotmentReleaseOrderItem->chartOfAccount, 'name', null) }})
                                        </a>
                                    </div>
                                </td>

                                <td class="px-3 py-1 border-b border-gray-500 whitespace-no-wrap">
                                    <div class="text-xs leading-5">
                                        @money($allotmentReleaseOrderItem->total_appropriation, 'PHP')
                                    </div>
                                </td>

                                <td class="px-3 py-1 border-b border-gray-500 whitespace-no-wrap">
                                    <div class="text-xs leading-5">
                                        @money($allotmentReleaseOrderItem->reserved, 'PHP')
                                    </div>
                                </td>

                                <td class="px-3 py-1 border-b border-gray-500 whitespace-no-wrap">
                                    <div class="text-xs leading-5">
                                        @money($allotmentReleaseOrderItem->net_program, 'PHP')
                                    </div>
                                </td>

                                <td class="px-3 py-1 border-b border-gray-500 whitespace-no-wrap">
                                    <div class="text-xs leading-5">
                                        @money($allotmentReleaseOrderItem->prior_release ?? 0, 'PHP')
                                    </div>
                                </td>

                                <td class="px-3 py-1 border-b border-gray-500 whitespace-no-wrap">
                                    <div class="text-xs leading-5">
                                        @money($allotmentReleaseOrderItem->present_release ?? 0, 'PHP')
                                    </div>
                                </td>

                                <td class="px-3 py-1 border-b border-gray-500 whitespace-no-wrap">
                                    <div class="text-xs leading-5">
                                        @money($allotmentReleaseOrderItem->total_release ?? 0, 'PHP')
                                    </div>
                                </td>

                                <td class="px-3 py-1 border-b border-gray-500 whitespace-no-wrap">
                                    <div class="text-xs leading-5">
                                        @money($allotmentReleaseOrderItem->balance_appropriation ?? 0, 'PHP')
                                    </div>
                                </td>

                                <td class="px-3 py-1 border-b border-gray-500 whitespace-no-wrap">
                                    <div class="text-xs leading-5">
                                        {{ $allotmentReleaseOrderItem->state }}
                                    </div>
                                </td>

                                <td class="px-3 py-1 border-b border-gray-500">
                                    <div class="flex justify-end">
                                        @can('allotment_release_order_items_edit')
                                            @if (Auth::user()->hasAnyRole(['Super Admin', 'Budget Admin']) &&
                                                    ($allotmentReleaseOrderItem->state == App\Enums\AroState::FOR_APPROVAL ||
                                                        $allotmentReleaseOrderItem->state == App\Enums\AroState::DELETED))
                                                <div class="flex items-center">
                                                    <svg wire:click="approved({{ $allotmentReleaseOrderItem->id }})"
                                                        xmlns="http://www.w3.org/2000/svg"
                                                        class="h-5 w-5 text-blue-600 cursor-pointer mr-1" title="Approved"
                                                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M5 13l4 4L19 7" />
                                                    </svg>
                                                    <svg wire:click="rejected({{ $allotmentReleaseOrderItem->id }})"
                                                        xmlns="http://www.w3.org/2000/svg"
                                                        class="h-5 w-5 text-red-600 cursor-pointer" title="Rejected"
                                                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                    </svg>
                                                </div>
                                            @endif

                                            @if ($allotmentReleaseOrderItem->state == App\Enums\AroState::REJECTED)
                                                <a
                                                    href="{{ route('allotmentReleaseOrders.editItem', [$allotmentReleaseOrder->id, $allotmentReleaseOrderItem->id]) }}">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-orange-600"
                                                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="1"
                                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                    </svg>
                                                </a>
                                            @endif
                                        @endcan

                                        @can('allotment_release_order_items_show')
                                            @if ($allotmentReleaseOrderItem->state == App\Enums\AroState::APPROVED)
                                                @if ($allotmentReleaseOrderItem->balance_appropriation < 0)
                                                    <a
                                                        href="{{ route('allotmentReleaseOrders.editItem', [$allotmentReleaseOrder->id, $allotmentReleaseOrderItem->id]) }}">
                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                            class="h-5 w-5 text-orange-600" fill="none"
                                                            viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="1"
                                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                        </svg>
                                                    </a>
                                                @endif
                                                <a
                                                    href="{{ route('allotmentReleaseOrders.itemTransactions', [$allotmentReleaseOrder->id, $allotmentReleaseOrderItem->id]) }}">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-theme-11"
                                                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="1" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="1"
                                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                                        </path>
                                                    </svg>
                                                </a>

                                                <button
                                                    wire:click="showEditAroItemForm({{ $allotmentReleaseOrderItem->id }})"
                                                    class="btn btn-primary">
                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                        class="h-5 w-5 text-orange-600" fill="none"
                                                        viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="1"
                                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                    </svg>
                                                </button>

                                                <button
                                                    wire:click="confirmDeleteAroItem({{ $allotmentReleaseOrderItem->id }})"
                                                    class="btn btn-primary">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-theme-11"
                                                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="1"
                                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                        </path>
                                                    </svg>
                                                </button>
                                            @endif
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="-intro-x" style="font-size: 13px">
                            <th class="px-3 py-1 whitespace-no-wrap text-left text-blue-600"></th>
                            <th class="text-center px-3 py-1 whitespace-no-wrap text-sm font-bold">Total</th>
                            <th class="px-3 py-1 whitespace-no-wrap text-left text-blue-600">@money($totalAppropriation, 'PHP')</th>
                            <th class="px-3 py-1 whitespace-no-wrap text-left text-blue-600">@money($reserved, 'PHP')
                            </th>
                            <th class="px-3 py-1 whitespace-no-wrap text-left text-blue-600">@money($netProgram, 'PHP')
                            </th>
                            <th class="px-3 py-1 whitespace-no-wrap text-left text-blue-600">@money($priorRelease, 'PHP')</th>
                            <th class="px-3 py-1 whitespace-no-wrap text-left text-blue-600">@money($presentRelease, 'PHP')</th>
                            <th class="px-3 py-1 whitespace-no-wrap text-left text-blue-600">@money($totalRelease, 'PHP')</th>
                            <th class="px-3 py-1 whitespace-no-wrap text-left text-blue-600">
                                @money($balanceAppropriation, 'PHP')</th>
                            <th class="px-3 py-1 whitespace-no-wrap text-left text-blue-600"></th>
                            <th class="px-3 py-1 whitespace-no-wrap text-left text-blue-600"></th>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>

        @if (method_exists($allotmentReleaseOrderItems, 'links'))
            <div class="flex justify-center mt-3">
                {{ $allotmentReleaseOrderItems->links() }}
            </div>
        @endif
    </div>

</div>
