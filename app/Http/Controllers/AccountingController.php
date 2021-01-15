<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;

class AccountingController extends Controller
{
    public function index($board)
    {
        return view('accounting.index', compact('board'));
    }

    public function details()
    {
        return view('accounting.details');
    }

    public function reviewers()
    {
        return view('accounting.reviewers');
    }
}
