<div>
    <div class="grid grid-cols-16 gap-6">
        <div class="col-span-12 xxl:col-span-9 grid grid-cols-12 gap-6">
            <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center mt-8 justify-between">
                <div class="intro-y flex flex-wrap sm:flex-no-wrap items-center">
                    <a href=" {{ route('responsibilityCenters.create') }}">
                        <button class="button text-white bg-theme-1 shadow-md mr-2">Add New Responsibility
                            Center</button>
                    </a>
                    <div class="w-full sm:w-auto mt-3 sm:mt-0 sm:ml-auto md:ml-0">
                        <div class="w-56 relative text-gray-700 dark:text-gray-300">
                            <input wire:model="search" type="text" class="input w-56 box pr-10 placeholder-theme-13"
                                placeholder="Search...">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round"
                                class="feather feather-search w-4 h-4 absolute my-auto inset-y-0 mr-3 center-0">
                                <circle cx="11" cy="11" r="8"></circle>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                            </svg>
                        </div>
                    </div>
                </div>
                <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center">
                    <div>
                        <a href="{{ route('responsibilityCenters.importForm') }}"
                            class="button box flex items-center text-gray-700 dark:text-gray-300">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            Import
                        </a>
                    </div>
                </div>
            </div>
            <!-- BEGIN: Weekly Top Products -->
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
                                        <td class="text-left">
                                            <div class="grid grid-flow-row auto-rows-max">
                                                <div class="font-bold italic">
                                                    {{ Str::upper($allotmentClass->class) }}
                                                </div>
                                                @foreach ($allotmentClass->chartOfAccounts as $chartOfAccount)
                                                    <div>{{ $chartOfAccount->name }}</div>
                                                @endforeach
                                                <div class="italic">Total {{ $allotmentClass->class }}</div>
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
