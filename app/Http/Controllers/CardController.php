<?php

namespace App\Http\Controllers;

use App\Enums\CardState;
use App\Http\Requests\CardRequest;
use App\Models\AccountCode;
use App\Models\Board;
use App\Models\Card;
use App\Models\Creditor;
use App\Models\Employee;
use App\Models\FunctionProgramProject;
use App\Models\Task;
use Illuminate\Http\Request;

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

    public function attachChecklist(Request $request, Board $board, Task $task, Card $card)
    {
        foreach ($request->checklists as $key => $value) {
            if ($value == 1 && $card->checklists()->where('checklist_id', $key)->doesntExist()) {
                $card->checklists()->attach([$key]);
            } elseif ($value == 0) {
                $card->checklists()->detach([$key]);
            }
        }

        return redirect()->route('cards.show', compact('board', 'task', 'card'));
    }
}
