<!DOCTYPE html>
<html>

<head>
    <title>
        Appropriation Adjustment Report for {{ date('F j, Y', strtotime($startDate)) }} to {{ date('F j, Y', strtotime($endDate)) }}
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
            font-size: 9px;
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
            APPROPRIATION ADJUSTMENT REPORT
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
                        REFERENCE
                    </th>
                    <th class="text-center">
                        CHART OF ACCOUNT
                    </th>
                    <th class="text-center">
                        AMOUNT
                    </th>
                    <th class="text-center">
                        PARTICULARS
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
                    <td colspan="4"></td>
                </tr>
                @foreach ($appropriationAdjustments as $appropriationAdjustment)
                    <tr>
                        <td class="text-left font-small">
                            {{ date('F j, Y', strtotime($appropriationAdjustment->date_of_entry)) }}
                        </td>
                        <td class="text-center font-small">
                            {{ $appropriationAdjustment->reference }}
                        </td>
                        <td class="text-center font-small">
                            {{ $appropriationAdjustment->chartOfAccount->name }} -
                            {{ $appropriationAdjustment->chartOfAccount->code }}
                        </td>
                        <td class="text-center font-small">{{ number_format($appropriationAdjustment->amount, 2) }}</td>
                        <td class="text-center font-small">{{ $appropriationAdjustment->reference_number }}</td>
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