<?php

namespace App\Http\Livewire\Cards;

use App\Enums\AllotmentReleaseOrderItemTransactionState;
use App\Enums\AroState;
use App\Enums\CardState;
use App\Models\AllotmentReleaseOrderItemTransaction;
use App\Models\Board;
use App\Models\Card;
use App\Models\CardItem;
use App\Models\Task;
use App\Models\ChartOfAccount;
use App\Models\FundAccountItem;
use App\Models\ResponsibilityCenter;
use App\Services\AppropriationAdjustmentService;
use App\Traits\Historable;
use App\Traits\RunningDay;
use Illuminate\Support\Arr;
use Livewire\Component;

class Create extends Component
{
    use Historable, RunningDay;

    public $boardId;
    public $totalRelease;
    public $appropriationDetails;
    public $payee;
    public $payeeableId;
    public $payeeableType;
    public $responsibilityCenterId;
    public $functionProgramProjectId;
    public $amount;
    public $remarks;

    public $inputNo = 0;
    public $inputs = [];
    public $cardItemChartOfAccountId = [];
    public $cardItemAmount = [];
    public $cardItemRemarks = [];
    public $cardItemAvailableAmount = [];

    public $isButtonEnabled = true;

    protected function rules()
    {
        $validations = [];
        foreach ($this->inputs as $input) {
            $validations = array_merge([
                'cardItemChartOfAccountId.' . $input => ['required'],
                'cardItemAmount.' . $input => ['required', 'numeric', 'lte:' . Arr::get($this->cardItemAvailableAmount, $input, 0)],
                'cardItemRemarks.' . $input => ['nullable'],
            ], $validations);
        }

        return array_merge([
            'payee' => ['required'],
            'responsibilityCenterId' => ['required', 'exists:responsibility_centers,id'],
            'functionProgramProjectId' => ['required', 'exists:function_program_projects,id'],
            'amount' => ['required', 'numeric', 'gt:0'],
            'remarks' => ['nullable'],

            'cardItemChartOfAccountId.0' => ['required'],
            'cardItemAmount.0' => ['required', 'numeric', 'lte:' . Arr::get($this->cardItemAvailableAmount, 0, 0)],
            'cardItemRemarks.0' => ['nullable'],
        ], $validations);
    }

    protected function messages()
    {
        $messages = [];
        foreach ($this->inputs as $input) {
            $messages = array_merge(['The card item amount must be less than or equal to '
                . number_format(Arr::get($this->cardItemAvailableAmount, $input, 0), 2) . '.'], $messages);
        }

        return array_merge([
            'cardItemChartOfAccountId.*.required' => 'Please select a chart of account.',
            'cardItemAmount.*.required' => 'Please enter an amount.',
            'cardItemAmount.*.numeric' => 'Please enter a valid amount.',
            'cardItemAmount.0.lte' => 'The card item amount must be less than or equal to '
                . number_format(Arr::get($this->cardItemAvailableAmount, 0, 0), 2) . '.'
        ], $messages);
    }

    protected function saveCardItems(Card $card, Task $task)
    {
        $cardItem = new CardItem([
            'card_id' => $card->id,
            'task_id' => $task->id,
            'chart_of_account_id' => $this->cardItemChartOfAccountId[0],
            'amount' => $this->cardItemAmount[0],
            'remarks' => Arr::get($this->cardItemRemarks, 0, null),
        ]);
        $cardItem->save();
        $this->saveAllotmentReleaseOrderItemTransaction($this->cardItemChartOfAccountId[0], $this->cardItemAmount[0]);

        foreach ($this->inputs as $input) {
            $cardItem = new CardItem([
                'card_id' => $card->id,
                'chart_of_account_id' => $this->cardItemChartOfAccountId[$input],
                'amount' => $this->cardItemAmount[$input],
                'remarks' => Arr::get($this->cardItemRemarks, $input, null),
            ]);
            $cardItem->save();
            $this->saveAllotmentReleaseOrderItemTransaction($this->cardItemChartOfAccountId[$input], $this->cardItemAmount[$input]);
        }
    }

