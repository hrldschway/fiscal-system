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
                <tr>
                    <td class="text-left w-1/2">
                        <div>
                            @foreach ($chartOfAccounts as $chartOfAccount)
                                <div class="font-small">{{ $chartOfAccount->name }}</div>
                            @endforeach
                            <div class="italic uppercase font-small">Total {{ $allotmentClass->class }}
                            </div>
                        </div>
                    </td>
                    <td class="text-center">
                        <div>
                            @foreach ($chartOfAccounts as $chartOfAccount)
                                <div class="font-small">{{ $chartOfAccount->code }}</div>
                            @endforeach
                        </div>
                        <div>&nbsp;</div>
                    </td>
                    <td class="text-right">
                        <div>
                            @php $responsibilityCenterTotalAppropriationAmount = [] @endphp
                            @foreach ($chartOfAccounts as $chartOfAccount)
                                @php
                                    $appropriationAmount = $chartOfAccount->getResponsibilityCenterTotalAppropriationAmount($responsibilityCenter->id, ['startDate' => $startDate, 'endDate' => $endDate]);
                                    array_push($responsibilityCenterTotalAppropriationAmount, $appropriationAmount);
                                @endphp
                                <div class="font-small">
                                    {{ number_format($appropriationAmount, 2) }}
                                </div>
                            @endforeach
                            <div class="font-small">
                                {{ number_format(array_sum($responsibilityCenterTotalAppropriationAmount), 2) }}
                            </div>
                        </div>
                    </td>
                    <td class="text-right">
                        <div>
                            @php $responsibilityCenterTotalAllotmentAmount = [] @endphp
                            @foreach ($chartOfAccounts as $chartOfAccount)
                                @php
                                    $allotmentAmount = $chartOfAccount->getResponsibilityCenterTotalAllotmentAmount($responsibilityCenter->id, ['startDate' => $startDate, 'endDate' => $endDate]);
                                    array_push($responsibilityCenterTotalAllotmentAmount, $allotmentAmount);
                                @endphp
                                <div class="font-small">
                                    {{ number_format($allotmentAmount, 2) }}
                                </div>
                            @endforeach
                            <div class="font-small">
                                {{ number_format(array_sum($responsibilityCenterTotalAllotmentAmount), 2) }}
                            </div>
                        </div>
                    </td>
                    <td class="text-right">
                        <div>
                            @php $responsibilityCenterTotalObligationAmount = [] @endphp
                            @foreach ($chartOfAccounts as $chartOfAccount)
                                @php
                                    $obligationAmount = $chartOfAccount->getResponsibilityCenterTotalObligationAmount($responsibilityCenter->id, ['startDate' => $startDate, 'endDate' => $endDate]);
                                    array_push($responsibilityCenterTotalObligationAmount, $obligationAmount);
                                @endphp
                                <div class="font-small">
                                    {{ number_format($obligationAmount, 2) }}
                                </div>
                            @endforeach
                            <div class="font-small">
                                {{ number_format(array_sum($responsibilityCenterTotalObligationAmount), 2) }}
                            </div>
                        </div>
                    </td>
                    <td class="text-right">
                        <div>
                            @php $responsibilityCenterBalanceAppropriationAmount = [] @endphp
                            @foreach ($chartOfAccounts as $chartOfAccount)
                                @php
                                    $balanceAppropriationAmount = $chartOfAccount->getResponsibilityCenterBalanceAppropriationAmount($responsibilityCenter->id, ['startDate' => $startDate, 'endDate' => $endDate]);
                                    array_push($responsibilityCenterBalanceAppropriationAmount, $balanceAppropriationAmount);
                                @endphp
                                <div class="font-small">
                                    {{ number_format($balanceAppropriationAmount, 2) }}
                                </div>
                            @endforeach
                            <div class="font-small">
                                {{ number_format(array_sum($responsibilityCenterBalanceAppropriationAmount), 2) }}
                            </div>
                        </div>
                    </td>
                    <td class="text-right">
                        <div>
                            @php $responsibilityCenterBalanceAllotmentAmount = [] @endphp
                            @foreach ($chartOfAccounts as $chartOfAccount)
                                @php
                                    $balanceAllotmentAmount = $chartOfAccount->getResponsibilityCenterBalanceAllotmentAmount($responsibilityCenter->id, ['startDate' => $startDate, 'endDate' => $endDate]);
                                    array_push($responsibilityCenterBalanceAllotmentAmount, $balanceAllotmentAmount);
                                @endphp
                                <div class="font-small">
                                    {{ number_format($balanceAllotmentAmount, 2) }}
                                </div>
                            @endforeach
                            <div class="font-small">
                                {{ number_format(array_sum($responsibilityCenterBalanceAllotmentAmount), 2) }}
                            </div>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
