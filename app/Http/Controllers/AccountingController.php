<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;

class AccountingController extends Controller
{
    public function index()
    {
        return view('accounting/index');
    }
}
