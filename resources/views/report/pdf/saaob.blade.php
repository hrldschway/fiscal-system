<!DOCTYPE html>
<html>

<head>
    <title>
        SAAOB Report for {{ date('F j, Y', strtotime($startDate)) }} to {{ date('F j, Y', strtotime($endDate)) }}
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

        .no-border {
            border: 0;
        }

        .nox-border {
            border-top: 0;
            border-bottom: 0;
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
            {{ date('F j, Y', strtotime($startDate)) }} to {{ date('F j, Y', strtotime($endDate)) }}
        </span>
    </div>

    @foreach ($responsibilityCenters as $responsibilityCenter)
        <table>
            <tbody>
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
                <tr>
                    <td>
                        <div class="font-bold">
                            {{ Str::upper(object_get($responsibilityCenter->responsibilityCenterType, 'name', null)) }}
                        </div>
                    </td>
                    <td colspan="6"></td>
                </tr>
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


                @php
                    $totalAppropriation = 0;
                    $totalAllotment = 0;
                    $totalObligation = 0;
                    $totalAppropriationBalance = 0;
                    $totalAllotmentBalance = 0;
                @endphp

                @php
                    $selectedAllotmentClass = App\Models\AllotmentClass::find(request()->allotmentClassId);
                    $dateRange = $startDate && $endDate ? ['startDate' => $startDate, 'endDate' => $endDate] : [];
                    $allotmentClasses = App\Models\ChartOfAccount::withResponsibilityCenter($responsibilityCenter->id, object_get($selectedAllotmentClass, 'id', null), $dateRange)
                        ->get()->groupBy('allotment_class_id');
                @endphp

                @foreach ($allotmentClasses as $allotmentClassKey => $chartOfAccounts)
                    @php $allotmentClass = App\Models\AllotmentClass::find($allotmentClassKey) @endphp
                    <tr>
                        <td>
                            <div class="font-bold">
                                {{ Str::upper($allotmentClass->class) }}
                            </div>
                        </td>
                        <td colspan="6"></td>
                    </tr>

                    @php
                        $totalAllotmentClassAppropriation = 0;
                        $totalAllotmentClassAllotment = 0;
                        $totalAllotmentClassObligation = 0;
                        $totalAllotmentClassAppropriationBalance = 0;
                        $totalAllotmentClassAllotmentBalance = 0;
                    @endphp

                    @foreach ($chartOfAccounts as $chartOfAccount)
                        <tr>
                            <td class="text-left nox-border">
                                <div class="font-small">
                                    {{ object_get($chartOfAccount, 'name', null) }}
                                </div>
                            </td>
                            <td class="text-center nox-border">
                                <div class="font-small">
                                    {{ object_get($chartOfAccount, 'code', null) }}
                                </div>
                            </td>
                            <td class="text-right nox-border">
                                @php
                                    $appropriationAmount = $chartOfAccount->getResponsibilityCenterTotalAppropriationAmount($responsibilityCenter->id, ['startDate' => $startDate, 'endDate' => $endDate]);
                                    $totalAllotmentClassAppropriation += $appropriationAmount;
                                @endphp
                                <div class="font-small">
                                    {{ number_format($appropriationAmount, 2) }}
                                </div>
                            </td>
                            <td class="text-right nox-border">
                                @php
                                    $allotmentAmount = $chartOfAccount->getResponsibilityCenterTotalAllotmentAmount($responsibilityCenter->id, ['startDate' => $startDate, 'endDate' => $endDate]);
                                    $totalAllotmentClassAllotment += $allotmentAmount;
                                @endphp
                                <div class="font-small">
                                    {{ number_format($allotmentAmount, 2) }}
                                </div>
                            </td>
                            <td class="text-right nox-border">
                                @php
                                    $obligationAmount = $chartOfAccount->getResponsibilityCenterTotalObligationAmount($responsibilityCenter->id, ['startDate' => $startDate, 'endDate' => $endDate]);
                                    $totalAllotmentClassObligation += $obligationAmount;
                                @endphp
                                <div class="font-small">
                                    {{ number_format($obligationAmount, 2) }}
                                </div>
                            </td>
                            <td class="text-right nox-border">
                                @php
                                    $balanceAppropriationAmount = $chartOfAccount->getResponsibilityCenterBalanceAppropriationAmount($responsibilityCenter->id, ['startDate' => $startDate, 'endDate' => $endDate]);
                                    $totalAllotmentClassAppropriationBalance += $balanceAppropriationAmount;
                                @endphp
                                <div class="font-small">
                                    {{ number_format($balanceAppropriationAmount, 2) }}
                                </div>
                            </td>
                            <td class="text-right nox-border">
                                @php
                                    $balanceAllotmentAmount = $chartOfAccount->getResponsibilityCenterBalanceAllotmentAmount($responsibilityCenter->id, ['startDate' => $startDate, 'endDate' => $endDate]);
                                    $totalAllotmentClassAllotmentBalance += $balanceAllotmentAmount;
                                @endphp
                                <div class="font-small">
                                    {{ number_format($balanceAllotmentAmount, 2) }}
                                </div>
                            </td>
                        </tr>
                    @endforeach

                    <tr>
                        <td>
                            <div class="font-bold italic uppercase font-small">
                                Total {{ $allotmentClass->class }}
                            </div>
                        </td>
                        <td></td>
                        <td class="text-right">
                            @php $totalAppropriation += $totalAllotmentClassAppropriation; @endphp
                            <div class="font-small">
                                {{ number_format($totalAllotmentClassAppropriation, 2) }}
                            </div>
                        </td>
                        <td class="text-right">
                            @php $totalAllotment += $totalAllotmentClassAllotment; @endphp
                            <div class="font-small">
                                {{ number_format($totalAllotmentClassAllotment, 2) }}
                            </div>
                        </td>
                        <td class="text-right">
                            @php $totalObligation += $totalAllotmentClassObligation; @endphp
                            <div class="font-small">
                                {{ number_format($totalAllotmentClassObligation, 2) }}
                            </div>
                        </td>
                        <td class="text-right">
                            @php $totalAppropriationBalance += $totalAllotmentClassAppropriationBalance; @endphp
                            <div class="font-small">
                                {{ number_format($totalAllotmentClassAppropriationBalance, 2) }}
                            </div>
                        </td>
                        <td class="text-right">
                            @php $totalAllotmentBalance += $totalAllotmentClassAllotmentBalance; @endphp
                            <div class="font-small">
                                {{ number_format($totalAllotmentClassAllotmentBalance, 2) }}
                            </div>
                        </td>
                    </tr>
                @endforeach

                <tr>
                    <td>
                        <div class="font-bold font-small italic uppercase">
                            Total {{ object_get($responsibilityCenter, 'title', null) }}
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
            </tbody>
        </table>
    @endforeach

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
