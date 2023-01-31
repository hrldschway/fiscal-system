@php
    $totalAppropriation = 0;
    $totalAllotment = 0;
    $totalObligation = 0;
    $totalAppropriationBalance = 0;
    $totalAllotmentBalance = 0;
@endphp

@foreach ($responsibilityCenterTypes as $responsibilityCenterType => $responsibilityCenters)
    <tr>
        <td>
            <div class="font-bold">
                {{ $responsibilityCenterType }}
            </div>
        </td>
        <td colspan="6"></td>
    </tr>

    @foreach ($responsibilityCenters as $responsibilityCenter)
        @if ($loop->last)
            <tr>
                <td>
                    <div class="font-bold">
                        {{ $responsibilityCenter->name }}
                    </div>
                </td>
                <td></td>
                <td class="text-right">
                    <div class="font-small">
                        @php
                            $totalAppropriation += $responsibilityCenter->appropriation;
                        @endphp
                        @money($responsibilityCenter->appropriation ?? 0, 'PHP')
                    </div>
                </td>
                <td class="text-right">
                    <div class="font-small">
                        @php
                            $totalAllotment += $responsibilityCenter->allotment;
                        @endphp
                        @money($responsibilityCenter->allotment ?? 0, 'PHP')
                    </div>
                </td>
                <td class="text-right">
                    <div class="font-small">
                        @php
                            $totalObligation += $responsibilityCenter->obligation;
                        @endphp
                        @money($responsibilityCenter->obligation ?? 0, 'PHP')
                    </div>
                </td>
                <td class="text-right">
                    <div class="font-small">
                        @php
                            $totalAppropriationBalance += $responsibilityCenter->appropriation_balance;
                        @endphp
                        @money($responsibilityCenter->appropriation_balance ?? 0, 'PHP')
                    </div>
                </td>
                <td class="text-right">
                    <div class="font-small">
                        @php
                            $totalAllotmentBalance += $responsibilityCenter->allotment_balance;
                        @endphp
                        @money($responsibilityCenter->allotment_balance ?? 0, 'PHP')
                    </div>
                </td>
            </tr>
        @else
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

            @foreach ($responsibilityCenter->allotmentClasses as $allotmentClass => $chartOfAccounts)
                <tr>
                    <td>
                        <div class="font-bold">
                            {{ $allotmentClass }}
                        </div>
                    </td>
                    <td colspan="6"></td>
                </tr>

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
                        <div class="font-bold italic uppercase font-small">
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
                    <div class="font-bold font-small italic uppercase">
                        Total {{ $responsibilityCenter->title }}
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
        @endif
    @endforeach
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
