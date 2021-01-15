<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;

class TreasurerController extends Controller
{
    public function index()
    {
        return view('treasurer.index');
    }
    public function reviewers()
    {
        return view('treasury.reviewers');
    }
}
