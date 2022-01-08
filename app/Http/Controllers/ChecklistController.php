<?php

namespace App\Http\Controllers;

use App\Http\Requests\ChecklistRequest;
use App\Models\Board;
use App\Models\Card;
use App\Models\ChartOfAccount;
use App\Models\Checklist;
use App\Models\Task;
use Illuminate\Http\Request;

class ChecklistController extends Controller
{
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
        $checklist->tasks()->attach($task);

        return redirect()->route('tasks.checklist', [$board->id, $task->id])
            ->withStatus('Acceptance criteria was added!');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Checklist  $checklist
     * @return \Illuminate\Http\Response
     */
    public function edit($board, Task $task, Checklist $checklist)
    {
        return view('checklist.edit', compact('checklist', 'task', 'board'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Checklist  $checklist
     * @return \Illuminate\Http\Response
     */
    public function update(ChecklistRequest $request, Board $board, Task $task, Checklist $checklist)
    {
        $checklist->fill($request->validated())->save();

        return redirect()->route('tasks.checklist', [$board->id, $task->id])
            ->withStatus('Acceptance criteria was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Checklist  $checklist
     * @return \Illuminate\Http\Response
     */
    public function destroy(Checklist $checklist)
    {
        $checklist->tasks()->detach();
        $checklist->delete();

        return redirect()->back()->withStatus('Acceptance criteria was deleted!');
    }

    public function chartOfAccounts(Request $request)
    {
        $card = Card::find($request->cardId);

        $chartOfAccounts = ChartOfAccount::filter($request->all());

        $chartOfAccounts->select('id')
            ->selectRaw("CONCAT(
            IFNULL(code, ''),
            IF(name IS NULL, '',
            CONCAT(' (', name , ')')))
            as text");

        if ($card) {
            $chartOfAccounts->whereHas('cardItems', function ($query) use ($card) {
                $query->where('card_id', $card->id);
            });
        }
        
        $chartOfAccounts = $chartOfAccounts->paginate(5);

        return response()->json([
            'results' => $chartOfAccounts->items(),
            'hasMorePages' => $chartOfAccounts->hasMorePages()
        ]);
    }

    public function checklists(Request $request)
    {
        $checklists = Checklist::filter($request->all());
        $checklists->select('id')
            ->selectRaw("CONCAT(
            IFNULL(code, ''),
            IF(description IS NULL, '',
            CONCAT(' (', description , ')')))
            as text");
        $checklists = $checklists->paginate(5);

        return response()->json([
            'results' => $checklists->items(),
            'hasMorePages' => $checklists->hasMorePages()
        ]);
    }

    /**
     * Show all checklists
     *
     * @return void
     */
    public function index()
    {
        return view('checklist.index');
    }

    public function createChecklist()
    {
        return view('checklist.create_checklist');
    }

    public function storeChecklist(ChecklistRequest $request)
    {
        $checklist = new Checklist($request->validated());
        $checklist->save();

        return redirect()->route('checklists.index')->withStatus('Checklist was added!');
    }

    public function editChecklist(Checklist $checklist)
    {
        return view('checklist.edit', compact('checklist'));
    }

    public function updateChecklist(ChecklistRequest $request, Checklist $checklist)
    {
        $checklist->fill($request->validated());

        return redirect()->route('checklists.index')->withStatus('Checklist was updated!');
    }

    public function getChartOfAccounts(Request $request)
    {
        $chartOfAccounts = ChartOfAccount::whereHas('checklistTasks');
        $chartOfAccounts->select('id')
            ->selectRaw("CONCAT(
                IFNULL(code, ''),
                IF(name IS NULL, '',
                CONCAT(' (', name , ')')))
                as text");
        if ($request->search) {
            $chartOfAccounts->where('code', 'LIKE', '%' . $request->search . '%')
                ->orWhere('name', 'LIKE', '%' . $request->search . '%');
        }
        $chartOfAccounts = $chartOfAccounts->paginate(5);

        return response()->json([
            'results' => collect($chartOfAccounts->items())->prepend(['id' => 'All', 'text' => 'All'])->toArray(),
            'hasMorePages' => $chartOfAccounts->hasMorePages()
        ]);
    }
}
