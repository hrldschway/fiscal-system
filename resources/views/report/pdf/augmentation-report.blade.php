<!DOCTYPE html>
<html>

<head>
    <title>
        Augmentation Report for {{ date('F j, Y', strtotime($startDate)) }} to {{ date('F j, Y', strtotime($endDate)) }}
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

    </style>
</head>

<body>
    <div class="text-center">
        <span class="d-block">Republic of the Philippines</span>
        <span class="d-block">Province of Palawan</span>
        <span class="d-block">Municipality of Dr. Jose P. Rizal</span>
        <span class="d-block">MUNICIPAL BUDGET OFFICE</span>
        <span class="d-block blank-space font-bold">
            Augmentation Report
        </span>
        <span class="text-center">
            {{ date('F j, Y', strtotime($startDate)) }} to {{ date('F j, Y', strtotime($endDate)) }}
        </span>
    </div>
    @if ($responsibilityCenter)
        <table class="table table-report sm:mt-2">
            <thead>
                <tr>
                    <th colspan="2" class="text-left">
                        SOURCE
                    </th>
                    <th colspan="3" class="text-left">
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
                @if ($allotmentClass)
                    <tr>
                        <td colspan="5" class="text-left">
                            <i>{{ $allotmentClass->class }}</i>
                        </td>
                    </tr>
                @endif
                @foreach ($augmentations as $augmentation)
                    <tr class="intro-x h-auto">
                        <td class="text-left">
                            {{ date('F j, Y', strtotime($augmentation->date_entry)) }}
                        </td>
                        <td class="text-left">
                            {{ $augmentation->sourceChartOfAccount->name . '-' . $augmentation->sourceChartOfAccount->code }}
                        </td>
                        {{-- <td class="text-left">
                            <a href="{{ route('responsibilityCenters.show', $augmentation->sourceResponsibilityCenter->id) }}" class="text-theme-1 dark:text-theme-10 truncate">
                                {{ $augmentation->sourceResponsibilityCenter->code }} -
                                {{ ucwords($augmentation->sourceResponsibilityCenter->title) }}
                            </a>
                        </td> --}}
                        {{-- <td class="text-left">
                            <a href="{{ route('chartOfAccounts.show', $augmentation->sourceChartOfAccount->id) }}" class="text-theme-1 dark:text-theme-10 truncate">
                                {{ $augmentation->sourceChartOfAccount->code }} -
                                {{ ucwords($augmentation->sourceChartOfAccount->name) }}
                            </a>
                        </td> --}}
                        <td class="text-left">
                            @if ($augmentation->destinationResponsibilityCenter)
                                {{ $augmentation->destinationResponsibilityCenter->code }} -
                                {{ ucwords($augmentation->destinationResponsibilityCenter->title) }}
                            @endif
                        </td>
                        <td class="text-left">
                            @if ($augmentation->destinationChartOfAccount)
                                {{ $augmentation->destinationChartOfAccount->name }} -
                                {{ ucwords($augmentation->destinationChartOfAccount->code) }}
                            @endif
                        </td>
                        <td class="text-right">
                            {{ number_format($augmentation->amount ?? 0) }}
                        </td>
                    </tr>
                @endforeach
                <tr>
                    <td colspan="4" class="text-right flex flex-col items-end h-40">
                        @if ($allotmentClass)
                            <span>
                                <i>
                                    {{ $allotmentClass->class }}
                                </i>
                            </span><br>
                        @endif
                        <span><i><b>TOTAL {{ $responsibilityCenter->code }}</b></i></span><br>
                        <span><b>TOTAL</b></span>
                    </td>
                    <td colspan="1" class="text-right flex flex-col items-end h-40">
                        @if ($allotmentClass)
                            <span>{{ number_format($totalAugmentationAmount, 0) }}</span><br>
                        @endif
                        <span>{{ number_format($totalAugmentationAmount, 0) }}</span><br>
                        <span>{{ number_format($totalAugmentationAmount, 0) }}</span>
                    </td>
                </tr>
            </tbody>
        </table> 
    @endif
</body>

</html>
