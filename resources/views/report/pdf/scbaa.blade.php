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
            font-size: 9px;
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
            font-size: 12px;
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

        .font-bold {
            font-weight: bold;
            font-size: 12px;
            white-space: nowrap;
        }

        .font-semibold {
            font-weight: bold;
            font-size: 11px;
            white-space: nowrap;
        }

        .font-medium {
            font-weight: normal;
            font-size: 10px;
            white-space: nowrap;
        }

        .font-regular {
            font-weight: normal;
            font-size: 9px;
            white-space: nowrap;
        }

        .font-small {
            font-size: 9px;
        }

        .logo {
            height: 70px;
            width: 70px;
            top: 0;
            left: 0;
            position: fixed;
        }

        .text-lg {
            font-size: 15px !important;
        }

    </style>
</head>

<body>
    <div class="text-left">
        <img class="logo" src="{{ public_path('rizal-logo.png') }}" alt="">
    </div>
    <div class="text-center">
        <span class="d-block font-bold text-lg">Municipality of Dr. Jose P. Rizal</span>
        <span class="d-block font-bold text-lg">Statement of Comparison of Budget and Actual Amounts</span>
        <span class="text-center font-bold text-lg">
            {{-- {{ date('F j, Y', strtotime($startDate)) }} to {{ date('F j, Y', strtotime($endDate)) }} --}}
            January 10, 2022 to January 11, 2022
        </span>
    </div>
    <table>
        <thead>
            <tr>
                <th class="text-center">Particulars</th>
                <th class="text-center">Annual Budget</th>
                <th class="text-center bg-pink">Supplemental Budget No. 1</th>
                <th class="text-center bg-light-blue">Supplemental Budget No. 2</th>
                <th class="text-center bg-orange">Supplemental Budget No. 3</th>
                <th class="text-center bg-leight-pink">Supplemental Budget No. 4</th>
                <th class="text-center">Final</th>
                <th class="text-center">Difference Original and Final</th>
                <th class="text-center">Actual Amounts</th>
                <th class="text-center">Difference Final Budget and Actual</th>
            </tr>
        </thead>
        <tbody>
            <tr class="intro-x h-auto">
                <td class="text-left font-bold">General Fund - Current Appropriations Revenue</td>
                <td class="text-right">
                    <div class="font-bold">2</div>
                </td>
                <td class="text-right bg-pink">
                    <div class="font-bold">3</div>
                </td>
                <td class="text-right bg-light-blue">
                    <div class="font-bold">4</div>
                </td>
                <td class="text-right bg-orange">
                    <div class="font-bold">5</div>
                </td>
                <td class="text-right bg-leight-pink">
                    <div class="font-bold">6</div>
                </td>
                <td class="text-right">
                    <div class="font-bold">7</div>
                </td>
                <td class="text-right">
                    <div class="font-bold">8</div>
                </td>
                <td class="text-right">
                    <div class="font-bold">9</div>
                </td>
                <td class="text-right">
                    <div class="font-bold">10</div>
                </td>
            </tr>
            <tr class="intro-x h-auto">
                <td class="text-left">
                    <div class="font-semibold">A. Beginning Balance</div>
                    <div class="font-medium">&nbsp;&nbsp;&nbsp;1. Savings from Terminated Project</div>
                    <div class="font-medium">&nbsp;&nbsp;&nbsp;2. Savings from Continuing Appropriation - MDRRMF</div>
                    <div class="font-medium">&nbsp;&nbsp;&nbsp;3. Savings from Completed Projects - MDRRMF</div>
                </td>
                <td class="text-right">
                    <div class="font-semibold">2</div>
                    <div class="font-medium">1</div>
                    <div class="font-medium">2</div>
                    <div class="font-medium">3</div>
                </td>
                <td class="text-right bg-pink">
                    <div class="font-semibold">3</div>
                    <div class="font-medium">1</div>
                    <div class="font-medium">2</div>
                    <div class="font-medium">3</div>
                </td>
                <td class="text-right bg-light-blue">
                    <div class="font-semibold">4</div>
                    <div class="font-medium">1</div>
                    <div class="font-medium">2</div>
                    <div class="font-medium">3</div>
                </td>
                <td class="text-right bg-orange">
                    <div class="font-semibold">5</div>
                    <div class="font-medium">1</div>
                    <div class="font-medium">2</div>
                    <div class="font-medium">3</div>
                </td>
                <td class="text-right bg-leight-pink">
                    <div class="font-semibold">6</div>
                    <div class="font-medium">1</div>
                    <div class="font-medium">2</div>
                    <div class="font-medium">3</div>
                </td>
                <td class="text-right">
                    <div class="font-semibold">7</div>
                    <div class="font-medium">1</div>
                    <div class="font-medium">2</div>
                    <div class="font-medium">3</div>
                </td>
                <td class="text-right">
                    <div class="font-semibold">8</div>
                    <div class="font-medium">1</div>
                    <div class="font-medium">2</div>
                    <div class="font-medium">3</div>
                </td>
                <td class="text-right">
                    <div class="font-semibold">9</div>
                    <div class="font-medium">1</div>
                    <div class="font-medium">2</div>
                    <div class="font-medium">3</div>
                </td>
                <td class="text-right">
                    <div class="font-semibold">10</div>
                    <div class="font-medium">1</div>
                    <div class="font-medium">2</div>
                    <div class="font-medium">3</div>
                </td>
            </tr>
            <tr class="intro-x h-auto">
                <td class="text-left">
                    <div class="font-semibold">B. Local Sources</div>
                    <div class="font-medium">&nbsp;&nbsp;&nbsp;1. Tax Revenue</div>
                    <div class="font-regular">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;a. Tax Revenue - Property</div>
                    <div class="font-regular">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;b. Tax Revenue - Goods and Services</div>
                    <div class="font-regular">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;c. Other Local Taxes</div>
                    <div class="font-medium">&nbsp;&nbsp;&nbsp;2. Non-Tax Revenue</div>
                    <div class="font-regular">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;a. Tax Revenue - Property</div>
                    <div class="font-regular">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;b. Tax Revenue - Goods and Services</div>
                    <div class="font-regular">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;c. Other Local Taxes</div>
                    <div class="font-medium">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Total Non-Tax Revenue</div>
                    <div class="font-regular">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;d. Savings from current Appropriation</div>
                </td>
                <td class="text-right">
                    <div class="font-semibold">1</div>
                    <div class="font-medium">2</div>
                    <div class="font-regular">3</div>
                    <div class="font-regular">4</div>
                    <div class="font-regular">5</div>
                    <div class="font-medium">6</div>
                    <div class="font-regular">7</div>
                    <div class="font-regular">8</div>
                    <div class="font-regular">9</div>
                    <div class="font-medium">10</div>
                    <div class="font-regular">11</div>
                </td>
                <td class="text-right bg-pink">
                    <div class="font-semibold">1</div>
                    <div class="font-medium">2</div>
                    <div class="font-regular">3</div>
                    <div class="font-regular">4</div>
                    <div class="font-regular">5</div>
                    <div class="font-medium">6</div>
                    <div class="font-regular">7</div>
                    <div class="font-regular">8</div>
                    <div class="font-regular">9</div>
                    <div class="font-medium">10</div>
                    <div class="font-regular">11</div>
                </td>
                <td class="text-right bg-light-blue">
                    <div class="font-semibold">1</div>
                    <div class="font-medium">2</div>
                    <div class="font-regular">3</div>
                    <div class="font-regular">4</div>
                    <div class="font-regular">5</div>
                    <div class="font-medium">6</div>
                    <div class="font-regular">7</div>
                    <div class="font-regular">8</div>
                    <div class="font-regular">9</div>
                    <div class="font-medium">10</div>
                    <div class="font-regular">11</div>
                </td>
                <td class="text-right bg-orange">
                    <div class="font-semibold">1</div>
                    <div class="font-medium">2</div>
                    <div class="font-regular">3</div>
                    <div class="font-regular">4</div>
                    <div class="font-regular">5</div>
                    <div class="font-medium">6</div>
                    <div class="font-regular">7</div>
                    <div class="font-regular">8</div>
                    <div class="font-regular">9</div>
                    <div class="font-medium">10</div>
                    <div class="font-regular">11</div>
                </td>
                <td class="text-right bg-leight-pink">
                    <div class="font-semibold">1</div>
                    <div class="font-medium">2</div>
                    <div class="font-regular">3</div>
                    <div class="font-regular">4</div>
                    <div class="font-regular">5</div>
                    <div class="font-medium">6</div>
                    <div class="font-regular">7</div>
                    <div class="font-regular">8</div>
                    <div class="font-regular">9</div>
                    <div class="font-medium">10</div>
                    <div class="font-regular">11</div>
                </td>
                <td class="text-right">
                    <div class="font-semibold">1</div>
                    <div class="font-medium">2</div>
                    <div class="font-regular">3</div>
                    <div class="font-regular">4</div>
                    <div class="font-regular">5</div>
                    <div class="font-medium">6</div>
                    <div class="font-regular">7</div>
                    <div class="font-regular">8</div>
                    <div class="font-regular">9</div>
                    <div class="font-medium">10</div>
                    <div class="font-regular">11</div>
                </td>
                <td class="text-right">
                    <div class="font-semibold">1</div>
                    <div class="font-medium">2</div>
                    <div class="font-regular">3</div>
                    <div class="font-regular">4</div>
                    <div class="font-regular">5</div>
                    <div class="font-medium">6</div>
                    <div class="font-regular">7</div>
                    <div class="font-regular">8</div>
                    <div class="font-regular">9</div>
                    <div class="font-medium">10</div>
                    <div class="font-regular">11</div>
                </td>
                <td class="text-right">
                    <div class="font-semibold">1</div>
                    <div class="font-medium">2</div>
                    <div class="font-regular">3</div>
                    <div class="font-regular">4</div>
                    <div class="font-regular">5</div>
                    <div class="font-medium">6</div>
                    <div class="font-regular">7</div>
                    <div class="font-regular">8</div>
                    <div class="font-regular">9</div>
                    <div class="font-medium">10</div>
                    <div class="font-regular">11</div>
                </td>
                <td class="text-right">
                    <div class="font-semibold">1</div>
                    <div class="font-medium">2</div>
                    <div class="font-regular">3</div>
                    <div class="font-regular">4</div>
                    <div class="font-regular">5</div>
                    <div class="font-medium">6</div>
                    <div class="font-regular">7</div>
                    <div class="font-regular">8</div>
                    <div class="font-regular">9</div>
                    <div class="font-medium">10</div>
                    <div class="font-regular">11</div>
                </td>
            </tr>
            <tr class="intro-x h-auto">
                <td class="text-left">
                    <div class="font-semibold">C. External Sources</div>
                    <div class="font-medium">&nbsp;&nbsp;&nbsp;1. State from the National Internal Revenue</div>
                    <div class="font-medium">&nbsp;&nbsp;&nbsp;2. Share from GOCCs</div>
                    <div class="font-medium">&nbsp;&nbsp;&nbsp;3. Other shares from National Tax Collections</div>
                    <div class="font-regular">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;a. Share from Ecozone</div>
                    <div class="font-regular">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;b. Share from EVAT</div>
                    <div class="font-regular">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;c. Share from National Wealth</div>
                    <div class="font-regular">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;d. Share from Tobacco Excise Tax</div>
                    <div class="font-medium">&nbsp;&nbsp;&nbsp;4. Other Receipts</div>
                    <div class="font-regular">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;a. Grants and Donations</div>
                    <div class="font-regular">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;b. Other Subsidy Income</div>
                    <div class="font-medium">&nbsp;&nbsp;&nbsp;5. Inter-local Transfer</div>
                    <div class="font-medium">&nbsp;&nbsp;&nbsp;6. Capital/Investment Receipts</div>
                    <div class="font-regular">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;a. Sale of Capital Assets</div>
                    <div class="font-regular">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;b. Sale of Investments</div>
                </td>
                <td class="text-right">
                    <div class="font-semibold">1</div>
                    <div class="font-medium">2</div>
                    <div class="font-medium">3</div>
                    <div class="font-medium">4</div>
                    <div class="font-regular">5</div>
                    <div class="font-regular">6</div>
                    <div class="font-regular">7</div>
                    <div class="font-regular">8</div>
                    <div class="font-medium">9</div>
                    <div class="font-regular">10</div>
                    <div class="font-regular">11</div>
                    <div class="font-medium">12</div>
                    <div class="font-medium">13</div>
                    <div class="font-regular">14</div>
                    <div class="font-regular">15</div>
                </td>
                <td class="text-right bg-pink">
                    <div class="font-semibold">1</div>
                    <div class="font-medium">2</div>
                    <div class="font-medium">3</div>
                    <div class="font-medium">4</div>
                    <div class="font-regular">5</div>
                    <div class="font-regular">6</div>
                    <div class="font-regular">7</div>
                    <div class="font-regular">8</div>
                    <div class="font-medium">9</div>
                    <div class="font-regular">10</div>
                    <div class="font-regular">11</div>
                    <div class="font-medium">12</div>
                    <div class="font-medium">13</div>
                    <div class="font-regular">14</div>
                    <div class="font-regular">15</div>
                </td>
                <td class="text-right bg-light-blue">
                    <div class="font-semibold">1</div>
                    <div class="font-medium">2</div>
                    <div class="font-medium">3</div>
                    <div class="font-medium">4</div>
                    <div class="font-regular">5</div>
                    <div class="font-regular">6</div>
                    <div class="font-regular">7</div>
                    <div class="font-regular">8</div>
                    <div class="font-medium">9</div>
                    <div class="font-regular">10</div>
                    <div class="font-regular">11</div>
                    <div class="font-medium">12</div>
                    <div class="font-medium">13</div>
                    <div class="font-regular">14</div>
                    <div class="font-regular">15</div>
                </td>
                <td class="text-right bg-orange">
                    <div class="font-semibold">1</div>
                    <div class="font-medium">2</div>
                    <div class="font-medium">3</div>
                    <div class="font-medium">4</div>
                    <div class="font-regular">5</div>
                    <div class="font-regular">6</div>
                    <div class="font-regular">7</div>
                    <div class="font-regular">8</div>
                    <div class="font-medium">9</div>
                    <div class="font-regular">10</div>
                    <div class="font-regular">11</div>
                    <div class="font-medium">12</div>
                    <div class="font-medium">13</div>
                    <div class="font-regular">14</div>
                    <div class="font-regular">15</div>
                </td>
                <td class="text-right bg-leight-pink">
                    <div class="font-semibold">1</div>
                    <div class="font-medium">2</div>
                    <div class="font-medium">3</div>
                    <div class="font-medium">4</div>
                    <div class="font-regular">5</div>
                    <div class="font-regular">6</div>
                    <div class="font-regular">7</div>
                    <div class="font-regular">8</div>
                    <div class="font-medium">9</div>
                    <div class="font-regular">10</div>
                    <div class="font-regular">11</div>
                    <div class="font-medium">12</div>
                    <div class="font-medium">13</div>
                    <div class="font-regular">14</div>
                    <div class="font-regular">15</div>
                </td>
                <td class="text-right">
                    <div class="font-semibold">1</div>
                    <div class="font-medium">2</div>
                    <div class="font-medium">3</div>
                    <div class="font-medium">4</div>
                    <div class="font-regular">5</div>
                    <div class="font-regular">6</div>
                    <div class="font-regular">7</div>
                    <div class="font-regular">8</div>
                    <div class="font-medium">9</div>
                    <div class="font-regular">10</div>
                    <div class="font-regular">11</div>
                    <div class="font-medium">12</div>
                    <div class="font-medium">13</div>
                    <div class="font-regular">14</div>
                    <div class="font-regular">15</div>
                </td>
                <td class="text-right">
                    <div class="font-semibold">1</div>
                    <div class="font-medium">2</div>
                    <div class="font-medium">3</div>
                    <div class="font-medium">4</div>
                    <div class="font-regular">5</div>
                    <div class="font-regular">6</div>
                    <div class="font-regular">7</div>
                    <div class="font-regular">8</div>
                    <div class="font-medium">9</div>
                    <div class="font-regular">10</div>
                    <div class="font-regular">11</div>
                    <div class="font-medium">12</div>
                    <div class="font-medium">13</div>
                    <div class="font-regular">14</div>
                    <div class="font-regular">15</div>
                </td>
                <td class="text-right">
                    <div class="font-semibold">1</div>
                    <div class="font-medium">2</div>
                    <div class="font-medium">3</div>
                    <div class="font-medium">4</div>
                    <div class="font-regular">5</div>
                    <div class="font-regular">6</div>
                    <div class="font-regular">7</div>
                    <div class="font-regular">8</div>
                    <div class="font-medium">9</div>
                    <div class="font-regular">10</div>
                    <div class="font-regular">11</div>
                    <div class="font-medium">12</div>
                    <div class="font-medium">13</div>
                    <div class="font-regular">14</div>
                    <div class="font-regular">15</div>
                </td>
                <td class="text-right">
                    <div class="font-semibold">1</div>
                    <div class="font-medium">2</div>
                    <div class="font-medium">3</div>
                    <div class="font-medium">4</div>
                    <div class="font-regular">5</div>
                    <div class="font-regular">6</div>
                    <div class="font-regular">7</div>
                    <div class="font-regular">8</div>
                    <div class="font-medium">9</div>
                    <div class="font-regular">10</div>
                    <div class="font-regular">11</div>
                    <div class="font-medium">12</div>
                    <div class="font-medium">13</div>
                    <div class="font-regular">14</div>
                    <div class="font-regular">15</div>
                </td>
            </tr>
            <tr>
                <td class="text-left">
                    <div class="font-semibold">D. Receipts from Borrowings</div>
                </td>
                <td class="text-right">
                    <div class="font-semibold">2</div>
                </td>
                <td class="text-right bg-pink">
                    <div class="font-semibold">3</div>
                </td>
                <td class="text-right bg-light-blue">
                    <div class="font-semibold">4</div>
                </td>
                <td class="text-right bg-orange">
                    <div class="font-semibold">5</div>
                </td>
                <td class="text-right bg-leight-pink">
                    <div class="font-semibold">6</div>
                </td>
                <td class="text-right">
                    <div class="font-semibold">7</div>
                </td>
                <td class="text-right">
                    <div class="font-semibold">8</div>
                </td>
                <td class="text-right">
                    <div class="font-semibold">9</div>
                </td>
                <td class="text-right">
                    <div class="font-semibold">10</div>
                </td>
            </tr>
            <tr>
                <td class="text-left">
                    <div class="font-bold">Total Revenue and Receipts</div>
                </td>
                <td class="text-right">
                    <div class="font-bold">2</div>
                </td>
                <td class="text-right bg-pink">
                    <div class="font-bold">3</div>
                </td>
                <td class="text-right bg-light-blue">
                    <div class="font-bold">4</div>
                </td>
                <td class="text-right bg-orange">
                    <div class="font-bold">5</div>
                </td>
                <td class="text-right bg-leight-pink">
                    <div class="font-bold">6</div>
                </td>
                <td class="text-right">
                    <div class="font-bold">7</div>
                </td>
                <td class="text-right">
                    <div class="font-bold">8</div>
                </td>
                <td class="text-right">
                    <div class="font-bold">9</div>
                </td>
                <td class="text-right">
                    <div class="font-bold">10</div>
                </td>
            </tr>
        </tbody>
    </table>
</body>

</html>
