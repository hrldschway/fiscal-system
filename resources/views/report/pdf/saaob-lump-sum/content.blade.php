@foreach ($responsibilityCenterTypes as $responsibilityCenterType)
    @php
        $responsibilityCenterTypeAppropriation = 0;
        $responsibilityCenterTypeAllotment = 0;
        $responsibilityCenterTypeObligation = 0;
        $responsibilityCenterTypeAppropriationBalance = 0;
        $responsibilityCenterTypeAllotmentBalance = 0;
    @endphp

    <tr>
        <td>
            <div class="font-bold uppercase">
                {{ object_get($responsibilityCenterType, 'name', null) }}
            </div>
        </td>
        <td colspan="6"></td>
    </tr>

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
            $responsibilityCenterAppropriation = 0;
            $responsibilityCenterAllotment = 0;
            $responsibilityCenterObligation = 0;
            $responsibilityCenterAppropriationBalance = 0;
            $responsibilityCenterAllotmentBalance = 0;
        @endphp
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
                <td>
                    <div class=" font-bold italic uppercase">
                        {{ object_get($allotmentClass, 'class', null) }}
                    </div>
                </td>
                <td colspan="6"></td>
            </tr>

            @foreach ($chartOfAccounts as $chartOfAccount)
                <tr>
                    <td class="text-left w-1/2">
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
                        <div class="font-small">
                            {{ number_format($chartOfAccount->total_appropriation, 2) }}
                        </div>
                    </td>
                    <td class="text-right">
                        <div class="font-small">
                            {{ number_format($chartOfAccount->total_allotment, 2) }}
                        </div>
                    </td>
                    <td class="text-right">
                        <div class="font-small">
                            {{ number_format($chartOfAccount->total_obligation, 2) }}
                        </div>
                    </td>
                    <td class="text-right">
                        <div class="font-small">
                            {{ number_format($chartOfAccount->balance_appropriation, 2) }}
                        </div>
                    </td>
                    <td class="text-right">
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
                        @php $responsibilityCenterAppropriation += $chartOfAccounts->sum('total_appropriation'); @endphp
                    </div>
                </td>
                <td class="text-right">
                    <div class="font-small">
                        {{ number_format($chartOfAccounts->sum('total_allotment'), 2) }}
                        @php $responsibilityCenterAllotment += $chartOfAccounts->sum('total_allotment'); @endphp
                    </div>
                </td>
                <td class="text-right">
                    <div class="font-small">
                        {{ number_format($chartOfAccounts->sum('total_obligation'), 2) }}
                        @php $responsibilityCenterObligation += $chartOfAccounts->sum('total_obligation'); @endphp
                    </div>
                </td>
                <td class="text-right">
                    <div class="font-small">
                        {{ number_format($chartOfAccounts->sum('balance_appropriation'), 2) }}
                        @php $responsibilityCenterAppropriationBalance += $chartOfAccounts->sum('balance_appropriation'); @endphp
                    </div>
                </td>
                <td class="text-right">
                    <div class="font-small">
                        {{ number_format($chartOfAccounts->sum('balance_allotment'), 2) }}
                        @php $responsibilityCenterAllotmentBalance += $chartOfAccounts->sum('balance_allotment'); @endphp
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
            </div>
        </td>
        <td class="text-right">
            <div class="font-small">
                {{ number_format($responsibilityCenterTypeAllotment, 2) }}
            </div>
        </td>
        <td class="text-right">
            <div class="font-small">
                {{ number_format($responsibilityCenterTypeObligation, 2) }}
            </div>
        </td>
        <td class="text-right">
            <div class="font-small">
                {{ number_format($responsibilityCenterTypeAppropriationBalance, 2) }}
            </div>
        </td>
        <td class="text-right">
            <div class="font-small">
                {{ number_format($responsibilityCenterTypeAllotmentBalance, 2) }}
            </div>
        </td>
    </tr>
@endforeach
