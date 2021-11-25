<?php

namespace App\Http\Controllers;

use App\Models\Year;
use Illuminate\Http\Request;

class YearController extends Controller
{
    public function selectedYear(Year $year)
    {
        $cookieLifetime = time() + 60 * 60 * 24 * 30; // Now + 30 days
        return back()->cookie('selected-year', $year->title, $cookieLifetime);
    }
}
