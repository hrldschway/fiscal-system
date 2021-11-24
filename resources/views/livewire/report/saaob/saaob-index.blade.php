<div>
    <div class="grid grid-cols-16 gap-6">
        <div class="col-span-12 xxl:col-span-9 grid grid-cols-12 gap-6">
            <div class="col-span-12 mt-6">
                <div class="intro-y overflow-auto lg:overflow-visible mt-8 sm:mt-0">
                    <table class="table table-report sm:mt-2">
                        <thead>
                            <tr>
                                <th class="text-left">
                                    FUNCTION / PROGRAM PROJECT / ACTIVITY
                                </th>
                                <th class="text-center">
                                    ACCOUNT CODE
                                </th>
                                <th class="text-center">
                                    APPROPRIATION
                                </th>
                                <th class="text-center">
                                    ALLOTMENT
                                </th>
                                <th class="text-center">
                                    OBLIGATIONS
                                </th>
                                <th class="text-center">
                                    APPROPRIATION BALANCE
                                </th>
                                <th class="text-center">
                                    ALLOTMENT BALANCE
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($responsibilityCenterTypes as $responsibilityCenterType)
                                <tr>
                                    <td class="text-left">
                                        <div class="grid grid-flow-row auto-rows-max">
                                            <div class="font-bold">
                                                {{ Str::upper($responsibilityCenterType->name) }}
                                            </div>
                                            @foreach ($responsibilityCenterType->responsibilityCenters as $responsibilityCenter)
                                                <div class="font-bold">{{ $responsibilityCenter->code }}</div>
                                                <div>{{ $responsibilityCenter->title }}</div>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td colspan="6"></td>
                                </tr>
                            @endforeach
                            @foreach ($allotmentClasses as $allotmentClass)
                                @if ($allotmentClass->chartOfAccounts->isNotEmpty())
                                    <tr>
                                        <td class="text-left w-1/2">
                                            <div class="grid grid-flow-row auto-rows-max">
                                                <div class="font-bold italic">
                                                    {{ Str::upper($allotmentClass->class) }}
                                                </div>
                                                @foreach ($allotmentClass->chartOfAccounts as $chartOfAccount)
                                                    <div>{{ $chartOfAccount->name }}</div>
                                                @endforeach
                                                <div class="italic uppercase">Total {{ $allotmentClass->class }}</div>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <div class="grid grid-flow-row auto-rows-max">
                                                <div></div>
                                                @foreach ($allotmentClass->chartOfAccounts as $chartOfAccount)
                                                    <div>{{ $chartOfAccount->code }}</div>
                                                @endforeach
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <div class="grid grid-flow-row auto-rows-max">
                                                <div></div>
                                                @foreach ($allotmentClass->chartOfAccounts as $chartOfAccount)
                                                    <div>
                                                        ₱{{ number_format($chartOfAccount->total_appropriation_amount, 2) }}
                                                    </div>
                                                @endforeach
                                                <div>
                                                    ₱{{ number_format($allotmentClass->chartOfAccounts->sum('total_appropriation_amount'), 2) }}
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <div class="grid grid-flow-row auto-rows-max">
                                                <div></div>
                                                @foreach ($allotmentClass->chartOfAccounts as $chartOfAccount)
                                                    <div>
                                                        ₱{{ number_format($chartOfAccount->total_allotment_amount, 2) }}
                                                    </div>
                                                @endforeach
                                                <div>
                                                    ₱{{ number_format($allotmentClass->chartOfAccounts->sum('total_allotment_amount'), 2) }}
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <div class="grid grid-flow-row auto-rows-max">
                                                <div></div>
                                                @foreach ($allotmentClass->chartOfAccounts as $chartOfAccount)
                                                    <div>
                                                        ₱{{ number_format($chartOfAccount->total_obligation_amount, 2) }}
                                                    </div>
                                                @endforeach
                                                <div>
                                                    ₱{{ number_format($allotmentClass->chartOfAccounts->sum('total_obligation_amount'), 2) }}
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <div class="grid grid-flow-row auto-rows-max">
                                                <div></div>
                                                @foreach ($allotmentClass->chartOfAccounts as $chartOfAccount)
                                                    <div>
                                                        ₱{{ number_format($chartOfAccount->balance_appropriation_amount, 2) }}
                                                    </div>
                                                @endforeach
                                                <div>
                                                    ₱{{ number_format($allotmentClass->chartOfAccounts->sum('balance_appropriation_amount'), 2) }}
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <div class="grid grid-flow-row auto-rows-max">
                                                <div></div>
                                                @foreach ($allotmentClass->chartOfAccounts as $chartOfAccount)
                                                    <div>
                                                        ₱{{ number_format($chartOfAccount->balance_allotment_amount, 2) }}
                                                    </div>
                                                @endforeach
                                                <div>
                                                    ₱{{ number_format($allotmentClass->chartOfAccounts->sum('balance_allotment_amount'), 2) }}
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                    {{-- @if (method_exists($responsibilityCenters, 'links'))
                        <div class="flex flex-start">
                            {{ $responsibilityCenters->links() }}
                        </div>
                    @endif --}}
                </div>
            </div>
        </div>
    </div>
</div>
