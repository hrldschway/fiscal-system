<div>
    <div class="intro-y flex justify-between w-full mt-8">
        <h2 class="text-lg font-medium text-gray-800 whitespace-no-wrap">
            Allotment Release Order Items
        </h2>

        <div>

            <a href="{{ route('allotmentReleaseOrders.addItem', $allotmentReleaseOrder->id) }}"
                class="button text-white bg-theme-1 shadow-md mr-2">Add Item</a>
            @if ($toApproveAroItemsCount && auth()->user()->hasAnyRole(['Super Admin', 'Budget Admin']))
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

    <div class="grid grid-cols-16 gap-6 overflow-x-auto">
        <div class="col-span-12 grid grid-cols-12 gap-6">
            <div class="col-span-12 sm:col-span-6 xl:col-span-12 intro-y">
                <table class="table table-report sm:mt-2">
                    <thead>
                        <tr style="font-size: 12px">
                            @if ($isSelectable)
                                <th>
                                    <input type="checkbox" wire:model="selectAll"
                                        class="input flex-none border border-gray-500"
                                        style="height: 13px; width:13px" />
                                </th>
                            @endif
                            <th class="text-left whitespace">
                                ID
                            </th>
                            <th class="text-left whitespace">
                                Object of Expenditures
                            </th>
                            <th class="text-left whitespace">
                                Total Appropriation
                            </th>
                            <th class="text-left whitespace">
                                Reserved
                            </th>
                            <th class="text-left whitespace">
                                Net Program
                            </th>
                            <th class="text-left whitespace">
                                Prior Release
                            </th>
                            <th class="text-left whitespace">
                                This Release
                            </th>
                            <th class="text-left whitespace">
                                Total Release
                            </th>
                            <th class="text-left whitespace">
                                Balance Appropriation
                            </th>
                            <th class="text-left whitespace">
                                State
                            </th>
                            <th class="text-right whitespace">
                                Action
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($allotmentReleaseOrderItems as $allotmentReleaseOrderItem)
                            <tr class="intro-x" style="font-size: 12px">
                                @if ($isSelectable)
                                    <td>
                                        @if ($allotmentReleaseOrderItem->state == App\Enums\AroState::FOR_APPROVAL)
                                            <input type="checkbox" wire:model="selectedAllotmentReleaseOrderItems"
                                                wire:key="aro-item-{{ $allotmentReleaseOrderItem->id }}"
                                                value="{{ $allotmentReleaseOrderItem->id }}"
                                                class="input flex-none border border-gray-500"
                                                style="height: 13px; width:13px" />
                                        @endif
                                    </td>
                                @endif

                                <td class="text-left">
                                    {{ $allotmentReleaseOrderItem->id }}
                                </td>

                                <td class="text-left">
                                    <a href="{{ route('chartOfAccounts.show', $allotmentReleaseOrderItem->chartOfAccount->id) }}"
                                        class="text-theme-1 dark:text-theme-10 truncate">
                                        {{ object_get($allotmentReleaseOrderItem->chartOfAccount, 'code', null) }}
                                        ({{ object_get($allotmentReleaseOrderItem->chartOfAccount, 'name', null) }})
                                    </a>
                                </td>

                                <td class="text-left">
                                    @money($allotmentReleaseOrderItem->total_appropriation, 'PHP')
                                </td>

                                <td class="text-left">
                                    @money($allotmentReleaseOrderItem->reserved, 'PHP')
                                </td>

                                <td class="text-left">
                                    @money($allotmentReleaseOrderItem->net_program, 'PHP')
                                </td>

                                <td class="text-left">
                                    @money($allotmentReleaseOrderItem->prior_release ?? 0, 'PHP')
                                </td>

                                <td class="text-left">
                                    @money($allotmentReleaseOrderItem->present_release ?? 0, 'PHP')
                                </td>

                                <td class="text-left">
                                    @money($allotmentReleaseOrderItem->total_release ?? 0, 'PHP')
                                </td>

                                <td class="text-left">
                                    @money($allotmentReleaseOrderItem->balance_appropriation ?? 0, 'PHP')
                                </td>

                                <td class="text-left" style="font-size: 12px">
                                    {{ $allotmentReleaseOrderItem->state }}
                                </td>

                                <td class="text-center">
                                    @can('allotment_release_order_items_edit')
                                        @if (Auth::user()->hasAnyRole(['Super Admin', 'Budget Admin']) && ($allotmentReleaseOrderItem->state == App\Enums\AroState::FOR_APPROVAL || $allotmentReleaseOrderItem->state == App\Enums\AroState::DELETED))
                                            <div class="flex items-center">
                                                <svg wire:click="approved({{ $allotmentReleaseOrderItem->id }})"
                                                    xmlns="http://www.w3.org/2000/svg"
                                                    class="h-5 w-5 text-blue-600 cursor-pointer mr-1" title="Approved"
                                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M5 13l4 4L19 7" />
                                                </svg>
                                                <svg wire:click="rejected({{ $allotmentReleaseOrderItem->id }})"
                                                    xmlns="http://www.w3.org/2000/svg"
                                                    class="h-5 w-5 text-red-600 cursor-pointer" title="Rejected" fill="none"
                                                    viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                            </div>
                                        @endif

                                        @if ($allotmentReleaseOrderItem->state == App\Enums\AroState::REJECTED)
                                            <a
                                                href="{{ route('allotmentReleaseOrders.editItem', [$allotmentReleaseOrder->id, $allotmentReleaseOrderItem->id]) }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-orange-600"
                                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </a>
                                        @endif
                                    @endcan

                                    @can('allotment_release_order_items_show')
                                        @if ($allotmentReleaseOrderItem->state == App\Enums\AroState::APPROVED)
                                            <a
                                                href="{{ route('allotmentReleaseOrders.itemTransactions', [$allotmentReleaseOrder->id,$allotmentReleaseOrderItem->id]) }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-theme-11"
                                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                                    </path>
                                                </svg>
                                            </a>
                                        @endif
                                    @endcan
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="text-blue-700" style="font-size: 13px">
                            <th></th>
                            <th class="text-center text-lg">Total</th>
                            <th>@money($totalAppropriation, 'PHP')</th>
                            <th>@money($reserved, 'PHP')</th>
                            <th>@money($netProgram, 'PHP')</th>
                            <th>@money($priorRelease, 'PHP')</th>
                            <th>@money($presentRelease, 'PHP')</th>
                            <th>@money($totalRelease, 'PHP')</th>
                            <th>@money($balanceAppropriation, 'PHP')</th>
                            <th></th>
                            <th></th>
                        </tr>
                    </tfoot>
                </table>
                @if (method_exists($allotmentReleaseOrderItems, 'links'))
                    <div class="flex justify-center">
                        {{ $allotmentReleaseOrderItems->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
