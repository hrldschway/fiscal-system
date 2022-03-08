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
        th,
        tr {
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

        .border-color-gray {
            border-top: 1px solid #808080 !important;
            border-bottom: 1px solid #808080 !important;
        }

        .border-right-gray {
            border-right: 1px solid #808080 !important;
        }  
        .border-left-gray {
            border-left: 1px solid #808080 !important;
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
                    <tr class="border-color-gray">
                        <td class="border-color-gray" colspan="4">
                            <div class="font-bold italic">
                                {{ Str::upper($allotmentClass->class) }}
                            </div>
                        </td>
                        @foreach ($chartOfAccounts as $chartOfAccount)
                        <tr>
                            <td class="border-color-gray" colspan="4">
                                {{ $chartOfAccount->name }}
                                @php
                                $allotmentReleaseOrderItems = $chartOfAccount
                                    ->allotmentReleaseOrderItems()
                                    ->whereHas('allotmentReleaseOrder', function ($query) use ($startDate, $endDate) {
                                        $query->whereBetween('date_of_issue', [$startDate, $endDate]);
                                    })
                                    ->get();
                                @endphp
                                @foreach ($allotmentReleaseOrderItems as $allotmentReleaseOrderItem)
                                <tr>
                                    <td class="border-color-gray border-right-gray">
                                        <div class="ml-8 font-small">
                                            {{ $allotmentReleaseOrderItem->allotmentReleaseOrder->date_of_issue }}
                                        </div>
                                    </td>
                                    <td class="border-color-gray border-right-gray">
                                        <div class="font-small">
                                            {{ object_get($allotmentReleaseOrderItem, 'reference_no', 'Reference No.') }}
                                        </div>
                                    </td>
                                    <td class="border-color-gray border-right-gray">
                                        <div class="font-small">
                                            {{ Str::title(Str::snake(class_basename($allotmentReleaseOrderItem->allotmentReleaseOrder), ' ')) }}
                                        </div>
                                    </td>
                                    <td class="text-right border-left-gray border-color-gray">
                                        <div class="font-small">
                                            {{ number_format($allotmentReleaseOrderItem->total_release, 2) }}
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </td>
                        </tr>
                        <tr>
                            <td colspan="4" class="border-color-gray text-right">
                                <div class="font-bold font-small">
                                    Total {{ $chartOfAccount->code }}:
                                    {{ number_format($allotmentReleaseOrderItems->sum('total_release'), 2) }}
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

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
