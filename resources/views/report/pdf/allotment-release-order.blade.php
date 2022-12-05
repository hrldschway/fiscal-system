<!DOCTYPE html>
<html>

<head>
    <title>
        Allotment Release Order Report
    </title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <style>
        * {
            font-family: 'Franklin Gothic Regular', 'Arial Narrow', Arial, sans-serif;
            font-size: 13px;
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

        th {
            font-weight: normal;
            font-size: 12px;
        }

        .text-lg {
            font-size: 13px;
        }

        .text-md {
            font-size: 12px;
        }

        .text-sm {
            font-size: 10px;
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
        }

        .items-center {
            display: flex;
            align-items: center;
        }

        .justify-between {
            display: flex;
            justify-content: space-between;
        }

        .line-height {
            line-height: 1.6;
        }

            {
            margin-top: 10px;
        }

        .mt-25 {
            margin-top: 25px;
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

        .pt-15 {
            padding-top: 15px;
        }

        .pt-25 {
            padding-top: 25px;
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

        .float-left {
            float: left;
        }

        .float-right {
            float: right;
        }

        .clearfix {
            clear: both;
        }

        .pagenum:before {
            content: counter(page);
        }

        .no-border {
            border: 0;
        }

        .nox-border {
            border-top: 0;
            border-bottom: 0;
        }
    </style>
</head>

<body>
    <div class="text-left float-left">
        <span class="d-block text-left">LBE FORM NO. 1, 1A & 2</span>
        <span class="d-block text-left">ARO FOR PS, MOOE & CapEx</span>
    </div>
    <div class="text-left float-right">
        <span class="d-block">|Annual Budget</span>
        <span class="d-block">|Supplemental Budget</span>
        <span class="d-block">|Reenacted Budget</span>
    </div>
    <div class="clearfix">
        <div class="text-center pt-25">
            <span class="d-block font-bold text-lg">ALLOTMENT RELEASE ORDER</span>
            <span class="d-block font-bold text-lg">
                FY {{ $allotmentReleaseOrder->created_at->format('Y') }}
            </span>
        </div>
        <div class="text-left line-height pt-25">
            <span class="d-block text-md">LGU: Municipality of Rizal, Palawan</span>
            <span class="d-block text-md">
                Dept / Office:
                <span class="bg-yellow-dark font-bold">
                    {{ $allotmentReleaseOrder->responsibilityCenter->title . ' - ' . $allotmentReleaseOrder->responsibilityCenter->code }}
                </span>
            </span>
            <span class="text-md">
                Purpose: {{ $allotmentReleaseOrder->purpose }}
            </span>
        </div>

        <table class="table table-report sm:mt-2">
            <thead>
                <tr class="bg-yellow">
                    <th class="text-center" style="width: 5%">
                        PPA CODE
                    </th>
                    <th class="text-center" style="width: 30%">
                        PPA DESCRIPTION
                    </th>
                    <th class="text-center" style="width: 13%">
                        OBJECT OF EXP. / ACCOUNT CODE
                    </th>
                    <th class="text-center" style="width: 13%">
                        APPROPRIATION (PS, MOOE & CapEx)
                    </th>
                    <th class="text-center" style="width: 13%">
                        FOR LATER RELEASE
                    </th>
                    <th class="text-center" style="width: 13%">
                        PREVIOUSLY RELEASE AMOUNT
                    </th>
                    <th class="text-center" style="width: 13%">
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
                        <td class="text-center">{{ $allotmentClass->code }}</td>
                        <td class="text-left uppercase">{{ $allotmentClass->class }}</td>
                        <td class="text-left"></td>
                        <td class="text-left"></td>
                        <td class="text-left"></td>
                        <td class="text-left"></td>
                        <td class="text-left"></td>
                    </tr>
                    @foreach ($chartOfAccounts as $chartOfAccount)
                        @php
                            $allotmentReleaseOrderItems = App\Models\AllotmentReleaseOrderItem::where('chart_of_account_id', $chartOfAccount->id)
                                ->whereHas('allotmentReleaseOrder', function ($query) use ($allotmentReleaseOrder) {
                                    $query->where('responsibility_center_id', $allotmentReleaseOrder->responsibilityCenter->id);
                                })
                                ->where('state', App\Enums\AroState::APPROVED);
                            
                            $aroItemIds = $allotmentReleaseOrderItems->pluck('id');
                            
                            if (
                                $allotmentReleaseOrder
                                    ->allotmentReleaseOrderItems()
                                    ->whereIn('id', $aroItemIds)
                                    ->count() > 0
                            ) {
                                $allotmentReleaseOrderItems->where('allotment_release_order_id', $allotmentReleaseOrder->id);
                            }
                            
                            $allotmentReleaseOrderItem = $allotmentReleaseOrderItems->latest()->first();
                            
                            if ($allotmentReleaseOrderItem) {
                                array_push($allotmentClassAppropriation, $allotmentReleaseOrderItem->total_appropriation);
                                array_push($allotmentClassForRelease, $allotmentReleaseOrderItem->reserved);
                                array_push($allotmentClassPreviousRelease, $allotmentReleaseOrderItem->prior_release);
                                if ($allotmentReleaseOrderItem->allotmentReleaseOrder->id == $allotmentReleaseOrder->id) {
                                    array_push($allotmentClassThisRelease, $allotmentReleaseOrderItem->present_release);
                                }
                            } else {
                                $chartOfAccountAppropriationAmount = $chartOfAccount
                                    ->appropriationAdjustments()
                                    ->select('amount')
                                    ->where('responsibility_center_id', $allotmentReleaseOrder->responsibility_center_id)
                                    ->sum('amount');
                                array_push($allotmentClassAppropriation, $chartOfAccountAppropriationAmount);
                            }
                        @endphp
                        <tr>
                            <td class="text-left"></td>
                            <td class="text-left">{{ $chartOfAccount->name }}</td>
                            <td class="text-center">{{ $chartOfAccount->code }}</td>
                            <td class="text-right">
                                @if ($allotmentReleaseOrderItem)
                                    {{ number_format($allotmentReleaseOrderItem->total_appropriation, 2) }}
                                @else
                                    @php
                                        $chartOfAccountAppropriationAmount = $chartOfAccount
                                            ->appropriationAdjustments()
                                            ->select('amount')
                                            ->where('responsibility_center_id', $allotmentReleaseOrder->responsibility_center_id)
                                            ->sum('amount');
                                    @endphp
                                    {{ number_format($chartOfAccountAppropriationAmount, 2) }}
                                @endif
                            </td>
                            <td class="text-right">
                                @if ($allotmentReleaseOrderItem && $allotmentReleaseOrderItem->reserved > 0)
                                    {{ number_format($allotmentReleaseOrderItem->reserved, 2) }}
                                @endif
                            </td>

                            <td class="text-right">
                                @if ($allotmentReleaseOrderItem && $allotmentReleaseOrderItem->prior_release > 0)
                                    {{ number_format($allotmentReleaseOrderItem->prior_release, 2) }}
                                @endif
                            </td>

                            <td class="text-right">
                                @if ($allotmentReleaseOrderItem &&
                                    $allotmentReleaseOrderItem->allotmentReleaseOrder->id == $allotmentReleaseOrder->id)
                                    {{ number_format($allotmentReleaseOrderItem->present_release, 2) }}
                                @endif
                            </td>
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
                            <td class="text-right font-bold text-md">
                                {{ number_format(array_sum($allotmentClassAppropriation), 2) }}</td>
                            <td class="text-right font-bold text-md">
                                {{ number_format(array_sum($allotmentClassForRelease), 2) }}</td>
                            <td class="text-right font-bold text-md">
                                {{ number_format(array_sum($allotmentClassPreviousRelease), 2) }}</td>
                            <td class="text-right font-bold text-md">
                                {{ number_format(array_sum($allotmentClassThisRelease), 2) }}</td>
                        </tr>
                    @endif
                @endforeach
                <tr class="bg-yellow">
                    <td colspan="2" class="text-md font-bold text-right">TOTAL APPROPRIATION</td>
                    <td class="text-md font-bold text-right"></td>
                    <td class="text-md font-bold text-right">{{ number_format(array_sum($totalAppropriation), 2) }}
                    </td>
                    <td class="text-md font-bold text-right">{{ number_format(array_sum($totalForRelease), 2) }}</td>
                    <td class="text-md font-bold text-right">{{ number_format(array_sum($totalPreviousRelease), 2) }}
                    </td>
                    <td class="text-md font-bold text-right">{{ number_format(array_sum($totalThisRelease), 2) }}
                    </td>
                </tr>
                <tr>
                    <td colspan="7">
                        Amount in words: {{ convertNumberToWords(array_sum($totalThisRelease)) }}
                    </td>
                </tr>
                <tr>
                    <td colspan="7">
                        For the month of {{ Carbon\Carbon::parse($allotmentReleaseOrder->date_of_issue)->format('F') }}
                    </td>
                </tr>
            </tbody>
        </table>

        <div class="text-center pt-15">
            <span class="text-sm">
                The allotment herein released shall be used solely for the purpose indicated and disbursements thereto
                shall be made in accordance with existing budgeting, accounting and auditing rules and regulations. It
                is the primary responsibility of the head of the Department/Office or Unit concerned to keep the
                expenditures within the limits of the amount alloted.
            </span>
        </div>

        <table class="no-border mt-25">
            <tbody class="no-border">
                <tr class="no-border">
                    <td class="text-right no-border whitespace-no-wrap" style="width: 16.67%">
                        @if ($leftSignatory)
                            <span class="d-block font-bold">
                                {{ strtoupper($leftSignatory->label) }}:
                            </span>
                        @endif
                    </td>
                    <td class="no-border" style="width: 16.67%">&nbsp;</td>
                    <td class="text-right no-border whitespace-no-wrap" style="width: 16.66%">
                        @if ($middleSignatory)
                            <span class="d-block font-bold">
                                {{ strtoupper($middleSignatory->label) }}:
                            </span>
                        @endif
                    </td>
                    <td class="no-border" style="width: 16.66%">&nbsp;</td>
                    <td class="text-right no-border whitespace-no-wrap" style="width: 16.67%">
                    </td>
                    <td class="no-border" style="width: 16.67%"></td>
                </tr>
                <tr>
                    <td colspan="6" class="no-border">&nbsp;</td>
                </tr>
                <tr>
                    <td colspan="6" class="no-border">&nbsp;</td>
                </tr>
                <tr class="no-border">
                    <td class="no-border" style="width: 16.67%">&nbsp;</td>
                    <td class="text-left no-border" style="width: 16.67%">
                        @if ($leftSignatory)
                            <span class="d-block text-md font-bold">
                                {{ strtoupper($leftSignatory->name) }}
                            </span>

                            <span class="d-block ml-5">
                                {{ $leftSignatory->position }}
                            </span>
                        @endif
                    </td>
                    <td class="no-border" style="width: 16.67%">&nbsp;</td>
                    <td class="text-left no-border" style="width: 16.67%">
                        @if ($middleSignatory)
                            <span class="d-block text-md font-bold">
                                {{ strtoupper($middleSignatory->name) }}
                            </span>

                            <span class="d-block ml-5">
                                {{ $middleSignatory->position }}
                            </span>
                        @endif
                    </td>
                    <td class="no-border" width="16.67%"></td>
                    <td class="text-left no-border" width="16.67%">
                        <span class="d-block text-pink text-lg font-bold font-italic">
                            ARO NO. {{ date('Y-') . $allotmentReleaseOrder->id }}
                        </span>
                        <span class="d-block">Date of Issue:
                            {{ $allotmentReleaseOrder->created_at->format('F j, Y') }}</span>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</body>

</html>
