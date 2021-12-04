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
    <table>
        <thead>
            <tr>
                <th class="text-center">
                    DATE ENTRY
                </th>
                <th class="text-center">
                    APPROPRIATION SOURCE
                </th>
                <th class="text-center">
                    SOURCE RESPONSIBILITY CENTER
                </th>
                <th class="text-center">
                    SOURCE CHART OF ACCOUNT
                </th>
                <th class="text-center">
                    DESTINATION RESPONSIBILITY CENTER
                </th>
                <th class="text-center">
                    DESTINATION CHART OF ACCOUNT
                </th>
                <th class="text-center">
                    AMOUNT
                </th>
            </tr>
        </thead>
        <tbody>
            @foreach ($augmentations as $augmentation)
                <tr class="intro-x">
                    <td class="text-left">{{ date('F j, Y', strtotime($augmentation->date_entry)) }}</td>
                    <td class="text-left">{{ $augmentation->appropriationSource->title }}</td>
                    <td class="text-left">
                        {{ $augmentation->sourceResponsibilityCenter->code }} -
                        {{ ucwords($augmentation->sourceResponsibilityCenter->title) }}
                    </td>
                    <td class="text-left">
                        {{ $augmentation->sourceChartOfAccount->code }} -
                        {{ ucwords($augmentation->sourceChartOfAccount->name) }}
                    </td>
                    <td class="text-left">
                        {{ $augmentation->destinationResponsibilityCenter->code }} -
                        {{ ucwords($augmentation->destinationResponsibilityCenter->title) }}
                    </td>
                    <td class="text-left">
                        {{ $augmentation->destinationChartOfAccount->code }} -
                        {{ ucwords($augmentation->destinationChartOfAccount->name) }}
                    </td>
                    <td class="text-right">
                        {{ $augmentation->amount }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
