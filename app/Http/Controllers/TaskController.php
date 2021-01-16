<?php

namespace App\Http\Controllers;

use App\Enums\Department;
use App\Http\Requests\TaskRequest;
use App\Models\Board;
use App\Models\Checklist;
use Illuminate\Http\Request;
use App\Models\Task;
use Illuminate\Support\Facades\Validator;

class TaskController extends Controller
{
    public function create()
    {
        $boards = Board::all('id', 'name');

        return view('task.create', compact('boards'));
    }

    public function store(TaskRequest $request)
    {
        $task  = new Task($request->validated());
        
        $task->save();

        $department = $task->board->department;

        $office = lcfirst(preg_replace("/[^a-zA-Z]+/", "", $department));

        return redirect()->route('boards.' . $office)->withStatus('Task was added!');
    }

    public function edit(Board $board, Task $task)
    {
        return view('task.edit', compact('board', 'task'));
    }

    public function show(Board $board, Task $task)
    {
        $checklists = Checklist::where('task_id', $task->id)->paginate(15);

        return view('task.show', compact('checklists', 'task', 'board'));
    }

    public function update(Request $request, Board $board, Task $task)
    {
        Validator::make($request->all(), ['name' => ['bail', 'required']])->validate();

        $task->fill($request->all());

        $task->save();

        $office = lcfirst(preg_replace("/[^a-zA-Z]+/", "", $board->name));

        return redirect()->route('boards.' . $office)->withStatus('Task was updated!');
    }
}
