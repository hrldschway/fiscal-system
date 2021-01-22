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

        $assignedCards = [];
        
        foreach($boards as $board) {
            $cardsCount = 0;
            foreach($board->tasks as $task) {
                $cardsCount += $task->cards->count();
            }
            $assignedCards[$board->name] = $cardsCount;
        }

        return view('board.index', compact('assignedCards', 'boards'));
    }

    public function board(Board $board)
    {
        $tasks = Task::whereHas('board', function ($query) use ($board) {
            $query->where('id', $board->id);   
        })->get();

        return view('board.board', compact('tasks', 'board'));
    }

    public function boardUser(Request $request, Board $board)
    {
        foreach ($request->users as $key => $value) {
            if ($value == 1 && $board->users()->where('user_id', $key)->doesntExist()) {
                $board->users()->attach([$key]);
            } elseif ($value == 0) {
                $board->users()->detach([$key]);
            }
        }
    }
}
