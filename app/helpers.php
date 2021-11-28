<?php

use Illuminate\Support\Facades\Cookie;

if (!function_exists('getSelectedYear')) {
    function getSelectedYear()
    {
        return Cookie::has('selected-year')
            ? (string) Cookie::get('selected-year') : date('Y');
    }
}
