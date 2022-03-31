<tr>
    <td class="text-left no-right-border">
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
    <td colspan="4"></td>
</tr>
@php $appropriationAdjustments = App\Http\Livewire\Report\AppropriationAdjustments::getAppropriationAdjustmentByResponsibilityCenter(
        $responsibilityCenter->id, $allotmentClassId, $chartOfAccountId, $startDate, $endDate
    );
@endphp
@foreach ($appropriationAdjustments as $appropriationAdjustment)
    <tr>
        <td class="text-left font-small">
            {{ date('F j, Y', strtotime($appropriationAdjustment->date_of_entry)) }}
        </td>
        <td class="text-center font-small">
            {{ $appropriationAdjustment->reference }}
        </td>
        <td class="text-center font-small">
            {{ $appropriationAdjustment->chartOfAccount->name }} -
            {{ $appropriationAdjustment->chartOfAccount->code }}
        </td>
        <td class="text-right font-small">{{ number_format($appropriationAdjustment->amount, 2) }}</td>
        <td class="text-center font-small">{{ $appropriationAdjustment->reference_number }}</td>
    </tr>
@endforeach
