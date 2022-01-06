<?php

namespace App\Http\Livewire\Cards;

use App\Enums\AllotmentReleaseOrderItemTransactionState;
use App\Enums\AroState;
use App\Enums\CardState;
use App\Models\AllotmentReleaseOrderItemTransaction;
use App\Models\AppropriationAdjustment;
use App\Models\Board;
use App\Models\Card;
use App\Models\ChartOfAccount;
use App\Services\AppropriationAdjustmentService;
use App\Traits\Historable;
use App\Traits\RunningDay;
use Livewire\Component;

class Create extends Component
{
    use Historable, RunningDay;

    public $boardId, $presentRelease, $appropriationDetails;
    public $payee, $payeeableId, $payeeableType;
    public $responsibilityCenterId, $chartOfAccountId, $functionProgramProjectId;
    public $amount, $remarks;
    
    public $inputs = [];
    public $inputNo = 0;
    public $cardItemChartOfAccountId, $cardItemAmount, $cardItemRemarks;

    protected function rules()
    {
        return [
            'payee' => ['required'],
            'responsibilityCenterId' => ['required', 'exists:responsibility_centers,id'],
            'chartOfAccountId' => ['required', 'exists:chart_of_accounts,id'],
            'functionProgramProjectId' => ['required', 'exists:function_program_projects,id'],
            'amount' => ['required', 'numeric', 'min:0.1', 'lte:' . $this->presentRelease],
            'remarks' => ['nullable'],
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function cleanForm()
    {
        $this->reset(['appropriationDetails', 'presentRelease', 'amount']);
    }

    public function updatedResponsibilityCenterId()
    {
        $this->cleanForm();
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

    public function updatedChartOfAccountId()
    {
        $this->cleanForm();

        $chartOfAccount = ChartOfAccount::find($this->chartOfAccountId);

        $appropriationAdjustment = $chartOfAccount->appropriationAdjustments()->first();

        $this->appropriationDetails = (new AppropriationAdjustmentService())->status($appropriationAdjustment->id, $chartOfAccount->id);

        $cardTotalAmount = Card::where('chart_of_account_id', $chartOfAccount->id)
            ->where('responsibility_center_id', $this->responsibilityCenterId)
            ->where('state', '!=', CardState::CANCELED)
            ->sum('amount');

        $this->presentRelease = $this->appropriationDetails['present_release'] - $cardTotalAmount;
    }

    public function saveAllotmentReleaseOrderItemTransaction()
    {
        $chartOfAccount = ChartOfAccount::find($this->chartOfAccountId);
        if ($chartOfAccount) {
            $allotmentReleaseOrderItem = $chartOfAccount->allotmentReleaseOrderItems()
                ->where('state', AroState::APPROVED)->latest()->first();
        }

        if ($allotmentReleaseOrderItem) {
            $allotmentReleaseOrderItemTransaction = new AllotmentReleaseOrderItemTransaction([
                'allotment_release_order_item_id' => $allotmentReleaseOrderItem->id,
                'user_id' => auth()->user()->id,
                'amount' => $this->amount,
                'state' => AllotmentReleaseOrderItemTransactionState::SUBTRACT,
            ]);

            $allotmentReleaseOrderItemTransaction->save();
        }
    }

    public function saveCard()
    {
        $validatedData = $this->validate();

        $board = Board::find($this->boardId);
        $task = $board->tasks()->first();

        $payee = explode('-', $validatedData['payee']);
        $payeeableId = $payee[0];
        $payeeableType = "App\Models\\" . $payee[1];

        $card = new Card();
        $card->payeeable_id = $payeeableId;
        $card->payeeable_type = $payeeableType;
        $card->responsibility_center_id = $validatedData['responsibilityCenterId'];
        $card->chart_of_account_id = $validatedData['chartOfAccountId'];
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

        $chartOfAccount = $card->chartOfAccount;
        $allotmentReleaseOrderItem = $chartOfAccount->allotmentReleaseOrderItems()->where('state', AroState::APPROVED)->latest()->first();
        $fundAccount = $allotmentReleaseOrderItem->allotmentReleaseOrder->fundAccount;

        $card->obligation_number = $fundAccount->code . '-' . date('Y') . '-' . date('m') . '-' . $card->id;
        $card->reference_number = date('Ymd') . '-' . $card->payeeable_id . $card->id;
        $card->save();

        $this->createHistories(['card', 'task'], $board, $task, $card);
        $this->boardRunningDay($board, $card, "start");
        $this->taskRunningDay($task, $card, "start");
        $this->saveAllotmentReleaseOrderItemTransaction();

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
