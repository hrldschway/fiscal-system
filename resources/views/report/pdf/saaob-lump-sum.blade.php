<!DOCTYPE html>
<html>

<head>
    <title>
        SAAOB LUMP Sum for year {{ Carbon\Carbon::today()->startOfYear()->format('F j, Y') }} to
        {{ Carbon\Carbon::today()->format('F j, Y') }}
    </title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <style>
        * {
            font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
            font-size: 12px;
        }

        table,
        td,
        th {
            border: 1px solid black;
        }

        table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
        }

        th {
            font-weight: normal;
            font-size: 9px;
        }

        .d-block {
            display: block;
        }

        .d-inline {
            display: inline;
        }

        .d-inline-block {
            display: inline-block;
        }

        .text-center {
            text-align: center;
        }

        .text-left {
            text-align: start;
        }

        .text-right {
            text-align: right;
        }

        .blank-space {
            line-height: 3;
        }

        .font-bold {
            font-weight: bold;
        }

        .font-small {
            font-size: 9px;
        }

        .balance {
            display: flex;
            flex-direction: column;
        }

        .bottom {
            display: flex;
            flex-direction: row;
        }

        .uppercase {
            text-transform: uppercase;
        }

        .italic {
            font-style: italic;
        }

        .items-center {
            display: flex;
            align-items: center;
        }

        .mt-15 {
            margin-top: 20px;
        }

        .ml-100 {
            margin-left: 100px;
        }

        .ml-75 {
            margin-left: 75px;
        }

        .mr-100 {
            margin-right: 100px;
        }

        .mr-50 {
            margin-right: 50px;
        }

        .border-bottom {
            border-bottom: 1px solid #acacac;
        }

        /* .border-bottom:last-child {
            border-bottom: 1px solid red !important;
        } */

        /* .border-bottom-tr:last-child {
            border-bottom: 1px solid red !important;
        } */
        .border-right {
            border-right: 1px solid black !important;
        }

        .border-top {
            border-top: 1px solid green !important;
        }

        .border-left {
            border-left: 1px solid black !important;
        }

    </style>
</head>

