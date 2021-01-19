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
use COM;
use Illuminate\Http\Request;

class CardController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request, $state = 'all')
    {
        $sort = $request->input('sort', 'desc');

        $state = ucwords(str_replace('-', ' ', $state));
        
        $cardStates = CardState::getValues();

        if(!in_array($state, array_merge(['All'], $cardStates))) return abort(404);
        
        $cards = Card::whereHasMorph('payeeable', [Creditor::class, Employee::class], function ($query) use ($request) {
            $query->where('name', 'LIKE', '%' . $request->searchQuery . '%');
            })->when(in_array($state, $cardStates), function($query) use($state) {
                    $query->whereState($state);
                })->orderBy('created_at', $sort)->paginate(15);
        
        
        $cards->appends(['state' => $state, 'searchQuery' => $request->searchQuery, 'sort' => $sort]);

        return view('card.index', compact( 'state','cards'));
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
