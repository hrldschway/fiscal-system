@foreach ($responsibilityCenterTypes as $responsibilityCenterType)
    <tr>
        <td>
            <div class="font-bold uppercase">
                {{ object_get($responsibilityCenterType, 'name') }}
            </div>
        </td>
        <td colspan="6"></td>
    </tr>

    @foreach ($responsibilityCenterType->responsibilityCenters as $responsibilityCenter)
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

        @foreach ($responsibilityCenter->allotmentClasses as $allotmentClass => $chartOfAccounts)
            <tr>
                <td>
                    <div class=" font-bold italic uppercase">
                        {{ $allotmentClass }}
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
                            @money($chartOfAccount->appropriation ?? 0, 'PHP')
                        </div>
                    </td>
                    <td class="text-right">
                        <div class="font-small">
                            @money($chartOfAccount->allotment ?? 0, 'PHP')
                        </div>
                    </td>
                    <td class="text-right">
                        <div class="font-small">
                            @money($chartOfAccount->obligation ?? 0, 'PHP')
                        </div>
                    </td>
                    <td class="text-right">
                        <div class="font-small">
                            @money($chartOfAccount->appropriation_balance ?? 0, 'PHP')
                        </div>
                    </td>
                    <td class="text-right">
                        <div class="font-small">
                            @money($chartOfAccount->allotment_balance ?? 0, 'PHP')
                        </div>
                    </td>
                </tr>
            @endforeach
            <tr>
                <td>
                    <div class="font-bold italic uppercase">
                        Total {{ $allotmentClass }}
                    </div>
                </td>
                <td></td>
                <td class="text-right">
                    <div class="font-small">
                        @money($chartOfAccounts->sum('appropriation') ?? 0, 'PHP')
                    </div>
                </td>
                <td class="text-right">
                    <div class="font-small">
                        @money($chartOfAccounts->sum('allotment') ?? 0, 'PHP')
                    </div>
                </td>
                <td class="text-right">
                    <div class="font-small">
                        @money($chartOfAccounts->sum('obligation') ?? 0, 'PHP')
                    </div>
                </td>
                <td class="text-right">
                    <div class="font-small">
                        @money($chartOfAccounts->sum('appropriation_balance') ?? 0, 'PHP')
                    </div>
                </td>
                <td class="text-right">
                    <div class="font-small">
                        @money($chartOfAccounts->sum('allotment_balance') ?? 0, 'PHP')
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
                    @money($responsibilityCenter->responsibility_center_appropriation ?? 0, 'PHP')
                </div>
            </td>
            <td class="text-right">
                <div class="font-small">
                    @money($responsibilityCenter->responsibility_center_allotment ?? 0, 'PHP')
                </div>
            </td>
            <td class="text-right">
                <div class="font-small">
                    @money($responsibilityCenter->responsibility_center_obligation ?? 0, 'PHP')
                </div>
            </td>
            <td class="text-right">
                <div class="font-small">
                    @money($responsibilityCenter->responsibility_center_appropriation_balance ?? 0, 'PHP')
                </div>
            </td>
            <td class="text-right">
                <div class="font-small">
                    @money($responsibilityCenter->responsibility_center_allotment_balance ?? 0, 'PHP')
                </div>
            </td>
        </tr>
    @endforeach

    <tr>
        <td>
            <div class="font-bold uppercase">
                TOTAL {{ object_get($responsibilityCenterType, 'name', null) }}
            </div>
        </td>
        <td></td>
        <td class="text-right">
            <div class="font-small">
                @money($responsibilityCenterType->responsibility_center_type_appropriation ?? 0, 'PHP')
            </div>
        </td>
        <td class="text-right">
            <div class="font-small">
                @money($responsibilityCenterType->responsibility_center_type_allotment ?? 0, 'PHP')
            </div>
        </td>
        <td class="text-right">
            <div class="font-small">
                @money($responsibilityCenterType->responsibility_center_type_obligation ?? 0, 'PHP')
            </div>
        </td>
        <td class="text-right">
            <div class="font-small">
                @money($responsibilityCenterType->responsibility_center_type_appropriation_balance ?? 0, 'PHP')
            </div>
        </td>
        <td class="text-right">
            <div class="font-small">
                @money($responsibilityCenterType->responsibility_center_type_allotment_balance ?? 0, 'PHP')
            </div>
        </td>
    </tr>
@endforeach
