<!DOCTYPE html>
<html>

<head>
    <title>
        Augmentation Report for {{ date('F j, Y', strtotime($startDate)) }} to
        {{ date('F j, Y', strtotime($endDate)) }}
    </title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <style>
        * {
            font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
            font-size: 12px;
        }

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

        td {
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

        .no-border {
            border: 0;
        }

        .responsibility-center-title {
            border: 0;
            border-left: 1px solid black;
            border-bottom: 1px solid black;
        }

        .responsibility-center-values {
            border: 0;
            border-right: 1px solid black;
            border-bottom: 1px solid black;
        }

        .augmentation-start {
            border: 0;
            border-left: 1px solid black;
        }

        .augmentation-end {
            border: 0;
            border-right: 1px solid black;
        }

        .small {
            font-size: 9px;
        }

        .medium {
            font-size: 10px;
        }

        .allotment-class {
            border: 0;
            border-left: 1px solid black;
            border-right: 1px solid black;
            border-top: 1px solid black;
            text-transform: uppercase;
            font-style: italic;
        }

        .allotment-class-text {
            text-transform: uppercase;
            font-style: italic;
            font-size: 10px;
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
            AUGMENTATION
        </span>
    </div>
    @if ($responsibilityCenter)
        <table class="table table-report sm:mt-2">
            <tr>
                <td class="no-border font-bold" colspan="5">
                    Period Covered : {{ date('F j, Y', strtotime($startDate)) }} to
                    {{ date('F j, Y', strtotime($endDate)) }}
                </td>
            </tr>
            <thead>
                <tr>
                    <th colspan="2" class="text-left font-bold">
                        SOURCE
                    </th>
                    <th colspan="3" class="text-left font-bold">
                        DESTINATION
                    </th>
                </tr>
                <tr>
                    <th class="text-center">
                        DATED
                    </th>
                    <th class="text-center">
                        CHART OF ACCOUNT
                    </th>
                    <th class="text-center">
                        RESPONSIBILITY CENTER
                    </th>
                    <th class="text-center">
                        CHART OF ACCOUNT
                    </th>
                    <th class="text-center">
                        AMOUNT
                    </th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="responsibility-center-title">
                        <div>
                            <div class="font-bold small">
                                Responsibility Center
                            </div>
                            <div class="font-bold small">
                                FPP Code
                            </div>
                            <div class="font-bold small">
                                Office / Department
                            </div>
                        </div>
                    </td>
                    <td class="text-left responsibility-center-values" colspan="4">
                        <div>
                            <div class="small">
                                :
                                {{ Str::upper(object_get($responsibilityCenter->responsibilityCenterType, 'name', null)) }}
                            </div>
                            <div class="small">
                                : {{ $responsibilityCenter->code }}
                            </div>
                            <div class="small">
                                : {{ $responsibilityCenter->title }}
                            </div>
                        </div>
                    </td>
                </tr>

                @foreach ($allotmentClasses as $allotmentClassKey => $chartOfAccount)
                    @php
                        $allotmentClass = App\Models\AllotmentClass::find($allotmentClassKey);
                    @endphp
                    @if ($allotmentClass)
                        <tr>
                            <td colspan="5" class="text-left font-bold allotment-class">
                                <span class="small">
                                    {{ $allotmentClass->class }}
                                </span>
                            </td>
                        </tr>
                        @php
                            $augmentations = App\Models\Augmentation::where('source_responsibility_center_id', $responsibilityCenter->id)
                                ->whereHas('sourceChartOfAccount', function ($query) use ($allotmentClass) {
                                    $query->where('allotment_class_id', $allotmentClass->id);
                                })
                                ->get();
                        @endphp
                        @foreach ($augmentations as $augmentation)
                            <tr>
                                <td class="augmentation-start text-center no-border">
                                    {{ date('F j, Y', strtotime($augmentation->date_entry)) }}
                                </td>
                                <td class="text-center no-border">
                                    {{ $augmentation->sourceChartOfAccount->name }}<br />
                                    ({{ $augmentation->sourceChartOfAccount->code }})
                                </td>
                                <td class="text-center no-border">
                                    {{ $augmentation->destinationResponsibilityCenter->title }}<br />
                                    ({{ $augmentation->destinationResponsibilityCenter->code }})
                                </td>
                                <td class="text-center no-border">
                                    {{ $augmentation->destinationChartOfAccount->name }}<br />
                                    ({{ $augmentation->destinationChartOfAccount->code }})
                                </td>
                                <td class="text-right augmentation-end no-border">
                                    {{ $augmentation->amount }}
                                </td>
                            </tr>
                        @endforeach
                        <tr>
                            <td colspan="4" class="text-right">
                                <span class="medium allotment-class-text">
                                    {{ $allotmentClass->class }}
                                </span>
                                <br />
                                <span class="medium font-bold allotment-class-text">
                                    TOTAL {{ $responsibilityCenter->code }}
                                </span>
                                <br />
                                <span class="medium font-bold">
                                    TOTAL
                                </span>
                            </td>
                            <td colspan="1" class="text-right">
                                <span class="medium">
                                    {{ number_format($augmentations->sum('amount'), 2) }}
                                </span>
                                <br>
                                <span class="medium">
                                    {{ number_format($augmentations->sum('amount'), 2) }}
                                </span>
                                <br>
                                <span class="medium">
                                    {{ number_format($augmentations->sum('amount'), 2) }}
                                </span>
                            </td>
                        </tr>
                    @endif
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
