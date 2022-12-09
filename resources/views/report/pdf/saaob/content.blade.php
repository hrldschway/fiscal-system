@php
    $totalAppropriation = 0;
    $totalAllotment = 0;
    $totalObligation = 0;
    $totalAppropriationBalance = 0;
    $totalAllotmentBalance = 0;
@endphp

@foreach ($responsibilityCenterTypes as $responsibilityCenterTypeId => $responsibilityCenters)
    @php
        $responsibilityCenterTypeAppropriation = 0;
        $responsibilityCenterTypeAllotment = 0;
        $responsibilityCenterTypeObligation = 0;
        $responsibilityCenterTypeAppropriationBalance = 0;
        $responsibilityCenterTypeAllotmentBalance = 0;
        $responsibilityCenterType = App\Models\ResponsibilityCenterType::find($responsibilityCenterTypeId);
    @endphp

    <tr>
        <td>
            <div class="font-bold">
                {{ Str::upper(object_get($responsibilityCenterType, 'name', null)) }}
            </div>
        </td>
        <td colspan="6"></td>
    </tr>

    @foreach ($responsibilityCenters as $responsibilityCenter)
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
            $responsibilityCenterAppropriation = 0;
            $responsibilityCenterAllotment = 0;
            $responsibilityCenterObligation = 0;
            $responsibilityCenterAppropriationBalance = 0;
            $responsibilityCenterAllotmentBalance = 0;
            $allotmentClasses = $responsibilityCenter->getAllotmentClassWithChartOfAccounts($allotmentClassId, ['startDate' => $startDate, 'endDate' => $endDate]);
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
                    <td class="text-left">
                        <div class="font-small">
                            {{ object_get($chartOfAccount, 'name', null) }}
                        </div>
                    </td>
                    <td class="text-center">
                        <div class="font-small">
                            {{ object_get($chartOfAccount, 'code', null) }}
                        </div>
                    </td>
                    <td class="text-right">
                        @php
                            $appropriationAmount = $chartOfAccount->getResponsibilityCenterTotalAppropriationAmount($responsibilityCenter->id, ['startDate' => $startDate, 'endDate' => $endDate]);
                            $totalAllotmentClassAppropriation += $appropriationAmount;
                        @endphp
                        <div class="font-small">
                            {{ number_format($appropriationAmount, 2) }}
                        </div>
                    </td>
                    <td class="text-right">
                        @php
                            $allotmentAmount = $chartOfAccount->getResponsibilityCenterTotalAllotmentAmount($responsibilityCenter->id, ['startDate' => $startDate, 'endDate' => $endDate]);
                            $totalAllotmentClassAllotment += $allotmentAmount;
                        @endphp
                        <div class="font-small">
                            {{ number_format($allotmentAmount, 2) }}
                        </div>
                    </td>
                    <td class="text-right">
                        @php
                            $obligationAmount = $chartOfAccount->getResponsibilityCenterTotalObligationAmount($responsibilityCenter->id, ['startDate' => $startDate, 'endDate' => $endDate]);
                            $totalAllotmentClassObligation += $obligationAmount;
                        @endphp
                        <div class="font-small">
                            {{ number_format($obligationAmount, 2) }}
                        </div>
                    </td>
                    <td class="text-right">
                        @php
                            $balanceAppropriationAmount = $chartOfAccount->getResponsibilityCenterBalanceAppropriationAmount($responsibilityCenter->id, ['startDate' => $startDate, 'endDate' => $endDate]);
                            $totalAllotmentClassAppropriationBalance += $balanceAppropriationAmount;
                        @endphp
                        <div class="font-small">
                            {{ number_format($balanceAppropriationAmount, 2) }}
                        </div>
                    </td>
                    <td class="text-right">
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
                    @php $responsibilityCenterAppropriation += $totalAllotmentClassAppropriation; @endphp
                    <div class="font-small">
                        {{ number_format($totalAllotmentClassAppropriation, 2) }}
                    </div>
                </td>
                <td class="text-right">
                    @php $responsibilityCenterAllotment += $totalAllotmentClassAllotment; @endphp
                    <div class="font-small">
                        {{ number_format($totalAllotmentClassAllotment, 2) }}
                    </div>
                </td>
                <td class="text-right">
                    @php $responsibilityCenterObligation += $totalAllotmentClassObligation; @endphp
                    <div class="font-small">
                        {{ number_format($totalAllotmentClassObligation, 2) }}
                    </div>
                </td>
                <td class="text-right">
                    @php $responsibilityCenterAppropriationBalance += $totalAllotmentClassAppropriationBalance; @endphp
                    <div class="font-small">
                        {{ number_format($totalAllotmentClassAppropriationBalance, 2) }}
                    </div>
                </td>
                <td class="text-right">
                    @php $responsibilityCenterAllotmentBalance += $totalAllotmentClassAllotmentBalance; @endphp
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
                    {{ number_format($responsibilityCenterAppropriation, 2) }}
                    @php $responsibilityCenterTypeAppropriation += $responsibilityCenterAppropriation; @endphp
                </div>
            </td>
            <td class="text-right">
                <div class="font-small">
                    {{ number_format($responsibilityCenterAllotment, 2) }}
                    @php $responsibilityCenterTypeAllotment += $responsibilityCenterAllotment; @endphp
                </div>
            </td>
            <td class="text-right">
                <div class="font-small">
                    {{ number_format($responsibilityCenterObligation, 2) }}
                    @php $responsibilityCenterTypeObligation += $responsibilityCenterObligation; @endphp
                </div>
            </td>
            <td class="text-right">
                <div class="font-small">
                    {{ number_format($responsibilityCenterAppropriationBalance, 2) }}
                    @php $responsibilityCenterTypeAppropriationBalance += $responsibilityCenterAppropriationBalance; @endphp
                </div>
            </td>
            <td class="text-right">
                <div class="font-small">
                    {{ number_format($responsibilityCenterAllotmentBalance, 2) }}
                    @php $responsibilityCenterTypeAllotmentBalance += $responsibilityCenterAllotmentBalance; @endphp
                </div>
            </td>
        </tr>
    @endforeach

    <tr>
        <td>
            <div class="font-bold">
                TOTAL {{ Str::upper(object_get($responsibilityCenterType, 'name', null)) }}
            </div>
        </td>
        <td></td>
        <td class="text-right">
            <div class="font-small">
                {{ number_format($responsibilityCenterTypeAppropriation, 2) }}
                @php
                    $totalAppropriation += $responsibilityCenterTypeAppropriation;
                @endphp
            </div>
        </td>
        <td class="text-right">
            <div class="font-small">
                {{ number_format($responsibilityCenterTypeAllotment, 2) }}
                @php
                    $totalAllotment += $responsibilityCenterTypeAllotment;
                @endphp
            </div>
        </td>
        <td class="text-right">
            <div class="font-small">
                {{ number_format($responsibilityCenterTypeObligation, 2) }}
                @php
                    $totalObligation += $responsibilityCenterTypeObligation;
                @endphp
            </div>
        </td>
        <td class="text-right">
            <div class="font-small">
                {{ number_format($responsibilityCenterTypeAppropriationBalance, 2) }}
                @php
                    $totalAppropriationBalance += $responsibilityCenterTypeAppropriationBalance;
                @endphp
            </div>
        </td>
        <td class="text-right">
            <div class="font-small">
                {{ number_format($responsibilityCenterTypeAllotmentBalance, 2) }}
                @php
                    $totalAllotmentBalance += $responsibilityCenterTypeAllotmentBalance;
                @endphp
            </div>
        </td>
    </tr>
@endforeach

<tr>
    <td>
        <div class="font-bold">
            GRAND TOTAL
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