    protected function calculateAvailableAmount()
    {
        foreach ($this->cardItemChartOfAccountId as $key => $cardItemChartOfAccount) {
            $chartOfAccount = ChartOfAccount::find($cardItemChartOfAccount);
            if ($chartOfAccount) {
                $cardTotalAmount = CardItem::selectRaw('SUM(card_items.amount) AS total_amount')
                    ->join('cards', 'cards.id', 'card_items.card_id')
                    ->where('cards.responsibility_center_id', $this->responsibilityCenterId)
                    ->whereIn('cards.state', [CardState::APPROVED, CardState::INPROGRESS])
                    ->where('cards.year', getSelectedYear())
                    ->where('card_items.chart_of_account_id', $chartOfAccount->id)
                    ->pluck('total_amount')
                    ->first();

                $appropriationAdjustment = $chartOfAccount->appropriationAdjustments()->first();
                $responsibilityCenter = ResponsibilityCenter::find($this->responsibilityCenterId);
                $appropriationDetails = (new AppropriationAdjustmentService())->status($appropriationAdjustment->id, $chartOfAccount->id, $responsibilityCenter);
                $currectAvailableAmount = $appropriationDetails['total_release'] - $cardTotalAmount;
                $this->cardItemAvailableAmount[$key] = $currectAvailableAmount;
            }
        }
    }

