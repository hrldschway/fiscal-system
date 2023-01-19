<?php

namespace App\Http\Controllers;

use App\Enums\AllotmentReleaseOrderItemTransactionState;
use App\Enums\AroState;
use App\Enums\CardState;
use App\Http\Requests\CardRequest;
use App\Models\Board;
use App\Models\Card;
use App\Models\Comment;
use App\Models\Creditor;
use App\Models\Employee;
use App\Models\Checklist;
use App\Models\FunctionProgramProject;
use App\Models\SmsNotification;
use App\Models\Task;
use App\Models\ResponsibilityCenter;
use App\Traits\Historable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Enums\Department;
use App\Enums\SmsNotificationType;
use App\Exports\CardsExport;
use App\Models\AllotmentClass;
use App\Models\AllotmentReleaseOrderItemTransaction;
use App\Models\ChartOfAccount;
use App\Traits\RunningDay;
use App\Models\ChecklistTask;
use App\Services\AppropriationAdjustmentService;
use Illuminate\Support\Facades\Auth;
use App\Models\MyNotification;
use App\Models\CompletedChecklist;

class CardController extends Controller
{
    use Historable, RunningDay;

    public function index()
    {
        return view('card.index');
    }

    public function reportSummaryTransactions()
    {
        return view('card.report-summary-transaction');
    }

    public function create(Board $board)
    {
        abort_if($board->tasks->isEmpty(), 403);

        if (getSelectedYear() !== date('Y')) {
            abort(403, 'You cannot create an obligation request for year ' . getSelectedYear() . '.');
        }
        return view('card.create', compact('board'));
    }

    public function store(CardRequest $request, Board $board)
    {
        $task = $board->tasks()->first();

        $payee = explode('-', $request->validated()['payeeable']);
        $payeeableId = $payee[0];
        $payeeableType = "App\Models\\" . $payee[1];


        $card = new Card($request->validated());
        $card->payeeable_id = $payeeableId;
        $card->payeeable_type = $payeeableType;
        $card->state = CardState::INPROGRESS;

        // Todo: maybe use this id generator https://laravelarticle.com/laravel-custom-id-generator
        $card->reference_number = date('Y-m-d') . '-';
        $card->save();

        $task->cards()->attach($card->id);
        $board->cards()->attach($card->id);

        $card->obligation_number = date('Y') . '-' . date('m') . '-' . $card->id; // Todo: add fund id
        $card->reference_number = date('Ymd') . '-' . $card->payeeable_id . $card->id;
        $card->save();

        $this->createHistories(['card', 'task'], $board, $task, $card);
        $this->boardRunningDay($board, $card, "start");
        $this->taskRunningDay($task, $card, "start");

        // move to trait
        // $smsNotification = new SmsNotification;

        // $smsNotification->notification_type = SmsNotificationType::CARD_IS_CREATED;
        // $smsNotification->reciever_type = get_class($card->payeeable);
        // $smsNotification->reciever_id = $card->payeeable->id;
        // $smsNotification->card_type = get_class($card);
        // $smsNotification->card_id = $card->id;
        // $smsNotification->send_at = now();
        // $smsNotification->save();

        return redirect()->route('boards.board', $board->id)->withStatus('Card was added!');
    }

    public function show(Board $board, Task $task, Card $card)
    {
        $checklists = $task->checklistTasks->whereIn('chart_of_account_id', $card->cardItems()->pluck('chart_of_account_id'));
        $totalChecklist = ChecklistTask::where('chart_of_account_id', $card->chart_of_account_id)->count();
        $isPublic = false;
        $card->board_running_days = $card->cardRunningDaysInBoard($board);
        $card->task_running_days = $card->cardRunningDaysInTask($task);

        return view('card.show', compact('card', 'task', 'checklists', 'board', 'totalChecklist', 'isPublic'));
    }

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
        $totalChecklist = ChecklistTask::count();

        $task = $card->tasks()->latest()->first();
        $board = $card->boards()->latest()->first();
        $checklists = ChecklistTask::whereIn('chart_of_account_id', $card->cardItems()->pluck('chart_of_account_id'))->get();
        $isPublic = true;

