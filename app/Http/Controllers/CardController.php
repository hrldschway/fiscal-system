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
use App\Traits\Historable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Enums\Department;
use App\Traits\RunningDay;

class CardController extends Controller
{
    use Historable, RunningDay;

    /**
     * Display a listing of the resource.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request, $state = 'all')
    {
        $filter = $request->filter;

        $sort = $request->input('sort', 'desc');

        $state = ucwords(str_replace('-', ' ', $state));
        
        $cardStates = CardState::getValues();

        if(!in_array($state, array_merge(['All'], $cardStates))) return abort(404);
        
        $cards = Card::filterByDate($filter)->whereHasMorph('payeeable', [Creditor::class, Employee::class], function ($query) use ($request) {
            $query->where('name', 'LIKE', '%' . $request->searchQuery . '%');
            })->when(in_array($state, $cardStates), function($query) use($state) {
                    $query->whereState($state);
                })->orderBy('created_at', $sort)->paginate(15);
        
        
        $cards->appends(['filter' => $request->filter, 'state' => $state, 'searchQuery' => $request->searchQuery, 'sort' => $sort]);

        return view('card.index', compact( 'state','cards', 'filter'));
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
        $card->state = CardState::INPROGRESS;
        // Todo: maybe use this id generator https://laravelarticle.com/laravel-custom-id-generator
        $card->reference_number = date('Y-m-d') . '-';
        $card->save();

        $task->cards()->attach($card->id);
        $board->cards()->attach($card->id);
        
        $this->createHistories(['card', 'task'], $board, $task, $card);

        $card->reference_number = date('Ymd') . '-' . $card->payeeable_id . $card->id;

        $card->save();

        $this->boardRunningDay($board, $card, "start");
        $this->taskRunningDay($task, $card, "start");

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

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Card  $card
     * @return \Illuminate\Http\Response
     */
    public function trails(Board $board, Task $task, Card $card)
    {
        $checklists = $task->checklists;

        return view('card.trails', compact('card', 'task', 'checklists', 'board'));
    }

    public function moveToTask(Request $request, Task $task, Card $card)
    {
        if ($card->state == 'Suspended') {
            return response()->json(["message" => "You can't move this card because either this card is suspended or checklist is incomplete."]);
        }

        $board = $task->board;

        $card->tasks()->detach();
        $task->cards()->attach($card);

        $this->createHistories(['task'], $board, $task, $card);

        $fromTask = Task::find($request->fromTaskId);
        $this->taskRunningDay($fromTask, $card, "end");
        $this->taskRunningDay($task, $card, "start");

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
            'message' => ['bail', 'required'],
            'checklist' => ['bail', 'required']
        ])->validate();

        $comment = new Comment();
        $comment->message = $request->message;
        $comment->checklist_id = $request->checklist;
        $comment->user_id = $request->user()->id;
        $card->comments()->save($comment);

        $card->state = CardState::SUSPENDED();
        $card->save();

        $this->createHistories(['suspended-comment'], $board, $task, $card, $comment->id);

        return redirect()->route('cards.show', [$board, $task, $card])->withStatus('The card was successfully marked as suspended.');
    }

    public function approved(Request $request, Board $board, Task $task, Card $card)
    {
        $card->state = CardState::APPROVED();
        $card->save();
        
        $task->cards()->updateExistingPivot($card->id, ['is_completed' => 1]);
        
        $this->createHistories(['card', 'task'], $board, $task, $card);
        
        $this->boardRunningDay($board, $card, "end");
        $this->taskRunningDay($task, $card, "end");

        return redirect()->route('boards.completed', [$board, $card]);
    }

    public function inProgress(Request $request, Board $board, Task $task, Card $card)
    {
        $card->state = CardState::INPROGRESS();
        $card->save();
        
        // Todo: add to history
        // $this->createHistories(['suspended-comment'], $board, $task, $card, $comment->id);

        return redirect()->route('cards.show', [$board, $task, $card])->withStatus('The card was successfully marked as In-Progess.');
    }

    public function nextBoard(Request $request, Board $board, Task $task, Card $card)
    {
        switch($board->name) {
            case Department::BUDGET:
                $nextBoard = Board::where('name', Department::ACCOUNTING)->first();
                break;
            case Department::ACCOUNTING:
                $nextBoard = Board::where('name', Department::TREASURY)->first();
                break;
            case Department::TREASURY:
                $nextBoard = Board::where('name', Department::MAYORS_OFFICE)->first();
                break;
        }

        if ($board->name !== Department::MAYORS_OFFICE) {
            $card->boards()->detach();
            $card->tasks()->detach();

            $nextTask = $nextBoard->tasks()->first();
            $nextTask->cards()->attach($card->id);

            $nextBoard->cards()->attach($card->id);

            $this->createHistories(['card', 'task'], $nextBoard, $nextTask, $card);

            $this->boardRunningDay($board, $card, "end");
            $this->boardRunningDay($nextBoard, $card, "start");
            $this->taskRunningDay($task, $card, "end");
            $this->taskRunningDay($nextTask, $card, "start");
        }
        
        return redirect()->route('boards.completed', [$board, $card]);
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
        
        $this->createHistories(['comment'], $board, $task, $card, $comment->id);

        return redirect()->route('cards.show', [$board, $task, $card])->withStatus('The comment was added to obligation request.');
    }
}
