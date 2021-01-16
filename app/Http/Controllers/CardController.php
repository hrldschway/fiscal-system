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
use Illuminate\Http\Request;

class CardController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $sort = $request->input('sort', 'desc');

        $cards = Card::orderBy('created_at', $sort)->paginate(15);

        $cards->appends( ['sort' => $sort]);

        return view('card.index', compact('cards'));
    }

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
        $card = new Card($request->validated());

        $card->payeeable_id = strrchr($request->validated()['payeeable'], ' ');

        $card->payeeable_type = "App\Models\\" . strtok($request->validated()['payeeable'], ' ');

        $card->save();

        return redirect()->route('boards.' . strtolower($board->department))->withStatus('Card was added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Card  $card
     * @return \Illuminate\Http\Response
     */
    public function show(Card $card)
    {
        return view('card.show', compact('card'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Card  $card
     * @return \Illuminate\Http\Response
     */
    public function edit(Card $card)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Card  $card
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Card $card)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Card  $card
     * @return \Illuminate\Http\Response
     */
    public function destroy(Card $card)
    {
        //
    }
}
