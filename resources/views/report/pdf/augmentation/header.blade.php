<!DOCTYPE html>
<html>

<head>
    <title>
        Augmentation Report for {{ date('F j, Y', strtotime($startDate)) }} to
        {{ date('F j, Y', strtotime($endDate)) }}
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

        .responsibility-center-title {
            border: 0;
            border-left: 1px solid black;
            border-bottom: 1px solid black;
        }

        .responsibility-center-values {
            border: 0;
            border-right: 1px solid black;
            border-bottom: 1px solid black;
        }

        .augmentation-start {
            border: 0;
            border-left: 1px solid black;
        }

        .augmentation-end {
            border: 0;
            border-right: 1px solid black;
        }

        .small {
            font-size: 11px;
        }

        .medium {
            font-size: 12px;
        }

        .allotment-class {
            border: 0;
            border-left: 1px solid black;
            border-right: 1px solid black;
            border-top: 1px solid black;
            text-transform: uppercase;
            font-style: italic;
        }

        .allotment-class-text {
            text-transform: uppercase;
            font-style: italic;
            font-size: 10px;
        }

        .items-center {
            display: flex;
            align-items: center;
        }

        .px-1 {
            padding-right: 10px;
            padding-left: 10px;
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
            AUGMENTATION
        </span>
    </div>

    <table class="table table-report sm:mt-2">
        <tr>
            <td class="nox-border font-bold" colspan="5">
                Period Covered : {{ date('F j, Y', strtotime($startDate)) }} to
                {{ date('F j, Y', strtotime($endDate)) }}
            </td>
        </tr>
        <thead>
            <tr>
                <th colspan="2" class="text-left font-bold" style="width: 40%">
                    SOURCE
                </th>
                <th colspan="3" class="text-left font-bold" style="width: 60%">
                    DESTINATION
                </th>
            </tr>
            <tr>
                <th class="text-center" style="width: 15%">
                    DATED
                </th>
                <th class="text-center" style="width: 25%">
                    CHART OF ACCOUNT
                </th>
                <th class="text-center" style="width: 20%">
                    RESPONSIBILITY CENTER
                </th>
                <th class="text-center" style="width: 20%">
                    CHART OF ACCOUNT
                </th>
                <th class="text-center" style="width: 20%">
                    AMOUNT
                </th>
            </tr>
        </thead>
        <tbody>
