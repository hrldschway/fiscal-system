@php
$responsibilityCenters = $responsibilityCenterType
    ->responsibilityCenters()
    ->select('id', 'responsibility_center_type_id', 'code', 'title')
    ->when($fundAccountResponsibilityCenterIds !== false, function ($query) use ($fundAccountResponsibilityCenterIds) {
        $query->select('id', 'responsibility_center_type_id', 'code', 'title');
        if ($fundAccountResponsibilityCenterIds) {
            $query = $query->whereIn('id', $fundAccountResponsibilityCenterIds);
        }
        return $query;
    })
    ->cursor();
@endphp
@foreach ($responsibilityCenters as $responsibilityCenter)
    @php
        $totalAppropriation = 0;
        $totalAllotment = 0;
        $totalObligation = 0;
        $totalAppropriationBalance = 0;
        $totalAllotmentBalance = 0;
    @endphp
    <tr>
        <td>
            <div class="font-bold uppercase">
                {{ object_get($responsibilityCenterType, 'name', null) }}
            </div>
        </td>
        <td colspan="6"></td>
    </tr>
    <tr>
        <td class="text-left font-bold">
            <div>
                <div>
                    {{ object_get($responsibilityCenter, 'code', null) }}
                </div>
                <div>
                    {{ object_get($responsibilityCenter, 'title', null) }}
                </div>
            </div>
        </td>
        <td colspan="6"></td>
    </tr>
    @php
        $allotmentClasses = App\Http\Livewire\Report\Saaob\LumpSum::getAllotmentClasses($responsibilityCenter, ['startDate' => $startDate, 'endDate' => $endDate]);
    @endphp
    @foreach ($allotmentClasses as $allotmentClassKey => $chartOfAccounts)
        @php
            $allotmentClass = App\Models\AllotmentClass::select('id', 'class')
                ->where('id', $allotmentClassKey)
                ->first();
        @endphp
        <tr>
            <td class="border-bottom">
                <div class=" font-bold italic uppercase">
                    {{ object_get($allotmentClass, 'class', null) }}
                </div>
            </td>
            <td colspan="6" class="border-bottom"></td>
        </tr>

        @foreach ($chartOfAccounts as $chartOfAccount)
            <tr class="border-right border-left">
                <td class="border-bottom border-right text-left w-1/2">
                    <div class="font-small">
                        {{ object_get($chartOfAccount, 'name', null) }}
                    </div>
                </td>
                <td class="border-bottom border-right text-center">
                    <div class="font-small">
                        {{ object_get($chartOfAccount, 'code', null) }}
                    </div>
                </td>
                <td class="border-bottom border-right text-right">
                    <div class="font-small">
                        {{ number_format($chartOfAccount->total_appropriation, 2) }}
                    </div>
                </td>
                <td class="border-bottom border-right text-right">
                    <div class="font-small">
                        {{ number_format($chartOfAccount->total_allotment, 2) }}
                    </div>
                </td>
                <td class="border-bottom border-right text-right">
                    <div class="font-small">
                        {{ number_format($chartOfAccount->total_obligation, 2) }}
                    </div>
                </td>
                <td class="border-bottom border-right text-right">
                    <div class="font-small">
                        {{ number_format($chartOfAccount->balance_appropriation, 2) }}
                    </div>
                </td>
                <td class="border-bottom border-right text-right">
                    <div class="font-small">
                        {{ number_format($chartOfAccount->balance_allotment, 2) }}
                    </div>
                </td>
            </tr>
        @endforeach
        <tr>
            <td>
                <div class="font-bold italic uppercase">
                    Total {{ object_get($allotmentClass, 'class', null) }}
                </div>
            </td>
            <td></td>
            <td class="text-right">
                <div class="font-small">
                    {{ number_format($chartOfAccounts->sum('total_appropriation'), 2) }}
                    @php $totalAppropriation += $chartOfAccounts->sum('total_appropriation'); @endphp
                </div>
            </td>
            <td class="text-right">
                <div class="font-small">
                    {{ number_format($chartOfAccounts->sum('total_allotment'), 2) }}
                    @php $totalAllotment += $chartOfAccounts->sum('total_allotment'); @endphp
                </div>
            </td>
            <td class="text-right">
                <div class="font-small">
                    {{ number_format($chartOfAccounts->sum('total_obligation'), 2) }}
                    @php $totalObligation += $chartOfAccounts->sum('total_obligation'); @endphp
                </div>
            </td>
            <td class="text-right">
                <div class="font-small">
                    {{ number_format($chartOfAccounts->sum('balance_appropriation'), 2) }}
                    @php $totalAppropriationBalance += $chartOfAccounts->sum('balance_appropriation'); @endphp
                </div>
            </td>
            <td class="text-right">
                <div class="font-small">
                    {{ number_format($chartOfAccounts->sum('balance_allotment'), 2) }}
                    @php $totalAllotmentBalance += $chartOfAccounts->sum('balance_allotment'); @endphp
                </div>
            </td>
        </tr>
    @endforeach

    <tr>
        <td>
            <div class="font-bold italic uppercase">
                Total {{ object_get($responsibilityCenter, 'title', null) }}
            </div>
        </td>
        <td class="border-top"></td>
        <td class="border-top text-right">
            <div class="font-small">
                {{ number_format($totalAppropriation, 2) }}
            </div>
        </td>
        <td class="border-top text-right">
            <div class="font-small">
                {{ number_format($totalAllotment, 2) }}
            </div>
        </td>
        <td class="border-top text-right">
            <div class="font-small">
                {{ number_format($totalObligation, 2) }}
            </div>
        </td>
        <td class="border-top text-right">
            <div class="font-small">
                {{ number_format($totalAppropriationBalance, 2) }}
            </div>
        </td>
        <td class="border-top text-right">
            <div class="font-small">
                {{ number_format($totalAllotmentBalance, 2) }}
            </div>
        </td>
    </tr>
@endforeach
