<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;

class TreasurerController extends Controller
{
    public function index()
    {
        return view('treasurer/index');
    }
}
