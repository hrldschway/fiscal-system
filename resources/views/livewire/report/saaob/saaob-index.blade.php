<div class="grid grid-cols-16 gap-6">
    <div class="col-span-12 grid grid-cols-12 gap-6">
        <div class="col-span-12 grid grid-cols-12 gap-6">
            <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center mt-8 justify-between">
                <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center justify-between">
                    <div wire:ignore class="flex justify-end items-center w-full">
                        <select id="responsibility_center_type_id" class="input rounded-l-md w-full box border h-10"
                            name="responsibility_center_type_id"></select>
                        <span class="rounded-r-md text-gray bg-theme-8 shadow-md mr-6 whitespace-no-wrap"
                            style="padding: 9px">
                            Responsibility Center Type
                        </span>
                    </div>

                    <div wire:ignore class="flex justify-end items-center w-full">
                        <select id="responsibilityCenterId" class="input rounded-l-md w-full box border h-10"
                            name="responsibility_center_id">
                            <option value="all">All</option>
                        </select>
                        <span class="rounded-r-md text-gray bg-theme-8 mr-6 shadow-md whitespace-no-wrap"
                            style="padding: 9px">
                            Responsibility Center
                        </span>
                    </div>

                    <div wire:ignore class="flex justify-end items-center w-full">
                        <select class="input rounded-l-md w-full box border h-10" id="allotmentClassId"
                            name="allotment_class_id">
                            <option value="all">All</option>
                        </select>
                        <span class="rounded-r-md text-gray bg-theme-8 shadow-md whitespace-no-wrap"
                            style="padding: 9px">
                            Allotment Class
                        </span>
                    </div>
                </div>
            </div>

            <div class="col-span-12 overflow-x-auto ml-6">
                <div class="intro-y mt-8 sm:mt-0 flex justify-end">
                    <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center justify-end mr-3">
                        <div class="intro-y col-span-12 flex flex-wrap sm:flex-no-wrap items-center">
                            <div class="flex justify-start items-center w-full">
                                <input wire:ignore id="dateRange" type="text"
                                    class="input w-full h-10 form-control w-56 block mx-auto">
                                <button wire:click="setDateRange"
                                    class="rounded-r-md text-white bg-theme-1 shadow-md whitespace-no-wrap"
                                    style=" padding: 9px">
                                    Apply Date Range
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="dropdown ml-2">
                        <button class="dropdown-toggle button text-white bg-theme-1 shadow-md" aria-expanded="false">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>
    
                        <div class="dropdown-box">
                            <div class="dropdown-menu__content box dark:bg-dark-1 p-2">
                                <a href="{{ route('signatories.index') }}" target="_blank"
                                class="flex items-center block p-2 transition duration-300 ease-in-out bg-white dark:bg-dark-1 hover:bg-gray-200 dark:hover:bg-dark-2 rounded-md">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" 
                                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                    </svg> Signatory
                                </a>
    
                                @can('print_saaob_report')
                                    @if ($selectedResponsibilityCenter)
                                        <a href="{{ route('reports.print.saaob', [
                                                'responsibilityCenter' => $selectedResponsibilityCenter,
                                                'allotmentClassId' => $allotmentClassId,
                                                'startDate' => $startDate,
                                                'endDate' => $endDate
                                                ]) }}" class="flex items-center block p-2 transition duration-300 ease-in-out bg-white dark:bg-dark-1 hover:bg-gray-200 dark:hover:bg-dark-2 rounded-md" target="_blank">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1"fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                            </svg> Print
                                        </a>
                                    @endif
                                @endcan
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-span-12 overflow-x-auto">
                <div class="intro-y mt-8 sm:mt-0">
                    @if ($selectedResponsibilityCenter)
                        <table class="table table-report sm:mt-2">
                            <thead>
                                <tr>
                                    <th class="text-left whitespace-no-wrap">
                                        FUNCTION / PROGRAM PROJECT / ACTIVITY
                                    </th>
                                    <th class="text-center whitespace-no-wrap">
                                        ACCOUNT CODE
                                    </th>
                                    <th class="text-center whitespace-no-wrap">
                                        APPROPRIATION
                                    </th>
                                    <th class="text-center whitespace-no-wrap">
                                        ALLOTMENT
                                    </th>
                                    <th class="text-center whitespace-no-wrap">
                                        OBLIGATIONS
                                    </th>
                                    <th class="text-center whitespace-no-wrap">
                                        APPROPRIATION BALANCE
                                    </th>
                                    <th class="text-center whitespace-no-wrap">
                                        ALLOTMENT BALANCE
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="text-left whitespace-no-wrap">
                                        <div class="grid grid-flow-row auto-rows-max">
                                            <div class="font-bold">
                                                {{ Str::upper(object_get($selectedResponsibilityCenter->responsibilityCenterType, 'name', null)) }}
                                            </div>
                                            <div class="font-bold">
                                                {{ $selectedResponsibilityCenter->code }}
                                            </div>
                                            <div>
                                                {{ $selectedResponsibilityCenter->title }}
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

                                @if($allotmentClasses->isNotEmpty())
                                    @foreach ($allotmentClasses as $allotmentClassKey => $chartOfAccounts)
                                        @php $allotmentClass = App\Models\AllotmentClass::find($allotmentClassKey) @endphp
                                        <tr>
                                            <td class="text-left w-1/2 whitespace-no-wrap">
                                                <div class="grid grid-flow-row auto-rows-max">
                                                    <div class="font-bold italic">
                                                        {{ Str::upper($allotmentClass->class) }}
                                                    </div>
                                                    @foreach ($chartOfAccounts as $chartOfAccount)
                                                        <div>{{ $chartOfAccount->name }}</div>
                                                    @endforeach
                                                    <div class="font-bold italic uppercase">
                                                        Total {{ $allotmentClass->class }}
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center whitespace-no-wrap">
                                                <div class="grid grid-flow-row auto-rows-max">
                                                    <div></div>
                                                    @foreach ($chartOfAccounts as $chartOfAccount)
                                                        <div>{{ $chartOfAccount->code }}</div>
                                                    @endforeach
                                                </div>
                                            </td>
                                            <td class="text-right whitespace-no-wrap">
                                                <div class="grid grid-flow-row auto-rows-max">
                                                    <div>&nbsp;</div>
                                                    @php $responsibilityCenterTotalAppropriationAmount = [] @endphp
                                                    @foreach ($chartOfAccounts as $chartOfAccount)
                                                        @php
                                                            $appropriationAmount = $chartOfAccount->getResponsibilityCenterTotalAppropriationAmount($selectedResponsibilityCenter->id, ['startDate' => $startDate, 'endDate' => $endDate]);
                                                            array_push($responsibilityCenterTotalAppropriationAmount, $appropriationAmount);
                                                        @endphp
                                                        <div>
                                                            ₱{{ number_format($appropriationAmount, 2) }}
                                                        </div>
                                                    @endforeach
                                                    <div class="font-bold">
                                                        @php $totalAppropriation += array_sum($responsibilityCenterTotalAppropriationAmount) @endphp
                                                        ₱{{ number_format(array_sum($responsibilityCenterTotalAppropriationAmount), 2) }}
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-right whitespace-no-wrap">
                                                <div class="grid grid-flow-row auto-rows-max">
                                                    <div>&nbsp;</div>
                                                    @php $responsibilityCenterTotalAllotmentAmount = [] @endphp
                                                    @foreach ($chartOfAccounts as $chartOfAccount)
                                                        @php
                                                            $allotmentAmount = $chartOfAccount->getResponsibilityCenterTotalAllotmentAmount($selectedResponsibilityCenter->id, ['startDate' => $startDate, 'endDate' => $endDate]);
                                                            array_push($responsibilityCenterTotalAllotmentAmount, $allotmentAmount);
                                                        @endphp
                                                        <div>
                                                            ₱{{ number_format($allotmentAmount, 2) }}
                                                        </div>
                                                    @endforeach
                                                    <div class="font-bold">
                                                        @php $totalAllotment += array_sum($responsibilityCenterTotalAllotmentAmount) @endphp
                                                        ₱{{ number_format(array_sum($responsibilityCenterTotalAllotmentAmount), 2) }}
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-right whitespace-no-wrap">
                                                <div class="grid grid-flow-row auto-rows-max">
                                                    <div>&nbsp;</div>
                                                    @php $responsibilityCenterTotalObligationAmount = [] @endphp
                                                    @foreach ($chartOfAccounts as $chartOfAccount)
                                                        @php
                                                            $obligationAmount = $chartOfAccount->getResponsibilityCenterTotalObligationAmount($selectedResponsibilityCenter->id, ['startDate' => $startDate, 'endDate' => $endDate]);
                                                            array_push($responsibilityCenterTotalObligationAmount, $obligationAmount);
                                                        @endphp
                                                        <div>
                                                            ₱{{ number_format($obligationAmount, 2) }}
                                                        </div>
                                                    @endforeach
                                                    <div class="font-bold">
                                                        @php $totalObligation += array_sum($responsibilityCenterTotalObligationAmount) @endphp
                                                        ₱{{ number_format(array_sum($responsibilityCenterTotalObligationAmount), 2) }}
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-right whitespace-no-wrap">
                                                <div class="grid grid-flow-row auto-rows-max">
                                                    <div>&nbsp;</div>
                                                    @php $responsibilityCenterBalanceAppropriationAmount = [] @endphp
                                                    @foreach ($chartOfAccounts as $chartOfAccount)
                                                        @php
                                                            $balanceAppropriationAmount = $chartOfAccount->getResponsibilityCenterBalanceAppropriationAmount($selectedResponsibilityCenter->id, ['startDate' => $startDate, 'endDate' => $endDate]);
                                                            array_push($responsibilityCenterBalanceAppropriationAmount, $balanceAppropriationAmount);
                                                        @endphp
                                                        <div>
                                                            ₱{{ number_format($balanceAppropriationAmount, 2) }}
                                                        </div>
                                                    @endforeach
                                                    <div class="font-bold">
                                                        @php $totalAppropriationBalance += array_sum($responsibilityCenterBalanceAppropriationAmount) @endphp
                                                        ₱{{ number_format(array_sum($responsibilityCenterBalanceAppropriationAmount), 2) }}
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-right whitespace-no-wrap">
                                                <div class="grid grid-flow-row auto-rows-max">
                                                    <div>&nbsp;</div>
                                                    @php $responsibilityCenterBalanceAllotmentAmount = [] @endphp
                                                    @foreach ($chartOfAccounts as $chartOfAccount)
                                                        @php
                                                            $balanceAllotmentAmount = $chartOfAccount->getResponsibilityCenterBalanceAllotmentAmount($selectedResponsibilityCenter->id, ['startDate' => $startDate, 'endDate' => $endDate]);
                                                            array_push($responsibilityCenterBalanceAllotmentAmount, $balanceAllotmentAmount);
                                                        @endphp
                                                        <div>
                                                            ₱{{ number_format($balanceAllotmentAmount, 2) }}
                                                        </div>
                                                    @endforeach
                                                    <div class="font-bold">
                                                        @php $totalAllotmentBalance += array_sum($responsibilityCenterBalanceAllotmentAmount) @endphp
                                                        ₱{{ number_format(array_sum($responsibilityCenterBalanceAllotmentAmount), 2) }}
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach

                                    <tr>
                                        <td class="text-left w-1/2 whitespace-no-wrap">
                                            <div class="grid grid-flow-row auto-rows-max">
                                                <div class="font-bold italic uppercase">
                                                    Total {{ object_get($selectedResponsibilityCenter, 'title', null) }}
                                                </div>
                                            </div>
                                        </td>
                                        <td></td>
                                        <td class="text-right whitespace-no-wrap">
                                            <div class="grid grid-flow-row auto-rows-max">
                                                <div class="font-bold">
                                                    ₱{{ number_format($totalAppropriation, 2) }}
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-right whitespace-no-wrap">
                                            <div class="grid grid-flow-row auto-rows-max">
                                                <div class="font-bold">
                                                    ₱{{ number_format($totalAllotment, 2) }}
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-right whitespace-no-wrap">
                                            <div class="grid grid-flow-row auto-rows-max">
                                                <div class="font-bold">
                                                    ₱{{ number_format($totalObligation, 2) }}
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-right whitespace-no-wrap">
                                            <div class="grid grid-flow-row auto-rows-max">
                                                <div class="font-bold">
                                                    ₱{{ number_format($totalAppropriationBalance, 2) }}
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-right whitespace-no-wrap">
                                            <div class="grid grid-flow-row auto-rows-max">
                                                <div class="font-bold">
                                                    ₱{{ number_format($totalAllotmentBalance, 2) }}
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @else
                                    <tr>
                                        <td colspan="7" class="text-center whitespace-no-wrap">
                                            <div class="grid grid-flow-row auto-rows-max">
                                                <div class="font-bold text-center">
                                                    No Allotment Class Found for {{ $selectedResponsibilityCenter->title }}
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    @else
                        @foreach($responsibilityCenters as $responsibilityCenter)
                            <table class="table table-report sm:mt-2">
                                <thead>
                                    <tr>
                                        <th class="text-left whitespace-no-wrap">
                                            FUNCTION / PROGRAM PROJECT / ACTIVITY
                                        </th>
                                        <th class="text-center whitespace-no-wrap">
                                            ACCOUNT CODE
                                        </th>
                                        <th class="text-center whitespace-no-wrap">
                                            APPROPRIATION
                                        </th>
                                        <th class="text-center whitespace-no-wrap">
                                            ALLOTMENT
                                        </th>
                                        <th class="text-center whitespace-no-wrap">
                                            OBLIGATIONS
                                        </th>
                                        <th class="text-center whitespace-no-wrap">
                                            APPROPRIATION BALANCE
                                        </th>
                                        <th class="text-center whitespace-no-wrap">
                                            ALLOTMENT BALANCE
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="text-left whitespace-no-wrap">
                                            <div class="grid grid-flow-row auto-rows-max">
                                                <div class="font-bold">
                                                    {{ Str::upper(object_get($responsibilityCenter->responsibilityCenterType, 'name', null)) }}
                                                </div>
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

                                    @php $allotmentClasses = $this->getAllotmentWithChartOfAccounts($responsibilityCenter) @endphp

                                    @if ($allotmentClasses->isNotEmpty())
                                        @foreach ($allotmentClasses as $allotmentClassKey => $chartOfAccounts)
                                            @php $allotmentClass = App\Models\AllotmentClass::find($allotmentClassKey) @endphp
                                            <tr>
                                                <td class="text-left w-1/2 whitespace-no-wrap">
                                                    <div class="grid grid-flow-row auto-rows-max">
                                                        <div class="font-bold italic">
                                                            {{ Str::upper($allotmentClass->class) }}
                                                        </div>
                                                        @foreach ($chartOfAccounts as $chartOfAccount)
                                                            <div>{{ $chartOfAccount->name }}</div>
                                                        @endforeach
                                                        <div class="font-bold italic uppercase">
                                                            Total {{ $allotmentClass->class }}
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-center whitespace-no-wrap">
                                                    <div class="grid grid-flow-row auto-rows-max">
                                                        <div></div>
                                                        @foreach ($chartOfAccounts as $chartOfAccount)
                                                            <div>{{ $chartOfAccount->code }}</div>
                                                        @endforeach
                                                    </div>
                                                </td>
                                                <td class="text-right whitespace-no-wrap">
                                                    <div class="grid grid-flow-row auto-rows-max">
                                                        <div>&nbsp;</div>
                                                        @php $responsibilityCenterTotalAppropriationAmount = [] @endphp
                                                        @foreach ($chartOfAccounts as $chartOfAccount)
                                                            @php
                                                                $appropriationAmount = $chartOfAccount->getResponsibilityCenterTotalAppropriationAmount($responsibilityCenter->id, ['startDate' => $startDate, 'endDate' => $endDate]);
                                                                array_push($responsibilityCenterTotalAppropriationAmount, $appropriationAmount);
                                                            @endphp
                                                            <div>
                                                                ₱{{ number_format($appropriationAmount, 2) }}
                                                            </div>
                                                        @endforeach
                                                        <div class="font-bold">
                                                            @php $totalAppropriation += array_sum($responsibilityCenterTotalAppropriationAmount) @endphp
                                                            ₱{{ number_format(array_sum($responsibilityCenterTotalAppropriationAmount), 2) }}
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-right whitespace-no-wrap">
                                                    <div class="grid grid-flow-row auto-rows-max">
                                                        <div>&nbsp;</div>
                                                        @php $responsibilityCenterTotalAllotmentAmount = [] @endphp
                                                        @foreach ($chartOfAccounts as $chartOfAccount)
                                                            @php
                                                                $allotmentAmount = $chartOfAccount->getResponsibilityCenterTotalAllotmentAmount($responsibilityCenter->id, ['startDate' => $startDate, 'endDate' => $endDate]);
                                                                array_push($responsibilityCenterTotalAllotmentAmount, $allotmentAmount);
                                                            @endphp
                                                            <div>
                                                                ₱{{ number_format($allotmentAmount, 2) }}
                                                            </div>
                                                        @endforeach
                                                        <div class="font-bold">
                                                            @php $totalAllotment += array_sum($responsibilityCenterTotalAllotmentAmount) @endphp
                                                            ₱{{ number_format(array_sum($responsibilityCenterTotalAllotmentAmount), 2) }}
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-right whitespace-no-wrap">
                                                    <div class="grid grid-flow-row auto-rows-max">
                                                        <div>&nbsp;</div>
                                                        @php $responsibilityCenterTotalObligationAmount = [] @endphp
                                                        @foreach ($chartOfAccounts as $chartOfAccount)
                                                            @php
                                                                $obligationAmount = $chartOfAccount->getResponsibilityCenterTotalObligationAmount($responsibilityCenter->id, ['startDate' => $startDate, 'endDate' => $endDate]);
                                                                array_push($responsibilityCenterTotalObligationAmount, $obligationAmount);
                                                            @endphp
                                                            <div>
                                                                ₱{{ number_format($obligationAmount, 2) }}
                                                            </div>
                                                        @endforeach
                                                        <div class="font-bold">
                                                            @php $totalObligation += array_sum($responsibilityCenterTotalObligationAmount) @endphp
                                                            ₱{{ number_format(array_sum($responsibilityCenterTotalObligationAmount), 2) }}
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-right whitespace-no-wrap">
                                                    <div class="grid grid-flow-row auto-rows-max">
                                                        <div>&nbsp;</div>
                                                        @php $responsibilityCenterBalanceAppropriationAmount = [] @endphp
                                                        @foreach ($chartOfAccounts as $chartOfAccount)
                                                            @php
                                                                $balanceAppropriationAmount = $chartOfAccount->getResponsibilityCenterBalanceAppropriationAmount($responsibilityCenter->id, ['startDate' => $startDate, 'endDate' => $endDate]);
                                                                array_push($responsibilityCenterBalanceAppropriationAmount, $balanceAppropriationAmount);
                                                            @endphp
                                                            <div>
                                                                ₱{{ number_format($balanceAppropriationAmount, 2) }}
                                                            </div>
                                                        @endforeach
                                                        <div class="font-bold">
                                                            @php $totalAppropriationBalance += array_sum($responsibilityCenterBalanceAppropriationAmount) @endphp
                                                            ₱{{ number_format(array_sum($responsibilityCenterBalanceAppropriationAmount), 2) }}
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-right whitespace-no-wrap">
                                                    <div class="grid grid-flow-row auto-rows-max">
                                                        <div>&nbsp;</div>
                                                        @php $responsibilityCenterBalanceAllotmentAmount = [] @endphp
                                                        @foreach ($chartOfAccounts as $chartOfAccount)
                                                            @php
                                                                $balanceAllotmentAmount = $chartOfAccount->getResponsibilityCenterBalanceAllotmentAmount($responsibilityCenter->id, ['startDate' => $startDate, 'endDate' => $endDate]);
                                                                array_push($responsibilityCenterBalanceAllotmentAmount, $balanceAllotmentAmount);
                                                            @endphp
                                                            <div>
                                                                ₱{{ number_format($balanceAllotmentAmount, 2) }}
                                                            </div>
                                                        @endforeach
                                                        <div class="font-bold">
                                                            @php $totalAllotmentBalance += array_sum($responsibilityCenterBalanceAllotmentAmount) @endphp
                                                            ₱{{ number_format(array_sum($responsibilityCenterBalanceAllotmentAmount), 2) }}
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach

                                        <tr>
                                            <td class="text-left w-1/2 whitespace-no-wrap">
                                                <div class="grid grid-flow-row auto-rows-max">
                                                    <div class="font-bold italic uppercase">
                                                        Total {{ object_get($responsibilityCenter, 'title', null) }}
                                                    </div>
                                                </div>
                                            </td>
                                            <td></td>
                                            <td class="text-right whitespace-no-wrap">
                                                <div class="grid grid-flow-row auto-rows-max">
                                                    <div class="font-bold">
                                                        ₱{{ number_format($totalAppropriation, 2) }}
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-right whitespace-no-wrap">
                                                <div class="grid grid-flow-row auto-rows-max">
                                                    <div class="font-bold">
                                                        ₱{{ number_format($totalAllotment, 2) }}
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-right whitespace-no-wrap">
                                                <div class="grid grid-flow-row auto-rows-max">
                                                    <div class="font-bold">
                                                        ₱{{ number_format($totalObligation, 2) }}
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-right whitespace-no-wrap">
                                                <div class="grid grid-flow-row auto-rows-max">
                                                    <div class="font-bold">
                                                        ₱{{ number_format($totalAppropriationBalance, 2) }}
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-right whitespace-no-wrap">
                                                <div class="grid grid-flow-row auto-rows-max">
                                                    <div class="font-bold">
                                                        ₱{{ number_format($totalAllotmentBalance, 2) }}
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @else
                                        <tr>
                                            <td colspan="7" class="text-center whitespace-no-wrap">
                                                <div class="grid grid-flow-row auto-rows-max">
                                                    <div class="font-bold text-center">
                                                        No Allotment Class Found for {{ $responsibilityCenter->title }}
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        @endforeach
                        @if(method_exists($responsibilityCenters, 'links'))
                            <div class="content-center">
                                {{ $responsibilityCenters->links() }}
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            renderResponsibilityCenterTypeSelect();
            renderResponsibilityCenterSelect();
            renderAllotmentClassSelect();
            renderDateRangeInput();

            $('#responsibility_center_type_id').on('change', function(e) {
                @this.set('responsibilityCenterTypeId', e.target.value);
                $('#responsibilityCenterId').empty();
                $('#allotmentClassId').empty();
            });

            $('#responsibilityCenterId').on('change', function(e) {
                @this.set('responsibilityCenterId', e.target.value);
            });

            $('#allotmentClassId').on('change', function(e) {
                @this.set('allotmentClassId', e.target.value);
            });

            window.addEventListener('set-date-range', event => {
                @this.set('dateRange', $('#dateRange').val());
                @this.getDateRange();
            });

            window.addEventListener('reset-select-options', event => {
                renderAllotmentClassSelect();
                renderResponsibilityCenterSelect(@this.responsibilityCenterTypeId);
            });
        });

        function renderResponsibilityCenterTypeSelect() {
            $('#responsibility_center_type_id').html('').select2({
                placeholder: 'Select a responsibility center type.',
                width: "200px",
                ajax: {
                    url: "{{ route('reports.responsibilityCenterTypes') }}",
                    data: function(params) {
                        var query = {
                            search: params.term,
                            page: params.page || 1
                        }

                        return query;
                    },
                    processResults: function(data) {
                        return {
                            results: data.results,
                            pagination: {
                                more: data.hasMorePages,
                            },
                        };
                    }
                },
            });

            var $newOption = $("<option selected='selected'></option>")
                .val("{{ $responsibilityCenterTypeId }}")
                .text("{{ object_get($responsibilityCenterType, 'name', 'All') }}");
            $("#responsibility_center_type_id").append($newOption).trigger('change');
        }

        function renderResponsibilityCenterSelect(responsibilityCenterTypeId = null) {
            const selectedResponsibilityCenterType = responsibilityCenterTypeId != 'all' 
                ? responsibilityCenterTypeId : null;
            
            $('#responsibilityCenterId').html('').select2({
                placeholder: 'Select a responsibility center.',
                width: "200px",
                ajax: {
                    url: "{{ route('reports.responsibilityCenters') }}",
                    data: function(params) {
                        var query = {
                            selectedResponsibilityCenterType,
                            search: params.term,
                            page: params.page || 1
                        }

                        return query;
                    },
                    processResults: function(data) {
                        return {
                            results: data.results,
                            pagination: {
                                more: data.hasMorePages,
                            },
                        };
                    }
                },
            });

            var $newOption = $("<option selected='selected'></option>")
                .val(@this.responsibilityCenterId).text(@this.responsibilityCenterText);
            $("#responsibilityCenterId").append($newOption).trigger('change');
        }

        function renderAllotmentClassSelect() {
            $('#allotmentClassId').html('').select2({
                placeholder: 'Select an allotment class.',
                width: '200px',
                ajax: {
                    url: "{{ route('reports.allotmentClasses') }}",
                    data: function(params) {
                        var query = {
                            search: params.term,
                            page: params.page || 1
                        }

                        return query;
                    },
                    processResults: function(data) {
                        return {
                            results: data.results,
                            pagination: {
                                more: data.hasMorePages,
                            },
                        };
                    }
                },
            });

            const selectedAllotmentClass = $("<option selected='selected'></option>")
                .val(@this.allotmentClassId).text("{{ object_get($selectedAllotmentClass, 'class', 'All') }}");
            $("#allotmentClassId").append(selectedAllotmentClass).trigger('change');
        }

        function renderDateRangeInput() {
            const dateRange = $('#dateRange');
            let options = {
                autoApply: true,
                startDate: new Date(@this.selectedYear, 0, 1),
                endDate: new Date(@this.selectedYear, 11, 31),
                minDate: new Date(@this.selectedYear, 0, 1),
                maxDate: new Date(@this.selectedYear, 11, 31),
                singleMode: false,
                numberOfColumns: 2,
                numberOfMonths: 2,
                showWeekNumbers: true,
                format: 'D MMM, YYYY',
                dropdowns: {
                    minYear: @this.selectedYear,
                    maxYear: @this.selectedYear,
                    months: true,
                },
            }

            const dateRangePicker = new Litepicker({
                element: document.getElementById('dateRange'),
                ...options,
            });
        }
    </script>
@endpush
