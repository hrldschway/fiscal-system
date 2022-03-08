<!DOCTYPE html>
<html>

<head>
    <title>
        Summary Transaction Report for {{ date('F j, Y', strtotime($startDate)) }} to {{ date('F j, Y', strtotime($endDate)) }}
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
            Summary Transaction
        </span>
        <span class="text-center">
            {{ date('F j, Y', strtotime($startDate)) }} to {{ date('F j, Y', strtotime($endDate)) }}
        </span>
    </div>
    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 10%">
                    OBR No.
                </th>
                <th class="text-center">
                    DATE ENTRY
                </th>
                <th class="text-center">
                    VOUCHER NUMBER
                </th>
                <th class="text-center">
                    VOUCHER DATE
                </th>
                <th class="text-center">
                    PAYEE
                </th>
                <th class="text-center">
                    PARTICULARS
                </th>
                <th class="text-center">
                    TOTAL AMOUNT
                </th>
            </tr>
        </thead>
        <tbody>
            @foreach ($cards as $card)
                <tr class="intro-x">
                    <td class="text-left">{{ $card->obligation_number }}</td>
                    <td class="text-center">
                        {{ date('Y-m-d', strtotime($card->created_at)) }}
                    </td>
                    <td class="text-center">
                        @if ($card->voucher)
                            {{ $card->voucher->reference_number }} - {{ $card->voucher->amount ?? 0 }}
                        @endif
                    </td>
                    <td class="text-center">{{ $card->accounting_received_date }}</td>
                    <td class="text-center">
                        {{ $card->payeeable->name }}
                    </td>
                    <td class="text-center">
                        @php
                            $itemCount = 1;
                        @endphp
                        
                        @foreach ($card->cardItems as $cardItem)
                            {{ $cardItem->chartOfAccount->name }}

                            @if ($card->cardItems->count() > 1 && $itemCount < $card->cardItems->count())
                                @php
                                    $itemCount += 1;
                                @endphp
                                |
                            @endif
                        @endforeach
                    </td>
                    <td class="text-center">{{ $card->amount ?? 0 }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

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
