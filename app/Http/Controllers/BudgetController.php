<?php

namespace App\Http\Controllers;

use App\Enums\Department;
use App\Models\Board;
use App\Models\User;
use App\Http\Controllers\Controller;

class BudgetController extends Controller
{
    public function index()
    {
        return view('budget.index', compact('board'));
    }
    
    public function reviewers()
    {
        $board = Board::where('name', Department::BUDGET())->first();

        $reviewers = User::whereHas('boards', function($query) { $query->where('name', Department::BUDGET()); })->orderBy('name')->get();

        return view('budget.reviewers', compact('board', 'reviewers'));
    }
}
