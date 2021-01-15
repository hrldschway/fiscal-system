<?php

namespace App\Http\Controllers;

use App\Enums\Department;
use App\Models\Board;
use App\Models\User;
use Illuminate\Http\Request;

class MayorsOfficeController extends Controller
{
    public function index()
    {
        return view('mayorsOffice.index');
    }

    public function reviewers()
    {
        $board = Board::where('name', Department::MAYORS_OFFICE())->first();

        $reviewers = User::whereHas('boards', function($query) { $query->where('name', Department::MAYORS_OFFICE()); })->orderBy('name')->get();

        return view('mayorsOffice.reviewers', compact('board', 'reviewers'));
    }
}
