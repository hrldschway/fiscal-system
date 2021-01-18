<?php

namespace App\Http\Controllers;

use App\Enums\Department;
use App\Models\Board;
use App\Models\User;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BoardController extends Controller
{
    public function index(Request $request)
    {
        $boards = $request->user()->boards;
        return view('board.index', compact('boards'));
    }

    public function board(Board $board)
    {
        $tasks = Task::whereHas('board', function ($query) use ($board) {
            $query->where('id', $board->id);   
        })->get();

        return view('board.board', compact('tasks', 'board'));
    }
}