<body>
    <div class="text-center">
        <span class="d-block">Republic of the Philippines</span>
        <span class="d-block">Province of Palawan</span>
        <span class="d-block">Municipality of Dr. Jose P. Rizal</span>
        <span class="d-block">MUNICIPAL BUDGET OFFICE</span>
        <span class="d-block blank-space font-bold">
            STATEMENT OF APPROPRIATION, ALLOTMENTS, OBLIGATIONS, AND BALANCES
        </span>
        <span class="text-center">
            As of {{ Carbon\Carbon::today()->format('F j, Y') }}
        </span>
    </div>
    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 30%;">
                    FUNCTION / PROGRAM <br /> PROJECT / ACTIVITY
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
            @php
                $totalAppropriation = 0;
                $totalAllotment = 0;
                $totalObligation = 0;
                $totalAppropriationBalance = 0;
                $totalAllotmentBalance = 0;
            @endphp
            @foreach ($responsibilityCenterType->responsibilityCenters as $responsibilityCenter)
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
                    $allotmentClasses = App\Http\Livewire\Report\Saaob\LumpSum::getAllotmentClasses($responsibilityCenter);
                @endphp
                @foreach ($allotmentClasses as $allotmentClassKey => $chartOfAccounts)
                    @php $allotmentClass = App\Models\AllotmentClass::find($allotmentClassKey) @endphp
                    <tr>
                        <td class="border-bottom">
                            <div class=" font-bold italic uppercase">
                                {{ object_get($allotmentClass, 'class', null) }}
                            </div>
                        </td>
                        <td colspan="6" class="border-bottom"></td>
                        @foreach ($chartOfAccounts as $chartOfAccount)
                            <tr class="border-right border-left">
                                <td class="border-bottom border-right text-left w-1/2">
                                    <div class="font-small">{{ object_get($chartOfAccount, 'name', null) }}</div>
                                </td>
                                <td class="border-bottom border-right text-center">
                                    <div class="font-small">{{ object_get($chartOfAccount, 'code', null) }}</div>
                                </td>
                                <td class="border-bottom border-right text-right">
                                    @php $totalAllotmentClassAppropriation = 0; @endphp
                                    {{-- @foreach ($chartOfAccounts as $chartOfAccount) --}}
                                        @php
                                            $totalAllotmentClassAppropriation += object_get($chartOfAccount->saaobReport, 'appropriation', 0);
                                        @endphp
                                    {{-- @endforeach --}}
                                    <div class="font-small">
                                        {{ number_format(object_get($chartOfAccount->saaobReport, 'appropriation', 0), 2) }}
                                    </div>
                                </td>
                                <td class="border-bottom border-right text-right">
                                    @php $totalAllotmentClassAllotment = 0; @endphp
                                    {{-- @foreach ($chartOfAccounts as $chartOfAccount) --}}
                                        @php
                                            $totalAllotmentClassAllotment += object_get($chartOfAccount->saaobReport, 'allotment', 0);
                                        @endphp
                                    {{-- @endforeach --}}
                                    <div class="font-small">
                                        {{ number_format(object_get($chartOfAccount->saaobReport, 'allotment', 0), 2) }}
                                    </div>
                                </td>
                                <td class="border-bottom border-right text-right">
                                    @php $totalAllotmentClassObligation = 0; @endphp
                                    {{-- @foreach ($chartOfAccounts as $chartOfAccount) --}}
                                        @php
                                            $totalAllotmentClassObligation += object_get($chartOfAccount->saaobReport, 'obligations', 0);
                                        @endphp
                                    {{-- @endforeach --}}
                                    <div class="font-small">
                                        {{ number_format(object_get($chartOfAccount->saaobReport, 'obligations', 0), 2) }}
                                    </div>
                                </td>
                                <td class="border-bottom border-right text-right">
                                    @php $totalAllotmentClassAppropriationBalance = 0; @endphp
                                    {{-- @foreach ($chartOfAccounts as $chartOfAccount) --}}
                                        @php
                                            $totalAllotmentClassAppropriationBalance += object_get($chartOfAccount->saaobReport, 'appropriation_balance', 0);
                                        @endphp
                                    {{-- @endforeach --}}
                                    <div class="font-small">
                                        {{ number_format(object_get($chartOfAccount->saaobReport, 'appropriation_balance', 0), 2) }}
                                    </div>
                                </td>
                                <td class="border-bottom border-right text-right">
                                    @php $totalAllotmentClassAllotmentBalance = 0; @endphp
                                    {{-- @foreach ($chartOfAccounts as $chartOfAccount) --}}
                                        @php
                                            $totalAllotmentClassAllotmentBalance += object_get($chartOfAccount->saaobReport, 'allotment_balance', 0);
                                        @endphp
                                    {{-- @endforeach --}}
                                    <div class="font-small">
                                        {{ number_format(object_get($chartOfAccount->saaobReport, 'allotment_balance', 0), 2) }}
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
                                @foreach ($chartOfAccounts as $chartOfAccount)
                                    @php
                                        $totalAllotmentClassAppropriation += object_get($chartOfAccount->saaobReport, 'appropriation', 0);
                                    @endphp
                                @endforeach
                                <div class="font-small">
                                    @php $totalAppropriation += $totalAllotmentClassAppropriation; @endphp
                                    {{ number_format($totalAllotmentClassAppropriation, 2) }}
                                </div>
                            </td>
                            <td class="text-right">
                                @foreach ($chartOfAccounts as $chartOfAccount)
                                    @php
                                        $totalAllotmentClassAllotment += object_get($chartOfAccount->saaobReport, 'allotment', 0);
                                    @endphp
                                @endforeach
                                <div class="font-small">
                                    @php $totalAllotment += $totalAllotmentClassAllotment; @endphp
                                    {{ number_format($totalAllotmentClassAllotment, 2) }}
                                </div>
                            </td>
                            <td class="text-right">
                                @foreach ($chartOfAccounts as $chartOfAccount)
                                    @php
                                        $totalAllotmentClassObligation += object_get($chartOfAccount->saaobReport, 'obligations', 0);
                                    @endphp
                                @endforeach
                                <div class="font-small">
                                    @php $totalObligation += $totalAllotmentClassObligation; @endphp
                                    {{ number_format($totalAllotmentClassObligation, 2) }}
                                </div>
                            </td>
                            <td class="text-right">
                                @foreach ($chartOfAccounts as $chartOfAccount)
                                    @php
                                        $totalAllotmentClassAppropriationBalance += object_get($chartOfAccount->saaobReport, 'appropriation_balance', 0);
                                    @endphp
                                @endforeach
                                <div class="font-small">
                                    @php $totalAppropriationBalance += $totalAllotmentClassAppropriationBalance; @endphp
                                    {{ number_format($totalAllotmentClassAppropriationBalance, 2) }}
                                </div>
                            </td>
                            <td class="text-right">
                                @foreach ($chartOfAccounts as $chartOfAccount)
                                    @php
                                        $totalAllotmentClassAllotmentBalance += object_get($chartOfAccount->saaobReport, 'allotment_balance', 0);
                                    @endphp
                                @endforeach
                                <div class="font-small">
                                    @php $totalAllotmentBalance += $totalAllotmentClassAllotmentBalance; @endphp
                                    {{ number_format($totalAllotmentClassAllotmentBalance, 2) }}
                                </div>
                            </td>
                        </tr>
                    </tr>
                @endforeach
            @endforeach
            <tr>
                <td class="border-top">
                    <div class="font-bold italic uppercase">
                        Total {{ object_get($responsibilityCenterType, 'name', null) }}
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
        </tbody>
    </table>

    <div class="items-center mt-15">
        @if ($leftSignatory)
            <div class="text-left">
                <span class="d-block font-bold">
                    {{ strtoupper($leftSignatory->label) }}:
                </span>

                <div class="mt-10 ml-100" style="margin-top: 30px">
                    <span class="d-block text-md font-bold">
                        {{ strtoupper($leftSignatory->name) }}
                    </span>

                    <span class="d-block ml-5">
                        {{ $leftSignatory->position }}
                    </span>
                </div>
            </div> 
        @endif

        @if ($middleSignatory)
            <div class="text-center mr-50">
                <span class="d-block font-bold">
                    {{ strtoupper($middleSignatory->label) }}:
                </span>

                <div class="mt-10 ml-100" style="margin-top: 30px">
                    <span class="d-block text-md font-bold">
                        {{ strtoupper($middleSignatory->name) }}
                    </span>

                    <span class="d-block ml-5">
                        {{ $middleSignatory->position }}
                    </span>
                </div>
            </div> 
        @endif
        
        @if ($rightSignatory)
            <div class="text-right @if (!$middleSignatory) mr-50 @endif">
                <span class="d-block font-bold mr-100">
                    {{ strtoupper($rightSignatory->label) }}:
                </span>

                <div class="mt-10 ml-100" style="margin-top: 30px">
                    <span class="d-block text-md font-bold">
                        {{ strtoupper($rightSignatory->name) }}
                    </span>
                    
                    <span class="d-block">
                        {{ $rightSignatory->position }}
                    </span>
                </div>
            </div>
        @endif
    </div>
</body>

</html>
