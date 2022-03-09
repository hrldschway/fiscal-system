<div>
    <tr>
        <td class="text-left">
            <div class="grid grid-flow-row auto-rows-max">
                <div class="font-bold italic">
                    {{ Str::upper($allotmentClass->class) }}
                </div>
                @foreach ($chartOfAccounts as $chartOfAccount)
                    <div class="ml-4">
                        {{ $chartOfAccount->name }}
                    </div>
                    @php $allotmentReleaseOrderItems = $this->getAllotmentReleaseOrderItems($chartOfAccount) @endphp
                    @foreach ($allotmentReleaseOrderItems as $allotmentReleaseOrderItem)
                        <div class="ml-8">
                            {{ $allotmentReleaseOrderItem->allotmentReleaseOrder->date_of_issue }}
                        </div>
                    @endforeach
                    <div>&nbsp;</div>
                @endforeach
            </div>
        </td>
        <td class="text-center">
            <div class="grid grid-flow-row auto-rows-max">
                <div>&nbsp;</div>
                @foreach ($chartOfAccounts as $chartOfAccount)
                    <div class="ml-4">&nbsp;</div>
                    @php $allotmentReleaseOrderItems = $this->getAllotmentReleaseOrderItems($chartOfAccount) @endphp
                    @foreach ($allotmentReleaseOrderItems as $allotmentReleaseOrderItem)
                        <div>
                            {{ object_get($allotmentReleaseOrderItem, 'reference_no', 'Reference No.') }}
                        </div>
                    @endforeach
                    <div>&nbsp;</div>
                @endforeach
            </div>
        </td>
        <td class="text-center">
            <div class="grid grid-flow-row auto-rows-max">
                <div>&nbsp;</div>
                @foreach ($chartOfAccounts as $chartOfAccount)
                    <div class="ml-4">&nbsp;</div>
                    @php $allotmentReleaseOrderItems = $this->getAllotmentReleaseOrderItems($chartOfAccount) @endphp
                    @foreach ($allotmentReleaseOrderItems as $allotmentReleaseOrderItem)
                        <div>
                            <a href="{{ route('allotmentReleaseOrders.show', $allotmentReleaseOrderItem->allotment_release_order_id) }}"
                                target="_blank">
                                {{ Str::title(Str::snake(class_basename($allotmentReleaseOrderItem->allotmentReleaseOrder), ' ')) }}
                            </a>
                        </div>
                    @endforeach
                    <div>&nbsp;</div>
                @endforeach
            </div>
        </td>
        <td class="text-right">
            <div class="grid grid-flow-row auto-rows-max">
                <div>&nbsp;</div>
                @foreach ($chartOfAccounts as $chartOfAccount)
                    <div class="ml-4">&nbsp;</div>
                    @php $allotmentReleaseOrderItems = $this->getAllotmentReleaseOrderItems($chartOfAccount) @endphp
                    @foreach ($allotmentReleaseOrderItems as $allotmentReleaseOrderItem)
                        <div>
                            ₱{{ number_format($allotmentReleaseOrderItem->total_release, 2) }}
                        </div>
                    @endforeach
                    @php
                        $allotmentReleaseOrderItemTotalRelease = $chartOfAccount
                            ->allotmentReleaseOrderItems()
                            ->whereHas('allotmentReleaseOrder', function ($query) use ($startDate, $endDate) {
                                $query->whereBetween('date_of_issue', [$startDate, $endDate]);
                            })
                            ->sum('total_release');
                    @endphp
                    <div>
                        Total {{ $chartOfAccount->code }}:
                        ₱{{ number_format($allotmentReleaseOrderItemTotalRelease, 2) }}
                    </div>
                @endforeach
            </div>
        </td>
    </tr>

    @if (method_exists($chartOfAccounts, 'links'))
        <tr>
            <td colspan="4">
                <div class="flex justify-center">
                    {{ $chartOfAccounts->links() }}
                </div>
            </td>
        </tr>
    @endif
</div>
