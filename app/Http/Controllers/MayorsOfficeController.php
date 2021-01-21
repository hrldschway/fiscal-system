<?php

namespace App\Http\Controllers;

use App\Enums\Department;
use App\Models\Board;
use App\Models\Task;
use App\Models\User;

class MayorsOfficeController extends Controller
{
    public function reviewers(Task $task)
    {
        $board = Board::where('name', Department::MAYORS_OFFICE())->first();

        $reviewers = User::whereHas('boards', function ($query) {
            $query->where('name', Department::MAYORS_OFFICE());
        })->orderBy('name')->get();

        return view('mayorsOffice.reviewers', compact('task', 'board', 'reviewers'));
    }
}
