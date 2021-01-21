<?php

namespace App\Http\Controllers;

use App\Enums\Department;
use App\Models\Board;
use App\Models\Task;
use App\Models\User;

class TreasuryController extends Controller
{
    public function reviewers(Task $task)
    {
        $board = Board::where('name', Department::TREASURY())->first();

        $reviewers = User::whereHas('boards', function ($query) {
            $query->where('name', Department::TREASURY());
        })->orderBy('name')->get();

        return view('treasury.reviewers', compact('task', 'board', 'reviewers'));
    }
}
