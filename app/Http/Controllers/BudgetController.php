<?php

namespace App\Http\Controllers;

use App\Enums\Department;
use App\Http\Controllers\Controller;

class BudgetController extends Controller
{
    public function index()
    {
        $board = Board::where('name', DEPARTMENT::BUDGET());

        return view('budget.index', compact('board'));
    }
    public function reviewers()
    {
        return view('budget.reviewers');
    }
}
