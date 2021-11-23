<?php

namespace App\Http\Livewire\Cards;

use App\Enums\AroState;
use App\Enums\CardState;
use App\Models\Board;
use App\Models\Card;
use App\Models\ChartOfAccount;
use App\Models\ResponsibilityCenter;
use App\Traits\Historable;
use App\Traits\RunningDay;
use Livewire\Component;
use PDO;

class Create extends Component
{
    use Historable, RunningDay;

    public $boardId, $presentRelease;
    public $payee, $payeeableId, $payeeableType;
    public $responsibilityCenterId, $chartOfAccountId, $functionProgramProjectId;
    public $amount, $remarks;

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
        
        return redirect()->route('boards.board', $board->id);
    }

    public function updatedChartOfAccountId()
    {
        $chartOfAccount = ChartOfAccount::find($this->chartOfAccountId);

        $aroPresentRelease = $chartOfAccount->allotmentReleaseOrderItems()
            ->whereHas('allotmentReleaseOrder', function ($query) {
                $query->where('responsibility_center_id', $this->responsibilityCenterId);
            })->where('state', AroState::APPROVED)
            ->sum('present_release');

        $cardTotalAmount = Card::where('chart_of_account_id', $chartOfAccount->id)
            ->where('responsibility_center_id', $this->responsibilityCenterId)
            ->where('state', '!=', CardState::CANCELED)
            ->sum('amount');
        
        $this->presentRelease = $aroPresentRelease - $cardTotalAmount;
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
