<?php

use Illuminate\Support\Facades\Cookie;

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
            if(!empty($line))
                $new_lines[] = trim($line);
        }
        return implode($new_lines);
    }
}
