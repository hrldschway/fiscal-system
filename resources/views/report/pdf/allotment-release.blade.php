<!DOCTYPE html>
<html>

<head>
    <title>
        Allotment Release Report for {{ date('F j, Y', strtotime($startDate)) }} to {{ date('F j, Y', strtotime($endDate)) }}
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
            font-size: 10px;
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
            ALLOTMENT RELEASE REPORT
        </span>
        <span class="text-center">
            {{ date('F j, Y', strtotime($startDate)) }} to {{ date('F j, Y', strtotime($endDate)) }}
        </span>
    </div>
    @if ($responsibilityCenter)
        <table class="table table-report sm:mt-2">
            <thead>
                <tr>
                    <th class="text-left">
                        DATED
                    </th>
                    <th class="text-center">
                        REFERENCE NO.
                    </th>
                    <th class="text-center">
                        SOURCE
                    </th>
                    <th class="text-center">
                        AMOUNT
                    </th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="text-left">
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
                    <td colspan="3"></td>
                </tr>
                @foreach ($allotmentClasses as $allotmentClassKey => $chartOfAccounts)
                    @php $allotmentClass = App\Models\AllotmentClass::find($allotmentClassKey) @endphp
                    <tr>
                        <td class="text-left">
                            <div class="grid grid-flow-row auto-rows-max">
                                <div class="font-bold italic">
                                    {{ Str::upper($allotmentClass->class) }}
                                </div>
                                @foreach ($chartOfAccounts as $chartOfAccount)
                                    <div class="ml-4 font-small">{{ $chartOfAccount->name }}
                                    </div>
                                    @php
                                        $allotmentReleaseOrderItems = $chartOfAccount
                                            ->allotmentReleaseOrderItems()
                                            ->whereHas('allotmentReleaseOrder', function ($query) use ($startDate, $endDate) {
                                                $query->whereBetween('date_of_issue', [$startDate, $endDate]);
                                            })
                                            ->get();
                                    @endphp
                                    @foreach ($allotmentReleaseOrderItems as $allotmentReleaseOrderItem)
                                        <div class="ml-8 font-small">
                                            {{ $allotmentReleaseOrderItem->allotmentReleaseOrder->date_of_issue }}
                                        </div>
                                    @endforeach
                                    <div>&nbsp;</div>
                                @endforeach
                            </div>
                        </td>
                        <td class="text-center">
                            <div class="grid grid-flow-row auto-rows-max">
                                <div>&nbsp;</div>
                                @foreach ($chartOfAccounts as $chartOfAccount)
                                    <div class="ml-4">&nbsp;</div>
                                    @php
                                        $allotmentReleaseOrderItems = $chartOfAccount
                                            ->allotmentReleaseOrderItems()
                                            ->whereHas('allotmentReleaseOrder', function ($query) use ($startDate, $endDate) {
                                                $query->whereBetween('date_of_issue', [$startDate, $endDate]);
                                            })
                                            ->get();
                                    @endphp
                                    @foreach ($allotmentReleaseOrderItems as $allotmentReleaseOrderItem)
                                        <div class="font-small">
                                            {{ object_get($allotmentReleaseOrderItem, 'reference_no', 'Reference No.') }}
                                        </div>
                                    @endforeach
                                    <div>&nbsp;</div>
                                @endforeach
                            </div>
                        </td>
                        <td class="text-center">
                            <div class="grid grid-flow-row auto-rows-max">
                                <div>&nbsp;</div>
                                @foreach ($chartOfAccounts as $chartOfAccount)
                                    <div class="ml-4">&nbsp;</div>
                                    @php
                                        $allotmentReleaseOrderItems = $chartOfAccount
                                            ->allotmentReleaseOrderItems()
                                            ->whereHas('allotmentReleaseOrder', function ($query) use ($startDate, $endDate) {
                                                $query->whereBetween('date_of_issue', [$startDate, $endDate]);
                                            })
                                            ->get();
                                    @endphp
                                    @foreach ($allotmentReleaseOrderItems as $allotmentReleaseOrderItem)
                                        <div class="font-small">
                                            {{ Str::title(Str::snake(class_basename($allotmentReleaseOrderItem->allotmentReleaseOrder), ' ')) }}
                                        </div>
                                    @endforeach
                                    <div>&nbsp;</div>
                                @endforeach
                            </div>
                        </td>
                        <td class="text-right">
                            <div class="grid grid-flow-row auto-rows-max">
                                <div>&nbsp;</div>
                                @foreach ($chartOfAccounts as $chartOfAccount)
                                    <div class="ml-4">&nbsp;</div>
                                    @php
                                        $allotmentReleaseOrderItems = $chartOfAccount
                                            ->allotmentReleaseOrderItems()
                                            ->whereHas('allotmentReleaseOrder', function ($query) use ($startDate, $endDate) {
                                                $query->whereBetween('date_of_issue', [$startDate, $endDate]);
                                            })
                                            ->get();
                                    @endphp
                                    @foreach ($allotmentReleaseOrderItems as $allotmentReleaseOrderItem)
                                        <div class="font-small">
                                            {{ number_format($allotmentReleaseOrderItem->total_release, 2) }}
                                        </div>
                                    @endforeach
                                    <div class="font-bold">
                                        Total {{ $chartOfAccount->code }}:
                                        {{ number_format($allotmentReleaseOrderItems->sum('total_release'), 2) }}
                                    </div>
                                @endforeach
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>

</html>
