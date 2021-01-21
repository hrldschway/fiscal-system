<?php

namespace App\Http\Controllers;

use App\Enums\CardState;
use App\Http\Requests\CardRequest;
use App\Models\AccountCode;
use App\Models\Board;
use App\Models\Card;
use App\Models\Comment;
use App\Models\Creditor;
use App\Models\Employee;
use App\Models\FunctionProgramProject;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CardController extends Controller
{
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Board $board)
    {
        $functionProgramProjects = FunctionProgramProject::all('id', 'name');

        $accountCodes = AccountCode::all('id', 'code', 'account_group', 'major_account_group');

        $accountGroups = $accountCodes->groupBy('account_group');

        $cardStates = CardState::getValues();

        $employees = Employee::all('id', 'name');

        $creditors = Creditor::all('id', 'name')->flatten(1);

        $payees = collect(['employees' => $employees, 'creditors' => $creditors]);

        return view('card.create', compact('functionProgramProjects', 'accountCodes', 'accountGroups', 'cardStates', 'board', 'payees'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(CardRequest $request, Board $board)
    {
        $task = $board->tasks()->first();

        $card = new Card($request->validated());

        $card->payeeable_id = strrchr($request->validated()['payeeable'], ' ');

        $card->payeeable_type = "App\Models\\" . strtok($request->validated()['payeeable'], ' ');

        $card->save();

        $task->cards()->attach($card->id);

        return redirect()->route('boards.board', $board->id)->withStatus('Card was added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Card  $card
     * @return \Illuminate\Http\Response
     */
    public function show($board, Task $task, Card $card)
    {
        $checklists = $task->checklists;

        return view('card.show', compact('card', 'task', 'checklists'));
    }

    public function moveToTask(Task $task, Card $card)
    {
        $card->tasks()->detach();
        $task->cards()->attach($card);
        return response()->json(["status" => "success"]);
    }

    public function suspendForm(Board $board, Task $task, Card $card)
    {
        return view('card.suspend', compact('board', 'card', 'task'));
    }

    public function suspend(Request $request, Board $board, Task $task, Card $card)
    {
        Validator::make($request->all(), [
            'message' => ['bail', 'required']
        ])->validate();

        $comment = new Comment();
        $comment->message = $request->message;
        $comment->user_id = $request->user()->id;
        $card->comments()->save($comment);

        $card->state = CardState::SUSPENDED();
        $card->save();

        return redirect()->route('cards.show', [$board, $task, $card])->withStatus('The obligation request was successfully suspended.');
    }

    public function addComment(Request $request, Board $board, Task $task, Card $card)
    {
        Validator::make($request->all(), [
            'message' => ['bail', 'required']
        ], ['message.required' => 'Please leave a comment.'])->validate();

        $comment = new Comment();
        $comment->message = $request->message;
        $comment->user_id = $request->user()->id;
        $card->comments()->save($comment);

        return redirect()->route('cards.show', [$board, $task, $card])->withStatus('The comment was added to obligation request.');
    }
}
