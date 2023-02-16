@foreach ($responsibilityCenterTypes as $responsibilityCenterType)
    <tr>
        <td>
            <div class="font-bold uppercase">
                {{ object_get($responsibilityCenterType, 'name') }}
            </div>
        </td>
        <td colspan="6"></td>
    </tr>

    @foreach ($responsibilityCenterType->responsibilityCenters as $responsibilityCenter => $allotmentClasses)
        @if (!$loop->last)
            <tr>
                <td class="text-left font-bold">
                    <div>
                        <div>
                            {{ object_get($allotmentClasses->last(), 'responsibility_center_code') }}
                        </div>
                        <div>
                            {{ object_get($allotmentClasses->last(), 'responsibility_center_title') }}
                        </div>
                    </div>
                </td>
                <td colspan="6"></td>
            </tr>

            @foreach ($allotmentClasses as $allotmentClass => $chartOfAccounts)
                @if (!$loop->last)
                    <tr>
                        <td>
                            <div class=" font-bold italic uppercase">
                                {{ $allotmentClass }}
                            </div>
                        </td>
                        <td colspan="6"></td>
                    </tr>

                    @foreach ($chartOfAccounts as $chartOfAccount)
                        @if ($loop->last)
                            <tr>
                                <td>
                                    <div class="font-bold italic uppercase">
                                        {{ $chartOfAccount->chart_of_account_name }}
                                    </div>
                                </td>
                                <td></td>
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
                        @else
                            <tr>
                                <td class="text-left w-1/2">
                                    <div class="font-small">
                                        {{ $chartOfAccount->chart_of_account_name }}
                                    </div>
                                </td>
                                <td class="text-center">
                                    <div class="font-small">
                                        {{ $chartOfAccount->chart_of_account_code }}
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
                        @endif
                    @endforeach
                @else
                    <tr>
                        <td>
                            <div class="font-bold italic uppercase">
                                {{ $chartOfAccounts->chart_of_account_name }}
                            </div>
                        </td>
                        <td></td>
                        <td class="text-right">
                            <div class="font-small">
                                @money($chartOfAccounts->appropriation ?? 0, 'PHP')
                            </div>
                        </td>
                        <td class="text-right">
                            <div class="font-small">
                                @money($chartOfAccounts->allotment ?? 0, 'PHP')
                            </div>
                        </td>
                        <td class="text-right">
                            <div class="font-small">
                                @money($chartOfAccounts->obligation ?? 0, 'PHP')
                            </div>
                        </td>
                        <td class="text-right">
                            <div class="font-small">
                                @money($chartOfAccounts->appropriation_balance ?? 0, 'PHP')
                            </div>
                        </td>
                        <td class="text-right">
                            <div class="font-small">
                                @money($chartOfAccounts->allotment_balance ?? 0, 'PHP')
                            </div>
                        </td>
                    </tr>
                @endif
            @endforeach
        @else
            <tr>
                <td>
                    <div class="font-bold italic">
                        {{ $allotmentClasses->chart_of_account_name }}
                    </div>
                </td>
                <td></td>
                <td class="text-right">
                    <div class="font-small">
                        @money($allotmentClasses->appropriation ?? 0, 'PHP')
                    </div>
                </td>
                <td class="text-right">
                    <div class="font-small">
                        @money($allotmentClasses->allotment ?? 0, 'PHP')
                    </div>
                </td>
                <td class="text-right">
                    <div class="font-small">
                        @money($allotmentClasses->obligation ?? 0, 'PHP')
                    </div>
                </td>
                <td class="text-right">
                    <div class="font-small">
                        @money($allotmentClasses->appropriation_balance ?? 0, 'PHP')
                    </div>
                </td>
                <td class="text-right">
                    <div class="font-small">
                        @money($allotmentClasses->allotment_balance ?? 0, 'PHP')
                    </div>
                </td>
            </tr>
        @endif
    @endforeach
@endforeach