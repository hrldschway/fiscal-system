<div>
    <div class="intro-y flex mt-8">
        <h2 class="text-lg font-medium text-gray-700 whitespace-no-wrap">
            Allotment Release Order Items
        </h2>
    </div>

    <div class="grid grid-cols-16 gap-6 mt-3">
        <div class="col-span-12 xxl:col-span-9 grid grid-cols-12 gap-6">
            <div class="col-span-12 sm:col-span-6 xl:col-span-12 intro-y">
                <table class="table table-report sm:mt-2">
                    <thead>
                        <tr>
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
                            <tr class="intro-x">
                                <td class="text-left">
                                    {{ object_get($allotmentReleaseOrderItem->chartOfAccount, 'code', null) }}
                                    ({{ object_get($allotmentReleaseOrderItem->chartOfAccount, 'name', null) }})
                                </td>
                                <td class="text-left">
                                    {{ $allotmentReleaseOrderItem->total_appropriation }}
                                </td>
                                <td class="text-left">
                                    {{ $allotmentReleaseOrderItem->reserved }}
                                </td>
                                <td class="text-left">
                                    {{ $allotmentReleaseOrderItem->net_program }}
                                </td>
                                <td class="text-left">
                                    {{ $allotmentReleaseOrderItem->prior_release }}
                                </td>
                                <td class="text-left">
                                    {{ $allotmentReleaseOrderItem->present_release }}
                                </td>
                                <td class="text-left">
                                    {{ $allotmentReleaseOrderItem->total_release }}
                                </td>
                                <td class="text-left">
                                    {{ $allotmentReleaseOrderItem->balance_appropriation }}
                                </td>
                                <td class="text-left">
                                    {{ $allotmentReleaseOrderItem->state }}
                                </td>
                                <td class="text-right">
                                    @if (
                                        $allotmentReleaseOrderItem->state == App\Enums\AroState::FOR_APPROVAL || 
                                        $allotmentReleaseOrderItem->state == App\Enums\AroState::APPROVED ||
                                        $allotmentReleaseOrderItem->state == App\Enums\AroState::DELETED
                                        )
                                        <div class="flex items-center">
                                            <button wire:click="approved({{ $allotmentReleaseOrderItem->id }})" class="button bg-blue-600 text-white mr-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                </svg>
                                            </button>
                                            <button wire:click="rejected({{ $allotmentReleaseOrderItem->id }})" class="button bg-red-600 text-white">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                            </button>
                                        </div>
                                    @endif
                                    @if ($allotmentReleaseOrderItem->state == App\Enums\AroState::REJECTED)
                                        <a href="{{ route('allotmentReleaseOrders.editItem', [$allotmentReleaseOrder->id, $allotmentReleaseOrderItem->id]) }}">
                                            <button class="bg-green-500 button text-white" title="Update this release amount">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                  </svg>
                                            </button>
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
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
