<!DOCTYPE html>
<html>

<head>
    <title>
        {{-- SAAOB Report for {{ date('F j, Y', strtotime($startDate)) }} to {{ date('F j, Y', strtotime($endDate)) }} --}}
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

        .balance {
            display: flex;
            flex-direction: column;
        }

        .bottom {
            display: flex;
            flex-direction: row;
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
            STATEMENT OF APPROPRIATION, ALLOTMENTS, OBLIGATIONS, AND BALANCES LUMP SUM
        </span>
        <span class="text-center">
            {{-- {{ date('F j, Y', strtotime($startDate)) }} to {{ date('F j, Y', strtotime($endDate)) }} --}}
            January 10, 2022 to January 11, 2022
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
            {{-- @foreach ($responsibilityCenters as $responsibilityCenter) --}}
                <tr>
                    <td>
                        <div class="font-bold">
                            GENERAL PUBLIC SERVICES
                        </div>
                    </td>
                    <td colspan="6"></td>
                </tr>
                <tr>
                    <td class="text-left">
                        <div>
                            <div class="font-bold">
                                1011
                            </div>
                            <div>
                                Executive Services
                            </div>
                        </div>
                    </td>
                    <td colspan="6"></td>
                </tr>
                <tr>
                    <td>
                        <div class="font-bold">
                            Allotment Class
                        </div>
                    </td>
                    <td colspan="6"></td>
                </tr>
                <tr>
                    <td class="text-left w-1/2">
                        <div class="font-small">Chart Of Account</div>
                        <div class="font-small">Chart Of Account</div>
                    </td>
                    <td class="text-center">
                        <div class="font-small">11-01</div>
                        <div class="font-small">11-01</div>
                    </td>
                    <td class="text-right">
                        <div class="font-small">{{ number_format(123.45, 2) }}</div>
                        <div class="font-small">{{ number_format(123.45, 2) }}</div>
                    </td>
                    <td class="text-right">
                        <div class="font-small">{{ number_format(123.45, 2) }}</div>
                        <div class="font-small">{{ number_format(123.45, 2) }}</div>
                    </td>
                    <td class="text-right">
                        <div class="font-small">{{ number_format(123.45, 2) }}</div>
                        <div class="font-small">{{ number_format(123.45, 2) }}</div>
                    </td>
                    <td class="text-right">
                        <div class="font-small">{{ number_format(123.45, 2) }}</div>
                        <div class="font-small">{{ number_format(123.45, 2) }}</div>
                    </td>
                    <td class="text-right">
                        <div class="font-small">{{ number_format(123.45, 2) }}</div>
                        <div class="font-small">{{ number_format(123.45, 2) }}</div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="italic uppercase">Total Allotment Class</div>
                    </td>
                    <td></td>
                    <td class="text-right">
                        <div>{{ number_format(123.45, 2) }}</div>
                    </td>
                    <td class="text-right">
                        <div>{{ number_format(123.45, 2) }}</div>
                    </td>
                    <td class="text-right">
                        <div>{{ number_format(123.45, 2) }}</div>
                    </td>
                    <td class="text-right">
                        <div>{{ number_format(123.45, 2) }}</div>
                    </td>
                    <td class="text-right">
                        <div>{{ number_format(123.45, 2) }}</div>
                    </td>
                </tr>
            {{-- @endforeach --}}
        </tbody>
    </table>
</body>

</html>
