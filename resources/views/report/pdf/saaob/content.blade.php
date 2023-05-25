@foreach ($responsibilityCenterTypes as $responsibilityCenterType => $responsibilityCenters)
    @if ($loop->last)
        <tr>
            <td>
                <div class="font-bold">
                    {{ $responsibilityCenters->name }}
                </div>
            </td>
            <td></td>
            <td class="text-right">
                <div class="font-small">
                    @money($responsibilityCenters->appropriation ?? 0, 'PHP')
                </div>
            </td>
            <td class="text-right">
                <div class="font-small">
                    @money($responsibilityCenters->allotment ?? 0, 'PHP')
                </div>
            </td>
            <td class="text-right">
                <div class="font-small">
                    @money($responsibilityCenters->obligation ?? 0, 'PHP')
                </div>
            </td>
            <td class="text-right">
                <div class="font-small">
                    @money($responsibilityCenters->appropriation_balance ?? 0, 'PHP')
                </div>
            </td>
            <td class="text-right">
                <div class="font-small">
                    @money($responsibilityCenters->allotment_balance ?? 0, 'PHP')
                </div>
            </td>
        </tr>
    @else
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
                            @money($responsibilityCenter->appropriation ?? 0, 'PHP')
                        </div>
                    </td>
                    <td class="text-right">
                        <div class="font-small">
                            @money($responsibilityCenter->allotment ?? 0, 'PHP')
                        </div>
                    </td>
                    <td class="text-right">
                        <div class="font-small">
                            @money($responsibilityCenter->obligation ?? 0, 'PHP')
                        </div>
                    </td>
                    <td class="text-right">
                        <div class="font-small">
                            @money($responsibilityCenter->appropriation_balance ?? 0, 'PHP')
                        </div>
                    </td>
                    <td class="text-right">
                        <div class="font-small">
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
                    @if ($loop->last)
                        <tr>
                            <td>
                                <div class="font-bold italic uppercase font-small">
                                    {{ $chartOfAccounts->name }}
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
                    @else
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
                    @endif
                @endforeach
            @endif
        @endforeach
    @endif
@endforeach
