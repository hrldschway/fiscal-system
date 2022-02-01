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
    public $presentRelease;
    public $appropriationDetails;

    public $inputNo = 0;
    public $inputs = [];
    public $cardItemChartOfAccountId = [];
    public $cardItemAmount = [];
    public $cardItemRemarks = [];
    public $cardItemPresentRelease = [];

    public $hasItemAdded = false;
    public $isButtonEnabled = true;

    protected $listeners = ['getCardItemsChartOfAccount'];

    protected function rules()
    {
        $validations = [];

        foreach ($this->inputs as $input) {
            $validations = array_merge([
                'cardItemChartOfAccountId.' . $input => ['required'],
                'cardItemAmount.' . $input => ['required', 'numeric', 'lte:' . Arr::get($this->cardItemPresentRelease, $input, 0)],
                'cardItemRemarks.' . $input => ['nullable'],
            ], $validations);
        }

        return $validations;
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
        
        $this->calculateAvailablePresentRelease();
    }

    public function cleanForm()
    {
        $this->reset(['appropriationDetails', 'presentRelease', 'amount']);
    }

    protected function calculateAvailablePresentRelease()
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
                $currentPresentRelease = $appropriationDetails['present_release'] - $cardTotalAmount;
                $this->cardItemPresentRelease[$key] = $currentPresentRelease + $cardItemAmount;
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

            $this->presentRelease = $this->appropriationDetails['present_release'] - $cardTotalAmount;
        }
    }
    
    public function updatedCardItemChartOfAccountId()
    {
        $this->calculateAvailablePresentRelease();
        $this->amount = array_sum($this->cardItemAmount);
    }

    public function updatedCardItemAmount()
    {
        $this->calculateAvailablePresentRelease();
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

        $this->calculateAvailablePresentRelease();
        $this->amount = array_sum($this->cardItemAmount);
    }

    public function saveAllotmentReleaseOrderItemTransaction($chartOfAccountId, $amount, $type = 'Subtract')
    {
        $chartOfAccount = ChartOfAccount::find($chartOfAccountId);

        $allotmentReleaseOrderItem = $chartOfAccount->allotmentReleaseOrderItems()
            ->whereHas('allotmentReleaseOrder', function ($query) {
                $query->where('responsibility_center_id', $this->card->responsibilityCenter->id);
            })->where('state', AroState::APPROVED)
            ->latest()
            ->first();

        if ($allotmentReleaseOrderItem) {
            $allotmentReleaseOrderItemTransaction = new AllotmentReleaseOrderItemTransaction([
                'allotment_release_order_item_id' => $allotmentReleaseOrderItem->id,
                'user_id' => auth()->user()->id,
                'source_id' => $this->card->id,
                'source_type' => get_class($this->card),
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

                $this->card->amount = $this->card->cardItems->sum('amount');
                $this->card->save();
            }

            $card = Card::find($this->card->id);
            $card->amount = $card->cardItems->sum('amount');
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
        $this->amount = $this->card->amount;

        foreach ($this->card->cardItems as $cardItem) {
            $this->inputNo = $cardItem->id;
            
            array_push($this->inputs, $cardItem->id);

            $this->cardItemChartOfAccountId[$cardItem->id] = $cardItem->chart_of_account_id;
            $this->cardItemAmount[$cardItem->id] = $cardItem->amount;
            $this->cardItemRemarks[$cardItem->id] = $cardItem->remarks;
        }
    }

    public function render()
    {
        return view('livewire.cards.edit');
    }
}
