<!DOCTYPE html>
<html>

<head>
    <title>
        Appropriation Source Report for {{ date('F j, Y', strtotime($startDate)) }} to
        {{ date('F j, Y', strtotime($endDate)) }}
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

        .whitespace-no-wrap {
            white-space: nowrap;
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
    <div class="text-center">
        <span class="d-block">Republic of the Philippines</span>
        <span class="d-block">Province of Palawan</span>
        <span class="d-block">Municipality of Dr. Jose P. Rizal</span>
        <span class="d-block">MUNICIPAL BUDGET OFFICE</span>
        <span class="d-block blank-space font-bold">
            Appropriation Source
        </span>
        <span class="text-center">
            {{ date('F j, Y', strtotime($startDate)) }} to {{ date('F j, Y', strtotime($endDate)) }}
        </span>
    </div>
    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 30%;">
                    APPROPRIATION SOURCE
                </th>
                <th class="text-center">
                    LEGAL BASIS
                </th>
                <th class="text-center">
                    TOTAL AMOUNT
                </th>
            </tr>
        </thead>
        <tbody>
            @foreach ($appropriationSources as $appropriationSource)
                <tr>
                    <td class="text-center">
                        {{ $appropriationSource->title }}
                    </td>
                    <td class="text-center">
                        {{ $appropriationSource->description }}
                    </td>
                    <td class="text-center">
                        {{ $appropriationSource->getAppropriationAdjustmentAmount(['startDate' => $startDate, 'endDate' => $endDate]) }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="no-border">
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
                    @if ($rightSignatory)
                        <span class="d-block font-bold">
                            {{ strtoupper($rightSignatory->label) }}:
                        </span>
                    @endif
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
                    @if ($rightSignatory)
                        <span class="d-block text-md font-bold">
                            {{ strtoupper($rightSignatory->name) }}
                        </span>

                        <span class="d-block">
                            {{ $rightSignatory->position }}
                        </span>
                    @endif
                </td>
            </tr>
        </tbody>
    </table>
</body>

</html>
