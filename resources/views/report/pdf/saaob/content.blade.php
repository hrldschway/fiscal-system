@if($showResponsibilityCenterType)
    <tr>
        <td>
            <div class="font-bold">
                {{ Str::upper(object_get($responsibilityCenter->responsibilityCenterType, 'name', null)) }}
            </div>
        </td>
        <td colspan="6"></td>
    </tr>
@endif
<tr>
    <td class="text-left">
        <div>
            <div class="font-bold">
                {{ $responsibilityCenter->code }}
            </div>
            <div>
                {{ $responsibilityCenter->title }}
            </div>
        </div>
    </td>
    <td colspan="6"></td>
</tr>

@php
    $totalAppropriation = 0;
    $totalAllotment = 0;
    $totalObligation = 0;
    $totalAppropriationBalance = 0;
    $totalAllotmentBalance = 0;
@endphp

@php
    $selectedAllotmentClass = App\Models\AllotmentClass::find(request()->allotmentClassId);
    $dateRange = $startDate && $endDate ? ['startDate' => $startDate, 'endDate' => $endDate] : [];
    $allotmentClasses = App\Models\ChartOfAccount::withResponsibilityCenter($responsibilityCenter->id, object_get($selectedAllotmentClass, 'id', null), $dateRange)
        ->get()->groupBy('allotment_class_id');
@endphp

@foreach ($allotmentClasses as $allotmentClassKey => $chartOfAccounts)
    @php $allotmentClass = App\Models\AllotmentClass::find($allotmentClassKey) @endphp
    <tr>
        <td>
            <div class="font-bold">
                {{ Str::upper($allotmentClass->class) }}
            </div>
        </td>
        <td colspan="6"></td>
    </tr>

    @php
        $totalAllotmentClassAppropriation = 0;
        $totalAllotmentClassAllotment = 0;
        $totalAllotmentClassObligation = 0;
        $totalAllotmentClassAppropriationBalance = 0;
        $totalAllotmentClassAllotmentBalance = 0;
    @endphp

    @foreach ($chartOfAccounts as $chartOfAccount)
        <tr>
            <td class="text-left nox-border">
                <div class="font-small">
                    {{ object_get($chartOfAccount, 'name', null) }}
                </div>
            </td>
            <td class="text-center nox-border">
                <div class="font-small">
                    {{ object_get($chartOfAccount, 'code', null) }}
                </div>
            </td>
            <td class="text-right nox-border">
                @php
                    $appropriationAmount = $chartOfAccount->getResponsibilityCenterTotalAppropriationAmount($responsibilityCenter->id, ['startDate' => $startDate, 'endDate' => $endDate]);
                    $totalAllotmentClassAppropriation += $appropriationAmount;
                @endphp
                <div class="font-small">
                    {{ number_format($appropriationAmount, 2) }}
                </div>
            </td>
            <td class="text-right nox-border">
                @php
                    $allotmentAmount = $chartOfAccount->getResponsibilityCenterTotalAllotmentAmount($responsibilityCenter->id, ['startDate' => $startDate, 'endDate' => $endDate]);
                    $totalAllotmentClassAllotment += $allotmentAmount;
                @endphp
                <div class="font-small">
                    {{ number_format($allotmentAmount, 2) }}
                </div>
            </td>
            <td class="text-right nox-border">
                @php
                    $obligationAmount = $chartOfAccount->getResponsibilityCenterTotalObligationAmount($responsibilityCenter->id, ['startDate' => $startDate, 'endDate' => $endDate]);
                    $totalAllotmentClassObligation += $obligationAmount;
                @endphp
                <div class="font-small">
                    {{ number_format($obligationAmount, 2) }}
                </div>
            </td>
            <td class="text-right nox-border">
                @php
                    $balanceAppropriationAmount = $chartOfAccount->getResponsibilityCenterBalanceAppropriationAmount($responsibilityCenter->id, ['startDate' => $startDate, 'endDate' => $endDate]);
                    $totalAllotmentClassAppropriationBalance += $balanceAppropriationAmount;
                @endphp
                <div class="font-small">
                    {{ number_format($balanceAppropriationAmount, 2) }}
                </div>
            </td>
            <td class="text-right nox-border">
                @php
                    $balanceAllotmentAmount = $chartOfAccount->getResponsibilityCenterBalanceAllotmentAmount($responsibilityCenter->id, ['startDate' => $startDate, 'endDate' => $endDate]);
                    $totalAllotmentClassAllotmentBalance += $balanceAllotmentAmount;
                @endphp
                <div class="font-small">
                    {{ number_format($balanceAllotmentAmount, 2) }}
                </div>
            </td>
        </tr>
    @endforeach

    <tr>
        <td>
            <div class="font-bold italic uppercase font-small">
                Total {{ $allotmentClass->class }}
            </div>
        </td>
        <td></td>
        <td class="text-right">
            @php $totalAppropriation += $totalAllotmentClassAppropriation; @endphp
            <div class="font-small">
                {{ number_format($totalAllotmentClassAppropriation, 2) }}
            </div>
        </td>
        <td class="text-right">
            @php $totalAllotment += $totalAllotmentClassAllotment; @endphp
            <div class="font-small">
                {{ number_format($totalAllotmentClassAllotment, 2) }}
            </div>
        </td>
        <td class="text-right">
            @php $totalObligation += $totalAllotmentClassObligation; @endphp
            <div class="font-small">
                {{ number_format($totalAllotmentClassObligation, 2) }}
            </div>
        </td>
        <td class="text-right">
            @php $totalAppropriationBalance += $totalAllotmentClassAppropriationBalance; @endphp
            <div class="font-small">
                {{ number_format($totalAllotmentClassAppropriationBalance, 2) }}
            </div>
        </td>
        <td class="text-right">
            @php $totalAllotmentBalance += $totalAllotmentClassAllotmentBalance; @endphp
            <div class="font-small">
                {{ number_format($totalAllotmentClassAllotmentBalance, 2) }}
            </div>
        </td>
    </tr>
@endforeach

<tr>
    <td>
        <div class="font-bold font-small italic uppercase">
            Total {{ object_get($responsibilityCenter, 'title', null) }}
        </div>
    </td>
    <td></td>
    <td class="text-right">
        <div class="font-small">
            {{ number_format($totalAppropriation, 2) }}
        </div>
    </td>
    <td class="text-right">
        <div class="font-small">
            {{ number_format($totalAllotment, 2) }}
        </div>
    </td>
    <td class="text-right">
        <div class="font-small">
            {{ number_format($totalObligation, 2) }}
        </div>
    </td>
    <td class="text-right">
        <div class="font-small">
            {{ number_format($totalAppropriationBalance, 2) }}
        </div>
    </td>
    <td class="text-right">
        <div class="font-small">
            {{ number_format($totalAllotmentBalance, 2) }}
        </div>
    </td>
</tr>
