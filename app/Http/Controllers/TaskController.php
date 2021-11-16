<?php

namespace App\Http\Controllers;

use App\Exports\ChecklistExport;
use App\Http\Requests\TaskRequest;
use App\Models\Board;
use App\Models\Card;
use App\Models\User;
use App\Models\Checklist;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;

use function GuzzleHttp\Promise\all;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::latest()->paginate(15);

        return view('task.index', compact('tasks'));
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

        $board = Board::find($request->board_id);

        return redirect()->route('boards.board', $board)->withStatus('Task was added!');
    }

    public function edit(Board $board, Task $task, Card $card)
    {
        // $task = Task::where('card_id', $card->id)->get();

        return view('task.edit', compact('board', 'task', 'card'));
    }

    public function checklist(Board $board, Task $task)
    {
        return view('task.checklist', compact('task', 'board'));
    }

    public function update(Request $request, Board $board, Task $task)
    {
        Validator::make($request->all(), ['name' => ['bail', 'required']])->validate();

        $task->fill($request->all());

        $task->save();

        return redirect()->route('boards.board', $board->id)->withStatus('Task was updated!');
    }

    public function attachUserStore(Request $request, Board $board, Task $task)
    {
        foreach ($request->users as $key => $value) {
            if ($value == 1 && $task->users()->where('user_id', $key)->doesntExist()) {
                $task->users()->attach([$key]);
            } elseif ($value == 0) {
                $task->users()->detach([$key]);
            }
        }

        return redirect()->route('boards.board', $board->id)->withStatus('Reviewers was assigned successfully.');
    }

    public function reviewers(Board $board, Task $task)
    {
        $reviewers = User::whereHas('boards', function ($query) use ($board){
            $query->where('id', $board->id);
        })->orderBy('name')->get();

        return view('task.reviewers', compact('task', 'board', 'reviewers'));
    }

    public function destroy(Task $task)
    {
        $task->delete();

        return redirect()->route('tasks.index')->withStatus('Task was deleted.');
    }

    public function export(Request $request, Board $board, Task $task)
    {
        return new ChecklistExport($request);
    }
}
