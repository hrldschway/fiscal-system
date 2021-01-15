<?php

namespace App\Http\Controllers;

use App\Enums\Department;
use App\Models\Board;
use App\Models\User;
use App\Http\Controllers\Controller;

class TreasurerController extends Controller
{
    public function index()
    {
        return view('treasurer.index');
    }

    public function reviewers()
    {
        $board = Board::where('name', Department::TREASURY())->first();

        $reviewers = User::whereHas('boards', function($query) { $query->where('name', Department::TREASURY()); })->orderBy('name')->get();

        return view('treasury.reviewers', compact('board', 'reviewers'));
    }
}
