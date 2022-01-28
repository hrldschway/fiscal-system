<?php

namespace App\Http\Livewire\Cards;

use App\Enums\CardState;
use App\Models\Board;
use App\Models\Card;
use App\Models\CardItem;
use App\Models\ChartOfAccount;
use App\Models\Employee;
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
    
    public $presentRelease;
    public $appropriationDetails;
    public $amount;

    public $inputNo = 0;
    public $inputs = [];
    public $cardItemChartOfAccountId = [];
    public $cardItemAmount = [];
    public $cardItemRemarks = [];
    public $cardItemPresentRelease = [];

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

    public function getCardItemsChartOfAccount()
    {
        foreach ($this->cardItemChartOfAccountId as $chartOfAccountId) {
            $chartOfAccount = ChartOfAccount::find($chartOfAccountId);
            $coaName = $chartOfAccount->name;
            $this->dispatchBrowserEvent('render-edit-select', ['chartOfAccountId' => $chartOfAccountId, 'coaName' => $coaName]);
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
            if ($chartOfAccount) {
                $cardTotalAmount = CardItem::whereHas('card', function ($query) {
                    $query->where('responsibility_center_id', $this->responsibilityCenterId)
                        ->where('state', '!=', CardState::CANCELED);
                })->where('chart_of_account_id', $chartOfAccount->id)->sum('amount');

                $appropriationAdjustment = $chartOfAccount->appropriationAdjustments()->first();
                $responsibilityCenter = ResponsibilityCenter::find($this->responsibilityCenterId);
                $appropriationDetails = (new AppropriationAdjustmentService())->status($appropriationAdjustment->id, $chartOfAccount->id, $responsibilityCenter);
                $currentPresentRelease = $appropriationDetails['present_release'] - $cardTotalAmount;
                $this->cardItemPresentRelease[$key] = $currentPresentRelease;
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

    public function addInput($input)
    {
        $input += 1;
        $this->inputNo = $input;
        array_push($this->inputs, $input);

        $this->cardItemChartOfAccountId[$input] = null;
        $this->cardItemAmount[$input] = null;
        $this->cardItemRemarks[$input] = null;

        $this->dispatchBrowserEvent('render-add-obrItem-select', ['inputIndex' => $input]);
    }

    public function updatedCardItemChartOfAccountId()
    {
        $this->calculateAvailablePresentRelease();
        // dd($this->cardItemChartOfAccountId);
    }

    public function updatedCardItemAmount()
    {
        $this->calculateAvailablePresentRelease();
        $this->amount = array_sum($this->cardItemAmount);
    }

    public function mount($boardId, $taskId, $cardId)
    {
        $this->board = Board::find($boardId);
        $this->task = Task::find($taskId);
        $this->card = Card::find($cardId);
        $this->responsibilityCenterId = $this->card->responsibilityCenter->id;
        $this->amount = $this->card->amount;

        foreach ($this->card->cardItems as $cardItem) {
            $this->cardItemChartOfAccountId[] = $cardItem->chart_of_account_id;
            $this->cardItemAmount[$cardItem->id] = $cardItem->amount;
            $this->cardItemRemarks[$cardItem->id] = $cardItem->remarks;
            $this->inputNo = $cardItem->id;
        }
    }

    public function render()
    {
        $cardItems = $this->card->cardItems;

        return view('livewire.cards.edit', compact('cardItems'));
    }
}
