<?php

namespace App\Http\Controllers;

use App\Enums\Department;
use App\Models\Board;
use App\Models\User;
use App\Http\Controllers\Controller;
use App\Models\Checklist;
use App\Models\Task;

class AccountingController extends Controller
{
    public function index($board)
    {
        return view('accounting.index', compact('board'));
    }

    public function details(Task $task)
    {
        $checklists = Checklist::where('task_id', $task->id)->get();

        return view('accounting.details', compact('checklists'));
    }

    public function reviewers()
    {
        $board = Board::where('name', Department::ACCOUNTING())->first();

        $reviewers = User::whereHas('boards', function($query) { $query->where('name', Department::ACCOUNTING()); })->orderBy('name')->get();

        return view('accounting.reviewers', compact('board', 'reviewers'));
    }
}
