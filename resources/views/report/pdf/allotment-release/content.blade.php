<tr>
    <td class="text-left">
        <div class="grid grid-flow-row auto-rows-max">
            <div class="font-bold">
                {{ Str::upper(object_get($responsibilityCenter->responsibilityCenterType, 'name', null)) }}
            </div>
            <div class="font-bold">
                {{ $responsibilityCenter->code }}
            </div>
            <div>
                {{ $responsibilityCenter->title }}
            </div>
        </div>
    </td>
    <td colspan="3"></td>
</tr>
@foreach ($allotmentClasses as $allotmentClassKey => $chartOfAccounts)
    @php $allotmentClass = App\Models\AllotmentClass::find($allotmentClassKey) @endphp
    <tr class="border-color-gray">
        <td class="border-color-gray" colspan="4">
            <div class="font-bold italic">
                {{ Str::upper($allotmentClass->class) }}
            </div>
        </td>
        @foreach ($chartOfAccounts as $chartOfAccount)
        <tr>
            <td class="border-color-gray" colspan="4">
                {{ $chartOfAccount->name }}
                @php
                    $allotmentReleaseOrderItems = $chartOfAccount->allotmentReleaseOrderItems()
                    ->whereHas('allotmentReleaseOrder', function ($query) use($responsibilityCenter, $startDate, $endDate) {
                        $query->where('responsibility_center_id', $responsibilityCenter->id)
                            ->whereBetween('date_of_issue', [$startDate, $endDate]);
                    })->get();
                @endphp
                @foreach ($allotmentReleaseOrderItems as $allotmentReleaseOrderItem)
                <tr>
                    <td class="border-color-gray border-right-gray" style="width: 50%">
                        <div class="ml-8 font-small">
                            {{ $allotmentReleaseOrderItem->allotmentReleaseOrder->date_of_issue }}
                        </div>
                    </td>
                    <td class="text-center border-color-gray border-right-gray" style="width: 15%">
                        <div class="font-small">
                            {{ object_get($allotmentReleaseOrderItem, 'reference_no', 'Reference No.') }}
                        </div>
                    </td>
                    <td class="text-center border-color-gray border-right-gray" style="width: 15%">
                        <div class="font-small">
                            {{ Str::title(Str::snake(class_basename($allotmentReleaseOrderItem->allotmentReleaseOrder), ' ')) }}
                        </div>
                    </td>
                    <td class="text-right border-left-gray border-color-gray" style="width: 20%">
                        <div class="font-small">
                            {{ number_format($allotmentReleaseOrderItem->present_release, 2) }}
                        </div>
                    </td>
                </tr>
                @endforeach
            </td>
        </tr>
        <tr>
            <td colspan="4" class="border-color-gray text-right">
                <div class="font-bold font-small">
                    Total {{ $chartOfAccount->code }}:
                    {{ number_format($allotmentReleaseOrderItems->sum('present_release'), 2) }}
                </div>
            </td>
        </tr>
        @endforeach
    </tr>
@endforeach
