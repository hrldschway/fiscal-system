<tr>
    <td class="responsibility-center-title">
        <div>
            <div class="font-bold small">
                Responsibility Center
            </div>
            <div class="font-bold small">
                FPP Code
            </div>
            <div class="font-bold small">
                Office / Department
            </div>
        </div>
    </td>
    <td class="text-left responsibility-center-values" colspan="4">
        <div>
            <div class="small">
                :
                {{ Str::upper(object_get($responsibilityCenter->responsibilityCenterType, 'name', null)) }}
            </div>
            <div class="small">
                : {{ $responsibilityCenter->code }}
            </div>
            <div class="small">
                : {{ $responsibilityCenter->title }}
            </div>
        </div>
    </td>
</tr>

@foreach ($allotmentClasses as $allotmentClass)
    <tr>
        <td colspan="5" class="text-left font-bold allotment-class">
            <span class="small">
                {{ $allotmentClass->class }}
            </span>
        </td>
    </tr>
    @php
        $augmentations = App\Models\Augmentation::where('source_responsibility_center_id', $responsibilityCenter->id)
            ->whereHas('sourceChartOfAccount', function ($query) use ($allotmentClass) {
                $query->where('allotment_class_id', $allotmentClass->id);
            })
            ->get();
    @endphp
    @foreach ($augmentations as $augmentation)
        <tr>
            <td class="augmentation-start text-center no-border" style="width: 15%">
                {{ date('F j, Y', strtotime($augmentation->date_entry)) }}
            </td>
            <td class="text-center no-border px-1" style="width: 25%">
                {{ $augmentation->sourceChartOfAccount->name }}<br />
                ({{ $augmentation->sourceChartOfAccount->code }})
            </td>
            <td class="text-center no-border px-1" style="width: 22%">
                {{ $augmentation->destinationResponsibilityCenter->title }}<br />
                ({{ $augmentation->destinationResponsibilityCenter->code }})
            </td>
            <td class="text-center no-border px-1" style="width: 22%">
                {{ $augmentation->destinationChartOfAccount->name }}<br />
                ({{ $augmentation->destinationChartOfAccount->code }})
            </td>
            <td class="text-right augmentation-end no-border" style="width: 16%">
                {{ number_format($augmentation->amount, 2) }}
            </td>
        </tr>
    @endforeach
    <tr>
        <td colspan="4" class="text-right">
            <span class="medium allotment-class-text">
                {{ $allotmentClass->class }}
            </span>
            <br />
            <span class="medium font-bold allotment-class-text">
                TOTAL {{ $responsibilityCenter->code }}
            </span>
            <br />
            <span class="medium font-bold">
                TOTAL
            </span>
        </td>
        <td colspan="1" class="text-right">
            <span class="medium">
                {{ number_format($augmentations->sum('amount'), 2) }}
            </span>
            <br>
            <span class="medium">
                {{ number_format($augmentations->sum('amount'), 2) }}
            </span>
            <br>
            <span class="medium">
                {{ number_format($augmentations->sum('amount'), 2) }}
            </span>
        </td>
    </tr>
@endforeach
