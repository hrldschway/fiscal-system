<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;

class BudgetController extends Controller
{
    public function index()
    {
        return view('budget.index');
    }
    public function reviewers()
    {
        return view('budget.reviewers');
    }
}
