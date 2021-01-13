<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskRequest;
use App\Models\Board;
use App\Models\Checklist;
use Illuminate\Http\Request;
use App\Models\Task;

class TaskController extends Controller
{
    public function index()
    {
        return view('task/index');
    }

    public function create()
    {
        $boards = Board::all('id', 'name');

        return view('task.create', compact('boards'));
    }

    public function store(TaskRequest $request)
    {
        $task  = new Task($request->validated());
        
        $task->save();

        return redirect()->route('boards.' . $task->board->department)->withStatus('Task was added!');
    }

    public function show(Task $task)
    {
        $checklists = Checklist::where('task_id', $task->id)->paginate(15);

        return view('task.show', compact('checklists', 'task'));
    }
}
