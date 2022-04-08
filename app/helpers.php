<?php

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cookie;
use Riskihajar\Terbilang\Facades\Terbilang;

if (!function_exists('getSelectedYear')) {
    function getSelectedYear()
    {
        return Cookie::has('selected-year')
            ? (string) Cookie::get('selected-year') : date('Y');
    }
}

if (!function_exists('removeSpacesInHTML')) {
    function removeSpacesInHTML($htmlString)
    {
        $htmlString = str_replace(array("\r\n", "\r"), "\n", $htmlString);
        $lines = explode("\n", $htmlString);
        $new_lines = array();

        foreach ($lines as $i => $line) {
            if (!empty($line))
                $new_lines[] = trim($line);
        }
        return implode($new_lines);
    }
}

if (!function_exists('getEloquentSqlWithBindings')) {
    function getEloquentSqlWithBindings($query)
    {
        return vsprintf(str_replace('?', '%s', $query->toSql()), collect($query->getBindings())->map(function ($binding) {
            $binding = addslashes($binding);
            return is_numeric($binding) ? $binding : "'{$binding}'";
        })->toArray());
    }
}

if (!function_exists('checkIfValidDate')) {
    function checkIfValidDate($date)
    {
        $tempDate = explode('-', $date);
        return checkdate(intval(Arr::get($tempDate, 1, 0)), intval(Arr::get($tempDate, 2, 0)), intval(Arr::get($tempDate, 0, 0)));
    }
}

if (!function_exists('convertNumberToWords')) {
    function convertNumberToWords($number)
    {
        $wholeNumber = strstr($number, '.') ? strstr($number, '.') : $number;
        $wholeNumberToWords = Terbilang::make($number);
        $decimalNumberToWords = Terbilang::make(substr(strrchr($number, '.'), 1));

        if ((int) $wholeNumber <= 1) {
            $wholeNumberToWords .= ' peso ';
        } else {
            $wholeNumberToWords .= ' pesos ';
        }

        if ($decimalNumberToWords) {
            $decimalAmount = (int) substr(strrchr($number, '.'), 1);
            $decimalNumberToWords = 'and ' . $decimalNumberToWords;
            $decimalNumberToWords .= $decimalAmount > 1 ? ' centavos ' : ' centavo ';
        }
        return ucfirst($wholeNumberToWords . $decimalNumberToWords . 'only');
    }
}
