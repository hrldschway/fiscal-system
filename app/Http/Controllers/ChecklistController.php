<?php

namespace App\Http\Controllers;

use App\Http\Requests\ChecklistRequest;
use App\Models\Board;
use App\Models\Checklist;
use App\Models\Task;
use Illuminate\Http\Request;

class ChecklistController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Board $board, Task $task)
    {
        return view('checklist.create', compact('board', 'task'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(ChecklistRequest $request, Board $board, Task $task)
    {
        $checklist = new Checklist($request->validated());
        
        $checklist->save();

        $department = $task->board->department;

        // $board = lcfirst(preg_replace("/[^a-zA-Z]+/", "", $department));

        return redirect()->route('tasks.show', [$board, $task])->withStatus('Acceptance criteria was added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Checklist  $checklist
     * @return \Illuminate\Http\Response
     */
    public function show(Checklist $checklist)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Checklist  $checklist
     * @return \Illuminate\Http\Response
     */
    public function edit($board, Task $task, Checklist $checklist)
    {
        $tasks = Task::all('id', 'name')->sortBy('name');

        return view('checklist.edit', compact('tasks', 'checklist', 'task', 'board'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Checklist  $checklist
     * @return \Illuminate\Http\Response
     */
    public function update(ChecklistRequest $request, $board, Task $task, Checklist $checklist)
    {
        $checklist->fill($request->validated())->save();

        return redirect()->route('tasks.show', [$board, $task])->withStatus('Acceptance criteria was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Checklist  $checklist
     * @return \Illuminate\Http\Response
     */
    public function destroy(Checklist $checklist)
    {
        $checklist->delete();

        return redirect()->back()->withStatus('Acceptance criteria was deleted!');
    }
}
