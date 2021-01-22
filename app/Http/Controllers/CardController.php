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
use App\Models\History;
use App\Models\Task;
use App\Models\ResponsibilityCenter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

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

        $responsibilityCenters = ResponsibilityCenter::all('id', 'code');

        $payees = collect(['employees' => $employees, 'creditors' => $creditors]);

        return view('card.create', compact('functionProgramProjects', 'accountCodes', 'accountGroups', 'cardStates', 'board', 'payees', 'responsibilityCenters'));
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

        $history = new History();
        $history->board_id = $board->id;
        $history->card_id = $card->id;
        $history->task_id = $task->id;
        $history->user_id = $request->user()->id;
        $history->description = 'created a new card-' . $card->id;
        $history->save();

        $history = new History();
        $history->board_id = $board->id;
        $history->card_id = $card->id;
        $history->task_id = $task->id;
        $history->user_id = $request->user()->id;
        $history->description = 'moved the obligation request to task-' . $task->id;
        $history->save();

        return redirect()->route('boards.board', $board->id)->withStatus('Card was added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Card  $card
     * @return \Illuminate\Http\Response
     */
    public function show(Board $board, Task $task, Card $card)
    {
        $checklists = $task->checklists;

        return view('card.show', compact('card', 'task', 'checklists', 'board'));
    }

    public function moveToTask(Task $task, Card $card)
    {
        $board = $task->board;
        $card->tasks()->detach();
        $task->cards()->attach($card);
        
        $history = new History();
        $history->board_id = $board->id;
        $history->card_id = $card->id;
        $history->task_id = $task->id;
        $history->user_id = auth()->user()->id;
        $history->description = 'moved the obligation request to task-' . $task->id;
        $history->save();

        return response()->json(["status" => "success"]);
    }

    public function public(Request $request)
    {
        $cards = Card::paginate(15);

        $cards->appends(['searchQuery' => $request->searchQuery]);

        return view('card.public', compact('cards'));
    }

    public function showPublic(Card $card)
    {
        return view('card.showPublic', compact('card'));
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
        
        $history = new History();
        $history->board_id = $board->id;
        $history->card_id = $card->id;
        $history->task_id = $task->id;
        $history->user_id = $request->user()->id;
        $history->description = CardState::SUSPENDED() . ' the obligation request with comment-' . $comment->id;
        $history->save();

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
        
        $history = new History();
        $history->board_id = $board->id;
        $history->card_id = $card->id;
        $history->task_id = $task->id;
        $history->user_id = $request->user()->id;
        $history->description = 'added a comment-'. $comment->id;
        $history->save();

        return redirect()->route('cards.show', [$board, $task, $card])->withStatus('The comment was added to obligation request.');
    }
}
