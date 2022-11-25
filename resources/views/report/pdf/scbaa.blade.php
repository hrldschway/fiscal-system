<!DOCTYPE html>
<html>

<head>
    <title>
        Statement of Comparison of Budget and Actual Amounts for Year {{ getSelectedYear() }}
    </title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <style>
        * {
            font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
            font-size: 13px;
        }

        table,
        td,
        th {
            border: 1px solid black;
        }

        table {
            width: 100%;
            margin-top: 40px;
            border-collapse: collapse;
        }

        th {
            font-weight: normal;
            font-size: 15px;
        }

        .bg-pink {
            background-color: #f1cde2;
        }

        .bg-light-blue {
            background-color: #bddeee;
        }

        .bg-orange {
            background-color: #e7c75d;
        }

        .bg-leight-pink {
            background-color: #edbbfa;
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

        .logo {
            height: 70px;
            width: 70px;
            top: 0;
            left: 0;
            position: fixed;
        }

        .text-lg {
            font-size: 16px !important;
        }
    </style>
</head>

<body>
    {{-- <div class="text-left">
        <img class="logo" src="{{ public_path('rizal-logo.png') }}" alt="">
    </div> --}}
    <div class="text-center">
        <span class="d-block text-lg">
            Municipality of Dr. Jose P. Rizal
        </span>
        <span class="d-block text-lg">
            Statement of Comparison of Budget and Actual Amounts
        </span>
        <span class="text-center text-lg">
            For the Year Ended December 31, {{ getSelectedYear() }}
        </span>
    </div>
    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 25%;">Particulars</th>
                <th class="text-center" style="width: 15%">Annual Budget</th>
                <th class="text-center" style="width: 15%">Final</th>
                <th class="text-center" style="width: 15%">Difference Original and Final</th>
                <th class="text-center" style="width: 15%">Actual Amounts</th>
                <th class="text-center" style="width: 15%">Difference Final Budget and Actual</th>
            </tr>
        </thead>
        <tbody>
            <tr class="intro-x h-auto">
                <td class="text-left" colspan="10">
                    {{ $scbaaRoot->name }}
                </td>
            </tr>

            @foreach ($subScbaas as $subScbaa)
                <tr class="intro-x h-auto">
                    <td class="text-left" colspan="10">
                        {{ $subScbaa->name }}
                    </td>
                </tr>
            @endforeach

            @foreach ($scbaaParticulars as $scbaaParticular)
                <tr class="intro-x h-auto">
                    <td class="text-left" style="width: 25%">
                        <div class="@if ($scbaaParticular->depth === 1) font-semibold @endif"
                            style="@php echo 'margin-left: ' . ($scbaaParticular->depth * 20) . 'px' @endphp">
                            {{ $scbaaParticular->name }}
                        </div>
                    </td>

                    <td class="text-right" style="width: 15%">
                        @if ($scbaaParticular->scbaaAmount->original)
                            @money($scbaaParticular->scbaaAmount->original, 'PHP')
                        @endif
                    </td>

                    <td class="text-right bg-pink" style="width: 15%">
                        @if ($scbaaParticular->scbaaAmount->final)
                            @money($scbaaParticular->scbaaAmount->final ?? 0, 'PHP')
                        @endif

                    </td>
                    <td class="text-right bg-light-blue" style="width: 15%">
                        @if ($scbaaParticular->scbaaAmount->original_final_difference)
                            @money($scbaaParticular->scbaaAmount->original_final_difference, 'PHP')
                        @endif
                    </td>
                    <td class="text-right bg-orange" style="width: 15%">
                        @if ($scbaaParticular->scbaaAmount->actual_amount)
                            @money($scbaaParticular->scbaaAmount->actual_amount ?? 0, 'PHP')
                        @endif
                    </td>
                    <td class="text-right bg-orange" style="width: 15%">
                        @if ($scbaaParticular->scbaaAmount->final_actual_amount_difference)
                            @money($scbaaParticular->scbaaAmount->final_actual_amount_difference ?? 0, 'PHP')
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
