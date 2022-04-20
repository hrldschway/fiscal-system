<!DOCTYPE html>
<html>

<head>
    <title>
        Obligations Report for {{ date('F j, Y', strtotime($startDate)) }} to
        {{ date('F j, Y', strtotime($endDate)) }}
    </title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <style>
        * {
            font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
            font-size: 12px;
        }

        table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
        }

        th {
            font-weight: normal;
            font-size: 10px;
            border-top: 1px solid black;
            border-bottom: 1px solid black;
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

        .pl {
            padding-left: 16px;
        }

        .chart-of-account {
            font-weight: bold;
            font-style: italic;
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
            SUMMARY OF OBLIGATIONS
        </span>
    </div>
    <table>
        <tr>
            <td style="width: 18%">Responsibility Center</td>
            <td style="width: 20%">: {{ $responsibilityCenter->code }}</td>
            <td colspan="3"></td>
        </tr>
        <tr>
            <td style="width: 18%">FPP</td>
            <td style="width: 20%">: {{ $responsibilityCenter->code }}</td>
            <td colspan="3"></td>
        </tr>
        <tr>
            <td style="width: 18%">Office / Department</td>
            <td style="width: 20%">: {{ $responsibilityCenter->title }}</td>
            <td style="width: 17%"></td>
            <td colspan="2">Period Covered : <strong>{{ $startDate }} to {{ $endDate }}</strong></td>
        </tr>
        <thead>
            <tr>
                <th class="text-left" style="width: 15%">
                    DATE ENTRY
                </th>
                <th class="text-left" style="width: 20%">
                    OBR No.
                </th>
                <th class="text-left" style="width: 20%">
                    PAYEE
                </th>
                <th class="text-left" style="width: 30%">
                    PARTICULARS
                </th>
                <th class="text-right" style="width: 15%">
                    AMOUNT
                </th>
            </tr>
        </thead>
        <tbody>
            @foreach ($allotmentClasses as $allotmentClassKey => $chartOfAccounts)
                @php $allotmentClass = App\Models\AllotmentClass::find($allotmentClassKey) @endphp
                <tr>
                    <td colspan="2">
                        <div class="font-bold font-small">
                            {{ Str::upper($allotmentClass->class) }}
                        </div>
                    </td>
                    <td colspan="3"></td>
                </tr>
                @foreach ($chartOfAccounts as $chartOfAccount)
                    <tr>
                        <td class="text-left pl" colspan="3">
                            <div class="chart-of-account font-small">
                                {{ $chartOfAccount->code }} -
                                {{ $chartOfAccount->name }}
                            </div>
                        </td>
                        <td colspan="2"></td>
                    </tr>
                    @php
                        $cards = App\Models\Card::where('responsibility_center_id', $responsibilityCenter->id)
                            ->whereHas('cardItems', function ($query) use($chartOfAccount) {
                                $query->where('chart_of_account_id', $chartOfAccount->id);
                            })
                            ->get();
                    @endphp
                    @foreach ($cards as $card)
                        <tr>
                            <td class="text-left pl font-small">
                                {{ $card->created_at->format('m-d-Y') }}
                            </td>
                            <td class="text-left font-small">
                                {{ $card->obligation_number }}
                            </td>
                            <td class="text-left font-small">
                                {{ $card->payeeable->name }}
                            </td>
                            <td class="text-left font-small">
                                {{ Str::upper($chartOfAccount->name) }}<br />
                            </td>
                            <td class="text-right font-small">
                                {{ number_format($card->amount, 2) }}
                            </td>
                        </tr>
                    @endforeach
                @endforeach
            @endforeach
        </tbody>
    </table>
</body>

</html>
