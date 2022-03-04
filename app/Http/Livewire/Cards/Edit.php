<?php

namespace App\Http\Livewire\Cards;

use App\Enums\AllotmentReleaseOrderItemTransactionState;
use App\Enums\AroState;
use App\Enums\CardState;
use App\Enums\Department;
use App\Models\AllotmentReleaseOrderItemTransaction;
use App\Models\Board;
use App\Models\Card;
use App\Models\CardItem;
use App\Models\ChartOfAccount;
use App\Models\ResponsibilityCenter;
use App\Models\Task;
use App\Services\AppropriationAdjustmentService;
use Illuminate\Support\Arr;
use Livewire\Component;

class Edit extends Component
{
    public Board $board;
    public Task $task;
    public Card $card;

    public $responsibilityCenterId;
    public $amount;
    public $totalRelease;
    public $appropriationDetails;
    public $payee;
    public $functionProgramProjectId;
    public $remarks;

    public $inputNo = 0;
    public $inputs = [];
    public $cardItemChartOfAccountId = [];
    public $cardItemAmount = [];
    public $cardItemRemarks = [];
    public $cardItemAvailableAmount = [];

    public $hasItemAdded = false;
    public $isButtonEnabled = true;

    protected $listeners = ['getCardItemsChartOfAccount'];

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
            'payee' => ['nullable'],
            'responsibilityCenterId' => ['required', 'exists:responsibility_centers,id'],
            'functionProgramProjectId' => ['required', 'exists:function_program_projects,id'],
            'amount' => ['required', 'numeric', 'gt:0'],
            'remarks' => ['nullable'],
        ], $validations);

        // return $validations;
    }

    protected function validationAttributes()
    {
        $attributes = [];

        foreach ($this->inputs as $input) {
            $attributes = array_merge([
                'cardItemChartOfAccountId.' . $input => 'Chart of Account',
                'cardItemAmount.' . $input => 'amount',
                'cardItemRemarks.' . $input => 'remarks',
            ], $attributes);
        }

        return $attributes;
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function getCardItemsChartOfAccount()
    {
        foreach ($this->cardItemChartOfAccountId as $key => $chartOfAccountId) {
            $chartOfAccount = ChartOfAccount::find($chartOfAccountId);
            $coaName = $chartOfAccount->name;
            $this->dispatchBrowserEvent('render-edit-select', ['cardItemId' => $key, 'chartOfAccountId' => $chartOfAccountId, 'coaName' => $coaName]);
        }
        
        $this->calculateAvailableAmount();
    }

    public function cleanForm()
    {
        $this->reset(['appropriationDetails', 'totalRelease']);
    }

    protected function calculateAvailableAmount()
    {
        foreach ($this->cardItemChartOfAccountId as $key => $cardItemChartOfAccount) {
            $chartOfAccount = ChartOfAccount::find($cardItemChartOfAccount);
            $cardItem = CardItem::find($key);
            $cardItemAmount = $cardItem->amount ?? 0;

            if ($chartOfAccount) {
                $cardTotalAmount = CardItem::whereHas('card', function ($query) {
                    $query->where('responsibility_center_id', $this->responsibilityCenterId)
                        ->where('state', '!=', CardState::CANCELED);
                })->where('chart_of_account_id', $chartOfAccount->id)->sum('amount');

                $appropriationAdjustment = $chartOfAccount->appropriationAdjustments()->first();
                $responsibilityCenter = ResponsibilityCenter::find($this->responsibilityCenterId);
                $appropriationDetails = (new AppropriationAdjustmentService())->status($appropriationAdjustment->id, $chartOfAccount->id, $responsibilityCenter);
                $currectAvailableAmount = $appropriationDetails['total_release'] - $cardTotalAmount;
                $this->cardItemAvailableAmount[$key] = $currectAvailableAmount + $cardItemAmount;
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

            $cardItem = $this->card->cardItems()->where('chart_of_account_id', $chartOfAccount->id)->first();

            $this->totalRelease = ($this->appropriationDetails['total_release'] - $cardTotalAmount) + object_get($cardItem, 'amount', 0);
        }
    }

    public function updatedResponsibilityCenterId()
    {
        if ($this->card->responsibilityCenter->id != $this->responsibilityCenterId) {
            $this->reset([
                'amount',
                'inputNo',
                'inputs',
                'cardItemChartOfAccountId',
                'cardItemAmount',
                'cardItemRemarks',
                'appropriationDetails',
                'totalRelease'
            ]);
        }
    }
    
    public function updatedCardItemChartOfAccountId()
    {
        $this->calculateAvailableAmount();
        $this->amount = array_sum($this->cardItemAmount);
    }

    public function updatedCardItemAmount()
    {
        $this->calculateAvailableAmount();
        $this->amount = array_sum($this->cardItemAmount);
    }

    public function addInput($input)
    {
        $this->hasItemAdded = true;
        $input += 1;
        $this->inputNo = $input;
        array_push($this->inputs, $input);

        $this->cardItemChartOfAccountId[$input] = null;
        $this->cardItemAmount[$input] = null;
        $this->cardItemRemarks[$input] = null;

        $this->dispatchBrowserEvent('render-add-obrItem-select', ['inputIndex' => $input]);
    }

    public function removeInput($input)
    {
        $inputKey = array_search($input, $this->inputs);
        
        $cardItemIds = $this->card->cardItems()->pluck('id');

        if ($inputKey !== false) {
            unset(
                $this->cardItemChartOfAccountId[$input],
                $this->cardItemAmount[$input],
                $this->cardItemRemarks[$input],
                $this->inputs[$inputKey],
            );
        }

        if ($cardItemIds->contains($input)) {
            $cardItem = CardItem::find($input);
            $this->saveAllotmentReleaseOrderItemTransaction($cardItem->chartOfAccount->id, $cardItem->amount, AllotmentReleaseOrderItemTransactionState::ADD);
            $cardItem->delete();

            $this->card->amount = $this->card->cardItems->sum('amount');
            $this->card->save();
        }
        
        if ($cardItemIds->contains($input)) {
            foreach ($this->cardItemChartOfAccountId as $key => $chartOfAccountId) {
                $chartOfAccount = ChartOfAccount::find($chartOfAccountId);
                $coaName = $chartOfAccount->name;
                $this->dispatchBrowserEvent('render-edit-select', ['cardItemId' => $key, 'chartOfAccountId' => $chartOfAccountId, 'coaName' => $coaName]);
            }
        }

        $this->calculateAvailableAmount();
        $this->amount = array_sum($this->cardItemAmount);
    }

    public function saveAllotmentReleaseOrderItemTransaction($chartOfAccountId, $amount, $type = 'Subtract')
    {
        $card = Card::find($this->card->id);
        $chartOfAccount = ChartOfAccount::find($chartOfAccountId);

        $allotmentReleaseOrderItem = $chartOfAccount->allotmentReleaseOrderItems()
            ->whereHas('allotmentReleaseOrder', function ($query) use ($card) {
                $query->where('responsibility_center_id', $card->responsibilityCenter->id);
            })->where('state', AroState::APPROVED)
            ->latest()
            ->first();

        if ($allotmentReleaseOrderItem) {
            $allotmentReleaseOrderItemTransaction = new AllotmentReleaseOrderItemTransaction([
                'allotment_release_order_item_id' => $allotmentReleaseOrderItem->id,
                'user_id' => auth()->user()->id,
                'source_id' => $card->id,
                'source_type' => get_class($card),
                'amount' => $amount,
                'state' => AllotmentReleaseOrderItemTransactionState::SUBTRACT,
            ]);

            if ($type == AllotmentReleaseOrderItemTransactionState::ADD) {
                $allotmentReleaseOrderItemTransaction->state = AllotmentReleaseOrderItemTransactionState::ADD;
            }

            $allotmentReleaseOrderItemTransaction->save();
        }
    }

    public function updateCard()
    {
        $validatedData = $this->validate();

        if ($this->card->voucher && $this->board->department == Department::ACCOUNTING) {
            $this->validate([
                'amount' => 'lte:' . $this->card->voucher->amount,
            ], [
                'amount.lte' => 'The :attribute must be less than or equal the voucher amount of ' . $this->card->voucher->amount,
            ], [
                'amount' => 'amount',
            ]);
        }

        if ($this->isButtonEnabled) {
            if ($this->card->responsibilityCenter->id != $validatedData['responsibilityCenterId']) {
                $card = Card::find($this->card->id);
                $cardItems = $card->cardItems;

                foreach ($cardItems as $cardItem) {
                    $this->saveAllotmentReleaseOrderItemTransaction($cardItem->chartOfAccount->id, $cardItem->amount, AllotmentReleaseOrderItemTransactionState::ADD);
                    $cardItem->delete();
                }
                
                $card->responsibility_center_id = $validatedData['responsibilityCenterId'];
                $card->save();
            }

            $cardItemIds = $this->card->cardItems()->pluck('id');

            foreach ($validatedData['cardItemChartOfAccountId'] as $key => $cardItemChartOfAccountId) {
                if ($cardItemIds->contains($key)) {
                    $cardItem = CardItem::find($key);

                    $previousChartOfAccountId = $cardItem->chartOfAccount->id;
                    $previousAmount = $cardItem->amount;

                    $cardItem->task_id = $this->task->id;
                    $cardItem->chart_of_account_id = $cardItemChartOfAccountId;
                    $cardItem->amount = $validatedData['cardItemAmount'][$key];
                    $cardItem->remarks = $validatedData['cardItemRemarks'][$key];
                    $cardItem->save();

                    if ($previousChartOfAccountId) {
                        $this->saveAllotmentReleaseOrderItemTransaction($previousChartOfAccountId, $previousAmount, AllotmentReleaseOrderItemTransactionState::ADD);
                    }
                    
                    $this->saveAllotmentReleaseOrderItemTransaction($cardItem->chart_of_account_id, $cardItem->amount);

                    continue;
                }

                $cardItem = new CardItem();
                $cardItem->card_id = $this->card->id;
                $cardItem->task_id = $this->task->id;
                $cardItem->chart_of_account_id = $cardItemChartOfAccountId;
                $cardItem->amount = $validatedData['cardItemAmount'][$key];
                $cardItem->remarks = $validatedData['cardItemRemarks'][$key];
                $cardItem->save();
                
                $this->saveAllotmentReleaseOrderItemTransaction($cardItem->chart_of_account_id, $cardItem->amount);
            }

            $card = Card::find($this->card->id);
            if ($validatedData['payee']) {
                $payee = explode('-', $validatedData['payee']);
                $payeeableId = $payee[0];
                $payeeableType = "App\Models\\" . $payee[1];
                
                $card->payeeable_id = $payeeableId;
                $card->payeeable_type = $payeeableType;
            }

            $card->function_program_project_id = $validatedData['functionProgramProjectId'];
            $card->amount = $card->cardItems->sum('amount');
            $card->remarks = $validatedData['remarks'];
            $card->save();

            $this->isButtonEnabled = false;
        }

        return redirect()->route('cards.show', [$this->board->id, $this->task->id, $this->card->id]);
    }

    public function mount($boardId, $taskId, $cardId)
    {
        $this->board = Board::find($boardId);
        $this->task = Task::find($taskId);
        $this->card = Card::find($cardId);

        $this->responsibilityCenterId = $this->card->responsibilityCenter->id;
        $this->functionProgramProjectId = $this->card->functionProgramProject->id;
        $this->amount = $this->card->amount;
        $this->remarks = $this->card->remarks;

        foreach ($this->card->cardItems as $cardItem) {
            $this->inputNo = $cardItem->id;
            
            array_push($this->inputs, $cardItem->id);

            $this->cardItemChartOfAccountId[$cardItem->id] = $cardItem->chart_of_account_id;
            $this->cardItemAmount[$cardItem->id] = $cardItem->amount;
            $this->cardItemRemarks[$cardItem->id] = $cardItem->remarks;
        }

        $this->cardItemAroDetails($this->card->cardItems()->latest()->first()->chartOfAccount->id);
    }

    public function render()
    {
        return view('livewire.cards.edit');
    }
}
