<!DOCTYPE html>
<html>

<head>
    <title>
        Allotment Release Report for {{ date('F j, Y', strtotime($startDate)) }} to
        {{ date('F j, Y', strtotime($endDate)) }}
    </title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <style>
        * {
            font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
            font-size: 15px;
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
            font-size: 12px;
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
            font-size: 12px;
        }

        .balance {
            display: flex;
            flex-direction: column;
        }

        .bottom {
            display: flex;
            flex-direction: row;
        }

        .uppercase {
            text-transform: uppercase;
        }

        .italic {
            font-style: italic;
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

        .border-bottom {
            border-bottom: 1px solid #acacac;
        }

        .border-right {
            border-right: 1px solid black !important;
        }

        .border-top {
            border-top: 1px solid green !important;
        }

        .border-left {
            border-left: 1px solid black !important;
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
            ALLOTMENT RELEASE REPORT
        </span>
        <span class="text-center">
            {{ date('F j, Y', strtotime($startDate)) }} to {{ date('F j, Y', strtotime($endDate)) }}
        </span>
    </div>
    <table class="table table-report sm:mt-2">
        <thead>
            <tr>
                <th class="text-left" style="width: 50%">
                    DATED
                </th>
                <th class="text-center" style="width: 15%">
                    REFERENCE NO.
                </th>
                <th class="text-center" style="width: 15%">
                    SOURCE
                </th>
                <th class="text-center" style="width: 20%">
                    AMOUNT
                </th>
            </tr>
        </thead>
        <tbody>
