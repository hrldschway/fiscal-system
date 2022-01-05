<!DOCTYPE html>
<html>

<head>
    <title>
        Allotment Release Order Report 
    </title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <style>
        * {
            font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
            font-size: 8px;
        }

        table,
        td,
        th {
            border: 1px solid black;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        body {
            width: 100%;
        }

        th {
            font-weight: normal;
            font-size: 10px;
        }

        .text-lg {
            font-size: 12px;
        }

        .text-md {
            font-size: 10px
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
            text-align: left;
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

        .between {
            width: 100%;
            display: flex;
            justify-content: space-between;
            flex-direction: row;
            margin-bottom: 10px;
        }

        .column {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }

        .font-italic {
            font-style: italic;
        }

        .bg-yellow {
            background-color: #ffff5b;
        }

        .bg-yellow-dark {
            background-color: #f1f128;
            padding: 5px;
        }

        .items-center {
            display: flex;
            align-items: center;
        }

        .justify-between {
            display: flex;
            justify-content: space-between;
        }

        .mt-10 {
            margin-top: 10px;
        }

        .ml-100 {
            margin-left: 100px;
        }

        .ml-5 {
            margin-left: 5px;
        }

        .ml-10 {
            margin-left: 10px;
        }

        .ml-15 {
            margin-left: 15px;
        }

        .ml-20 {
            margin-left: 20px
        }

        .ml-50 {
            margin-left: 50px;
        }

        .ml-75 {
            margin-left: 75px;
        }

        .text-pink {
            color: #db7b8b;
        }

        .w-150 {
            width: 150px;
        }

        .uppercase {
            text-transform: uppercase;
        }

    </style>
</head>

<body>
    <div class="items-center">
        <div class="text-left">
            <span class="d-block text-left">LBE FORM NO. 1, 1A & 2</span>
            <span class="d-block text-left">ARO FOR PS, MOOE & CapEx</span>
        </div>
        <div class="text-right">
            <span class="d-block text-right">|Annual Budget</span>
            <span class="d-block text-right">|Supplemental Budget</span>
            <span class="d-block text-right">|Reenacted Budget</span>
        </div>
    </div>
    <div class="text-center">
        <span class="d-block font-bold text-lg">ALLOTMENT RELEASE ORDER</span>
        <span class="d-block font-bold text-lg">FY {{ date('Y') }}</span>
    </div>
    <div class="text-left">
        <span class="d-block text-md">LGU: Municipality of Rizal, Palawan</span>
        <span class="d-block text-md">Dept/<span class="bg-yellow-dark font-bold text-lg">OFFICE OF THE MUNICIPAL BUDGET OFFICER- 1071</span></span>
        <span>Purpose: 1) For salaries and other compensation 2) For MOOE regular operation of the office.</span>
    </div>
    {{-- @if ($responsibilityCenter) --}}
        <table class="table table-report sm:mt-2">
            <thead>
                <tr class="bg-yellow">
                    <th class="text-center">
                        PPA CODE
                    </th>
                    <th class="text-center">
                        PPA DESCRIPTION
                    </th>
                    <th class="text-center">
                        OBJECT OF EXP. / ACCOUNT CODE
                    </th>
                    <th class="text-center">
                        APPROPRIATION (PS, MOOE & CapEx)
                    </th>
                    <th class="text-center">
                        FOR LATER RELEASE
                    </th>
                    <th class="text-center">
                        PREVIOUSLY RELEASE AMOUNT
                    </th>
                    <th class="text-center">
                        THIS RELEASE
                    </th>
                </tr>
            </thead>
            <tbody>
                @php
                    $totalAppropriation = [];
                    $totalForRelease = [];
                    $totalPreviousRelease = [];
                    $totalThisRelease = [];
                @endphp
                <tr>
                    <td class="text-center">(1)</td>
                    <td class="text-center">(2)</td>
                    <td class="text-center">(3)</td>
                    <td class="text-center">(4)</td>
                    <td class="text-center">(5)</td>
                    <td class="text-center">(6)</td>
                    <td class="text-center">(7)</td>
                </tr>
                @foreach ($allotmentClasses as $allotmentClassKey => $chartOfAccounts)
                    @php 
                        $allotmentClass = App\Models\AllotmentClass::find($allotmentClassKey);
                        $allotmentClassAppropriation = [];
                        $allotmentClassForRelease = [];
                        $allotmentClassPreviousRelease = [];
                        $allotmentClassThisRelease = [];
                    @endphp
                    <tr>
                        <td class="text-left">{{ $allotmentClass->code }}</td>
                        <td class="text-left uppercase">{{ $allotmentClass->class }}</td>
                        <td class="text-left"></td>
                        <td class="text-left"></td>
                        <td class="text-left"></td>
                        <td class="text-left"></td>
                        <td class="text-left"></td>
                    </tr>
                    @foreach ($chartOfAccounts as $chartOfAccount)
                        @php
                            $allotmentReleaseOrderItem = App\Models\AllotmentReleaseOrderItem::where('chart_of_account_id', $chartOfAccount->id)->first();
                            array_push($allotmentClassAppropriation, $allotmentReleaseOrderItem->total_appropriation);
                            array_push($allotmentClassForRelease, $allotmentReleaseOrderItem->reserved);
                            array_push($allotmentClassPreviousRelease, $allotmentReleaseOrderItem->prior_release);
                            array_push($allotmentClassThisRelease, $allotmentReleaseOrderItem->present_release);
                        @endphp
                        <tr>
                            <td class="text-left"></td>
                            <td class="text-left">{{ $chartOfAccount->name }}</td>
                            <td class="text-center">{{ $chartOfAccount->code }}</td>
                            <td class="text-right">{{ number_format($allotmentReleaseOrderItem->total_appropriation, 2) }}</td>
                            <td class="text-right">{{ number_format($allotmentReleaseOrderItem->reserved, 2) }}</td>
                            <td class="text-right">{{ number_format($allotmentReleaseOrderItem->prior_release, 2) }}</td>
                            <td class="text-right">{{ number_format($allotmentReleaseOrderItem->present_release, 2) }}</td>
                        </tr>
                    @endforeach
                    @php 
                        array_push($totalAppropriation, array_sum($allotmentClassAppropriation));
                        array_push($totalForRelease, array_sum($allotmentClassForRelease));
                        array_push($totalPreviousRelease, array_sum($allotmentClassPreviousRelease));
                        array_push($totalThisRelease, array_sum($allotmentClassThisRelease));
                    @endphp
                    @if ($allotmentClass->chartOfAccounts->isNotEmpty())
                        <tr class="bg-yellow">
                            <td colspan="2" class="font-bold text-md text-right">Sub-total</td>
                            <td class="text-right font-bold text-md"></td>
                            <td class="text-right font-bold text-md">{{ number_format(array_sum($allotmentClassAppropriation), 2) }}</td>
                            <td class="text-right font-bold text-md">{{ number_format(array_sum($allotmentClassForRelease), 2) }}</td>
                            <td class="text-right font-bold text-md">{{ number_format(array_sum($allotmentClassPreviousRelease), 2) }}</td>
                            <td class="text-right font-bold text-md">{{ number_format(array_sum($allotmentClassThisRelease), 2) }}</td>
                        </tr>
                    @endif
                @endforeach
                <tr class="bg-yellow">
                    <td colspan="2" class="text-md font-bold text-right">TOTAL APPROPRIATION</td>
                    <td class="text-md font-bold text-right"></td>
                    <td class="text-md font-bold text-right">{{ number_format(array_sum($totalAppropriation), 2) }}</td>
                    <td class="text-md font-bold text-right">{{ number_format(array_sum($totalForRelease), 2) }}</td>
                    <td class="text-md font-bold text-right">{{ number_format(array_sum($totalPreviousRelease), 2) }}</td>
                    <td class="text-md font-bold text-right">{{ number_format(array_sum($totalThisRelease), 2) }}</td>
                </tr>
                <tr>
                    <td colspan="7">Amount in words: Six Hundred Thirty One Thousand Nine Hundred Forty Ones Pesos Only</td>
                </tr>
                <tr>
                    <td colspan="7">For the month of {{ date('F Y') }}</td>
                </tr>
            </tbody>
        </table>
        <div class="mt-10 text-center">
            <span>
                The allotment herein released shall be used solely for the purpose indicated and disbursements thereto shall 
                be made in accordance with existing budgeting, accounting and auditing rules and regulations. It is the primary
                responsibility of the head of the Department/Office or Unit concerned to keep the expenditures within the limits
                of the amount alloted.
            </span>
        </div>
        <div class="items-center mt-10">
            <div class="text-left">
                <span class="d-block font-bold">RECOMMENDED BY:</span>
                <div class="mt-10 ml-75">
                    <span class="d-block text-md font-bold">VILMAR B. MANAEG</span>
                    <span class="d-block ml-5">Municipal Budget Officer</span>
                </div>
            </div>

            <div class="text-center">
                <span class="d-block font-bold">APPROVED:</span>
                <div class="mt-10 ml-100">
                    <span class="d-block text-md font-bold">OTOL J. ODI</span>
                    <span class="d-block">Municipal Mayor</span>
                </div>
            </div>
            <div class="text-right">
                <span class="d-block mt-10 text-pink text-lg font-bold font-italic">ARO NO. {{ date('Y-') }}</span>
                <span class="d-block mt-10">Date of Issue: {{ date('F, j Y') }}</span>
                <span class="d-block">Page 1 of 1 pages</span>
            </div>
        </div>
    {{-- @endif --}}
</body>

</html>
