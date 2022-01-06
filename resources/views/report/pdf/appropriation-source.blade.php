<!DOCTYPE html>
<html>

<head>
    <title>
        Appropriation Source Report for {{ date('F j, Y', strtotime($startDate)) }} to {{ date('F j, Y', strtotime($endDate)) }}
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
                        {{ $appropriationSource->getAppropriationAdjustmentAmount(
                            ['startDate' => $startDate, 'endDate' => $endDate]) }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