        return view('card.showPublic', compact('card', 'totalChecklist', 'task', 'board', 'checklists', 'isPublic'));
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

        $checklist = Checklist::find($request->checklist);

        // move to trait
        $smsNotification = new SmsNotification;

        $smsNotification->notification_type = SmsNotificationType::CARD_SUSPENDED;
        $smsNotification->reciever_type = get_class($card->payeeable);
        $smsNotification->reciever_id = $card->payeeable->id;
        $smsNotification->card_type = get_class($card);
        $smsNotification->card_id = $card->id;
        $smsNotification->content_type = get_class($checklist);
        $smsNotification->content_id = $checklist->id;
        $smsNotification->message = $request->message;
        $smsNotification->send_at = now();
        $smsNotification->save();

        $this->createHistories(['suspended-comment'], $board, $task, $card, $comment->id);

        return redirect()->route('cards.show', [$board, $task, $card])->withStatus('This card is suspended.');
    }

    public function approved(Request $request, Board $board, Task $task, Card $card)
    {
        // $card->state = CardState::APPROVED();
        // $card->save();

        // $task->cards()->updateExistingPivot($card->id, ['is_completed' => 1]);

        // $this->createHistories(['card', 'task'], $board, $task, $card);

        // $this->boardRunningDay($board, $card, "end");
        // $this->taskRunningDay($task, $card, "end");

        // move to trait
        // $smsNotification = new SmsNotification;

        // $smsNotification->notification_type = SmsNotificationType::CARD_IS_RELEASED;
        // $smsNotification->reciever_type = get_class($card->payeeable);
        // $smsNotification->reciever_id = $card->payeeable->id;
        // $smsNotification->card_type = get_class($card);
        // $smsNotification->card_id = $card->id;
        // $smsNotification->send_at = now();
        // $smsNotification->save();

        // return redirect()->route('boards.completed', [$board, $card]);

        return view('card.mode-of-payment', compact('board', 'task', 'card'));
    }

    public function inProgress(Request $request, Board $board, Task $task, Card $card)
    {
        $card->state = CardState::INPROGRESS();
        $card->save();

        $this->createHistories(['inprogress'], $board, $task, $card);

        $cardItems = $card->cardItems;

        foreach ($cardItems as $cardItem) {
            $chartOfAccount = $cardItem->chartOfAccount;

            $allotmentReleaseOrderItem = $chartOfAccount->allotmentReleaseOrderItems()
                ->whereHas('allotmentReleaseOrder', function ($query) use ($card) {
                    $query->where('responsibility_center_id', $card->responsibilityCenter->id);
                })->where('state', AroState::APPROVED)
                ->latest()
                ->first();

            $allotmentReleaseOrderItemTransaction = new AllotmentReleaseOrderItemTransaction([
                'allotment_release_order_item_id' => $allotmentReleaseOrderItem->id,
                'user_id' => auth()->user()->id,
                'amount' => $cardItem->amount,
                'state' => AllotmentReleaseOrderItemTransactionState::SUBTRACT,
            ]);

            $allotmentReleaseOrderItemTransaction->save();
        }

        // move to trait
        // $smsNotification = new SmsNotification;

        // $smsNotification->notification_type = SmsNotificationType::CARD_IN_PROGRESS;
        // $smsNotification->reciever_type = get_class($card->payeeable);
        // $smsNotification->reciever_id = $card->payeeable->id;
        // $smsNotification->card_type = get_class($card);
        // $smsNotification->card_id = $card->id;
        // $smsNotification->send_at = now();
        // $smsNotification->save();

        return redirect()->route('cards.show', [$board, $task, $card])->withStatus('The card was successfully marked as In-Progess.');
    }

    public function nextBoard(Request $request, Board $board, Task $task, Card $card)
    {
        // Todo: This code can be improve and make it more dynamic with unlimited board

        // move to trait
        // $smsNotification = new SmsNotification;

        // $smsNotification->reciever_type = get_class($card->payeeable);
        // $smsNotification->reciever_id = $card->payeeable->id;
        // $smsNotification->card_type = get_class($card);
        // $smsNotification->card_id = $card->id;
        // $smsNotification->send_at = now();

        switch ($board->department) {
            case Department::BUDGET:
                $nextBoard = Board::where('department', Department::ACCOUNTING)->first();
                abort_if($nextBoard->tasks->isEmpty(), 403);
                break;
            case Department::ACCOUNTING:
                $nextBoard = Board::where('department', Department::TREASURY)->first();
                abort_if($nextBoard->tasks->isEmpty(), 403);
                break;
        }

        if ($board->department !== Department::TREASURY) {
            $card->boards()->detach();
            $card->tasks()->detach();

            $nextTask = $nextBoard->tasks()->first();
            $nextTask->cards()->attach($card->id);

            $nextBoard->cards()->attach($card->id);

            $this->createHistories(['card', 'task'], $nextBoard, $nextTask, $card);

            $this->boardRunningDay($board, $card, "end");
            // $this->boardRunningDay($nextBoard, $card, "start");
            $this->taskRunningDay($task, $card, "end");
            // $this->taskRunningDay($nextTask, $card, "start");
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

    public function export(Request $request)
    {
        return new CardsExport($request);
    }

    /**
     * Form for canceling card
     *
     * @param Board $board
     * @param Task $task
     * @param Card $card
     * @return void
     */
    public function cancelForm(Board $board, Task $task, Card $card)
    {
        return view('card.cancel', compact('board', 'task', 'card'));
    }

    /**
     * Cancel Card
     *
     * @param Request $request
     * @param Board $board
     * @param Task $task
     * @param Card $card
     * @return void
     */
    public function cancel(Request $request, Board $board, Task $task, Card $card)
    {
        Validator::make(
            $request->all(),
            [
                'message' => ['bail', 'required']
            ],
            ['message.required' => 'Please leave a comment.']
        )->validate();

        $card->state = CardState::CANCELED;
        $card->save();

        $comment = new Comment();
        $comment->message = $request->message;
        $comment->user_id = $request->user()->id;
        $card->comments()->save($comment);

        $this->createHistories(['cancel-card'], $board, $task, $card, $comment->id);

        $cardItems = $card->cardItems;

        foreach ($cardItems as $cardItem) {
            $chartOfAccount = $cardItem->chartOfAccount;

            $allotmentReleaseOrderItem = $chartOfAccount->allotmentReleaseOrderItems()
                ->whereHas('allotmentReleaseOrder', function ($query) use ($card) {
                    $query->where('responsibility_center_id', $card->responsibilityCenter->id);
                })->where('state', AroState::APPROVED)
                ->latest()
                ->first();

            $allotmentReleaseOrderItemTransaction = new AllotmentReleaseOrderItemTransaction([
                'allotment_release_order_item_id' => $allotmentReleaseOrderItem->id,
                'user_id' => auth()->user()->id,
                'amount' => $cardItem->amount,
                'state' => AllotmentReleaseOrderItemTransactionState::ADD,
            ]);

            $allotmentReleaseOrderItemTransaction->save();
        }

        $checklistCompletedUsers = CompletedChecklist::select('user_id')->where('card_id', $card->id)->whereNotNull('user_id')->distinct()->get();

        if ($checklistCompletedUsers->isNotEmpty()) {
            foreach ($checklistCompletedUsers as $checklistCompletedUser) {
                $myNotification = new MyNotification();
                $myNotification->user_id  = $checklistCompletedUser->user->id;
                $myNotification->card_id  = $card->id;
                $myNotification->cancelled_by = auth()->user()->id;
                $myNotification->message = $request->message;
                $myNotification->type = "Cancelled";
                $myNotification->save();
            }
        }

        return redirect()->route('boards.board', $board->id)->withStatus('Card was canceled!');
    }

    public function getChartOfAccounts(Request $request)
    {
        $responsibilityCenter = ResponsibilityCenter::find($request->selectedResponsibilityCenter);
        $allotmentClass = AllotmentClass::find($request->selectedAllotmentClass);
        $selected = $request->selected && is_array($request->selected) ? array_filter($request->selected) : [];

        $chartOfAccounts = ChartOfAccount::query();
        $chartOfAccounts->select('id')
            ->selectRaw("CONCAT(
                IFNULL(code, ''),
                IF(name IS NULL, '',
                CONCAT(' (', name , ')')))
                as text")
            ->whereHas('appropriationAdjustments')
            ->whereNotIn('id', $selected);

        if ($request->search) {
            $chartOfAccounts->where('code', 'LIKE', '%' . $request->search . '%')
                ->orWhere('name', 'LIKE', '%' . $request->search . '%');
        }

        if ($responsibilityCenter) {
            $chartOfAccountIds = collect();

            foreach ($responsibilityCenter->allotmentReleaseOrders as $allotmentReleasOrder) {
                foreach ($allotmentReleasOrder->allotmentReleaseOrderItems as $allotmentReleasOrderItem) {
                    $chartOfAccountIds->push($allotmentReleasOrderItem->chart_of_account_id);
                }
            }

            $chartOfAccounts->whereIn('id', $chartOfAccountIds->unique());
        }

        if ($allotmentClass) {
            $chartOfAccounts->where('allotment_class_id', $allotmentClass->id);
        }
        $chartOfAccounts = $chartOfAccounts->paginate(5);

        $fetched = $chartOfAccounts->items();
        if ($request->page <= 1) {
            $fetched = collect($chartOfAccounts->items())
                ->prepend(['id' => 'All', 'text' => 'All'])->toArray();
        }

        return response()->json([
            'results' => $fetched,
            'hasMorePages' => $chartOfAccounts->hasMorePages()
        ]);
    }

    public function getResponsibilityCenters(Request $request)
    {
        $responsibilityCenters = ResponsibilityCenter::query();
        $responsibilityCenters->select('id')
            ->selectRaw("CONCAT(
                IFNULL(code, ''),
                IF(title IS NULL, '',
                CONCAT(' (', title , ')')))
                as text");

        if ($request->search) {
            $responsibilityCenters->where('code', 'LIKE', '%' . $request->search . '%')
                ->orWhere('title', 'LIKE', '%' . $request->search . '%');
        }

        $responsibilityCenters = $responsibilityCenters->paginate(5);

        return response()->json([
            'results' => $responsibilityCenters->items(),
            'hasMorePages' => $responsibilityCenters->hasMorePages()
        ]);
    }

    public function getFunctionProgramProjects(Request $request)
    {
        $responsibilityCenter = ResponsibilityCenter::find($request->selectedResponsibilityCenter);

        $functionProgramProjects = FunctionProgramProject::query();
        $functionProgramProjects->select('id')
            ->selectRaw("CONCAT(
                IFNULL(code, ''),
                IF(name IS NULL, '',
                CONCAT(' (', name , ')')))
                as text");

        if ($request->search) {
            $functionProgramProjects->where('code', 'LIKE', '%' . $request->search . '%')
                ->orWhere('name', 'LIKE', '%' . $request->search . '%');
        }

        if ($responsibilityCenter) {
            $functionProgramProjects->whereHas('fundAccountItems', function ($query) use ($responsibilityCenter) {
                $query->where('responsibility_center_id', $responsibilityCenter->id);
            });
        }

        $functionProgramProjects = $functionProgramProjects->paginate(5);

        return response()->json([
            'results' => $functionProgramProjects->items(),
            'hasMorePages' => $functionProgramProjects->hasMorePages()
        ]);
    }

    public function getPayees(Request $request)
    {
        $employees = Employee::where('first_name', 'LIKE', '%' . $request->search . '%')
            ->orWhere('middle_name', 'LIKE', '%' . $request->search . '%')
            ->orWhere('last_name', 'LIKE', '%' . $request->search . '%')
            ->orderBy('first_name')->get();

        $payees = collect();

        foreach ($employees as $employee) {
            $payees->push([
                'id' => $employee->id . '-' . class_basename($employee),
                'payeeable_id' => $employee->id,
                'payeeable_type' => class_basename($employee),
                'text' => $employee->name . ' (' . class_basename($employee) . ')',
            ]);
        }

        $creditors = Creditor::where('name', 'LIKE', '%' . $request->search . '%')
            ->orderBy('name')->get();

        foreach ($creditors as $creditor) {
            $payees->push([
                'id' => $creditor->id . '-' . class_basename($creditor),
                'payeeable_id' => $creditor->id,
                'payeeable_type' => class_basename($creditor),
                'text' => $creditor->name . ' (' . class_basename($creditor) . ')',
            ]);
        }

        $payees = $payees->paginate(5);

        return response()->json([
            'results' => $payees->items(),
            'hasMorePages' => $payees->hasMorePages(),
        ]);
    }

    public function getEmployees(Request $request)
    {
        $employees = Employee::query();

        $employees->select('id')
            ->selectRaw("CONCAT(
                IFNULL(first_name, ''),
                IF(middle_name IS NULL, '',
                CONCAT(' ', middle_name)),
                IF(last_name IS NULL, '',
                CONCAT(' ', last_name)))
                as text");

        if ($request->search) {
            $employees->where('first_name', 'LIKE', '%' . $request->search . '%')
                ->orWhere('middle_name', 'LIKE', '%' . $request->search . '%')
                ->orWhere('last_name', 'LIKE', '%' . $request->search . '%');
        }

        $employees = $employees->paginate(5);

        return response()->json([
            'results' => $employees->items(),
            'hasMorePages' => $employees->hasMorePages(),
        ]);
    }

    public function modeOfPayment(Board $board, Task $task, Card $card)
    {
        return view('card.mode-of-payment', compact('board', 'task', 'card'));
    }

    public function editAMount(Board $board, Task $task, Card $card)
    {
        return view('card.edit-amount', compact('board', 'task', 'card'));
    }

    public function edit(Board $board, Task $task, Card $card)
    {
        return view('card.edit', compact('board', 'task', 'card'));
    }

    public function updateAmount(Request $request, Board $board, Task $task, Card $card)
    {
        $chartOfAccount = $card->chartOfAccount;

        $appropriationAdjustment = $chartOfAccount->appropriationAdjustments()->first();

        $appropriationDetails = (new AppropriationAdjustmentService())->status($appropriationAdjustment->id, $chartOfAccount->id, $card->responsibilityCenter);

        $cardTotalAmount = Card::where('chart_of_account_id', $chartOfAccount->id)
            ->where('responsibility_center_id', $card->responsibilityCenter->id)
            ->where('state', '!=', CardState::CANCELED)
            ->sum('amount');

        $presentRelease = ($appropriationDetails['present_release'] - $cardTotalAmount) + $card->amount;

        Validator::make($request->all(), [
            'amount' => ['bail', 'required', 'numeric', 'lte:' . $presentRelease]
        ])->validate();

        $allotmentReleaseOrderItem = $chartOfAccount->allotmentReleaseOrderItems()
            ->where('state', AroState::APPROVED)->latest()->first();

        $allotmentReleaseOrderItemTransaction = new AllotmentReleaseOrderItemTransaction();
        $allotmentReleaseOrderItemTransaction->allotment_release_order_item_id = $allotmentReleaseOrderItem->id;
        $allotmentReleaseOrderItemTransaction->user_id = auth()->user()->id;

        if ($card->amount > $request->amount) {
            $allotmentReleaseOrderItemTransaction->amount = $card->amount - $request->amount;
            $allotmentReleaseOrderItemTransaction->state = AllotmentReleaseOrderItemTransactionState::ADD;
        } else {
            $allotmentReleaseOrderItemTransaction->amount = $request->amount - $card->amount;
            $allotmentReleaseOrderItemTransaction->state = AllotmentReleaseOrderItemTransactionState::SUBTRACT;
        }

        $allotmentReleaseOrderItemTransaction->save();

        $card->amount = $request->amount;
        $card->save();

        return redirect()->route('cards.show', [$board->id, $task->id, $card->id])->withStatus('Card amount was updated!');
    }
}