    public function cardItemAroDetails($chartOfAccountId)
    {
        $this->cleanForm();

        $chartOfAccount = ChartOfAccount::find($chartOfAccountId);

        if ($chartOfAccount) {
            $appropriationAdjustment = $chartOfAccount->appropriationAdjustments()->first();
            $responsibilityCenter = ResponsibilityCenter::find($this->responsibilityCenterId);
            $this->appropriationDetails = (new AppropriationAdjustmentService())->status($appropriationAdjustment->id, $chartOfAccount->id, $responsibilityCenter);

            $cardTotalAmount = CardItem::whereHas('card', function ($query) {
                $query->where('state', '!=', CardState::CANCELED)
                    ->where('responsibility_center_id', $this->responsibilityCenterId);
            })->where('chart_of_account_id', $chartOfAccountId)->sum('amount');

            $this->totalRelease = $this->appropriationDetails['total_release'] - $cardTotalAmount;
        }
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function cleanForm()
    {
        $this->reset(['appropriationDetails', 'totalRelease', 'amount']);
    }

    public function resetInputs()
    {
        foreach ($this->inputs as $input) {
            $this->dispatchBrowserEvent('reset-select', ['inputIndex' => $input, 'selectedChartOfAccount' => $this->cardItemChartOfAccountId[$input]]);
        }
        $this->inputs = [];
        $this->inputNo = 0;
        $this->cardItemChartOfAccountId = [];
        $this->cardItemAmount = [];
        $this->cardItemRemarks = [];
        $this->cardItemAvailableAmount = [];
    }

    public function updatedResponsibilityCenterId()
    {
        $this->cleanForm();
        $this->resetInputs();
        $this->dispatchBrowserEvent('reset-select', ['inputIndex' => 0]);
        $this->dispatchBrowserEvent('render-select', ['inputIndex' => 0]);
    }

    public function initializeFirstCardItem()
    {
        unset($this->cardItemChartOfAccountId[0]);
        $this->cardItemAmount[0] = null;
        $this->cardItemRemarks[0] = null;
        $this->dispatchBrowserEvent('reset-select', ['inputIndex' => 0]);
    }

    public function addInput($input)
    {
        $input += 1;
        $this->inputNo = $input;
        array_push($this->inputs, $input);

        $this->cardItemChartOfAccountId[$input] = null;
        $this->cardItemAmount[$input] = null;
        $this->cardItemRemarks[$input] = null;

        $this->dispatchBrowserEvent('render-select', ['inputIndex' => $input]);
    }

    public function removeInput($input, $selectedChartOfAccount = null)
    {
        $inputKey = array_search($input, $this->inputs);
        if ($inputKey !== false) {
            unset(
                $this->cardItemChartOfAccountId[$input],
                $this->cardItemAmount[$input],
                $this->cardItemRemarks[$input],
                $this->inputs[$inputKey],
            );
        }
        $this->dispatchBrowserEvent('reset-select', ['inputIndex' => $input, 'selectedChartOfAccount' => $selectedChartOfAccount]);
    }

    public function updatedCardItemChartOfAccountId()
    {
        $this->calculateAvailableAmount();
    }

    public function updatedCardItemAmount()
    {
        $this->calculateAvailableAmount();
        $this->amount = array_sum($this->cardItemAmount);
    }

    public function saveAllotmentReleaseOrderItemTransaction($chartOfAccountId, $amount)
    {
        $chartOfAccount = ChartOfAccount::find($chartOfAccountId);

        if ($chartOfAccount) {
            $allotmentReleaseOrderItem = $chartOfAccount->allotmentReleaseOrderItems()
                ->whereHas('allotmentReleaseOrder', function ($query) {
                    $query->where('responsibility_center_id', $this->responsibilityCenterId);
                })->where('state', AroState::APPROVED)
                ->latest()
                ->first();
        }

        if ($allotmentReleaseOrderItem) {
            $allotmentReleaseOrderItemTransaction = new AllotmentReleaseOrderItemTransaction([
                'allotment_release_order_item_id' => $allotmentReleaseOrderItem->id,
                'user_id' => auth()->user()->id,
                'amount' => $amount,
                'state' => AllotmentReleaseOrderItemTransactionState::SUBTRACT,
            ]);

            $allotmentReleaseOrderItemTransaction->save();
        }
    }

    public function saveCard()
    {
        $validatedData = $this->validate();

        if ($this->isButtonEnabled) {
            $board = Board::find($this->boardId);
            $task = $board->tasks()->first();

            $payee = explode('-', $validatedData['payee']);
            $payeeableId = $payee[0];
            $payeeableType = "App\Models\\" . $payee[1];

            $card = new Card();
            $card->payeeable_id = $payeeableId;
            $card->payeeable_type = $payeeableType;
            $card->responsibility_center_id = $validatedData['responsibilityCenterId'];
            $card->function_program_project_id = $validatedData['functionProgramProjectId'];
            $card->amount = $validatedData['amount'];
            $card->remarks = $validatedData['remarks'];
            $card->state = CardState::INPROGRESS;
            $card->year = date('Y');

            // Todo: maybe use this id generator https://laravelarticle.com/laravel-custom-id-generator
            $card->reference_number = date('Y-m-d') . '-';
            $card->save();

            $task->cards()->attach($card->id);
            $board->cards()->attach($card->id);

            $fundAccountItem = $fundAccountItem = FundAccountItem::where('responsibility_center_id', $card->responsibility_center_id)->first();
            $fundAccount = $fundAccountItem->fundAccount;

            $iterationNo = Card::selectRaw('LPAD(COUNT(id), 4, 0) as iteration')->pluck('iteration')->first();
            $card->obligation_number = $fundAccount->code . '-' . date('Y') . '-' . date('m') . '-' . $iterationNo;
            $card->reference_number = date('Ymd') . '-' . $card->payeeable_id . $iterationNo;
            $card->save();

            $this->saveCardItems($card, $task);
            $this->createHistories(['card', 'task'], $board, $task, $card);
            $this->boardRunningDay($board, $card, "start");
            $this->taskRunningDay($task, $card, "start");

            $this->isButtonEnabled = false;
        }

        return redirect()->route('boards.board', $board->id);
    }

    public function mount($boardId)
    {
        $this->boardId = $boardId;
    }

    public function render()
    {
        return view('livewire.cards.create');
    }
}
