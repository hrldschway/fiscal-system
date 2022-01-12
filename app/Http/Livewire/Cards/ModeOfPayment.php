<?php

namespace App\Http\Livewire\Cards;

use App\Enums\CardState;
use App\Enums\ModeOfPaymentType;
use App\Models\Board;
use App\Models\Card;
use App\Models\Employee;
use App\Models\ModeOfPayment as ModelsModeOfPayment;
use App\Models\Task;
use App\Traits\Historable;
use App\Traits\RunningDay;
use Illuminate\Support\Facades\Validator;
use Livewire\Component;

class ModeOfPayment extends Component
{
    use Historable, RunningDay;

    public $boardId, $taskId, $cardId;
    
    public $modeOfPayment;
    public $type = ModeOfPaymentType::CHEQUE;
    public $employeeId;
    public $amount = null;
    public $bankName = null;
    public $bankNumber = null;
    public $batchNumber = null;
    public $paymentAt;

    protected function rules()
    {
        if ($this->type == ModeOfPaymentType::CHEQUE) {
            return [
                'employeeId' => ['required'],
                'bankName' => ['required'],
                'bankNumber' => ['required'],
                'paymentAt' => ['required'],
                'amount' => ['required', 'numeric', 'gt:0']
            ];
        }

        if ($this->type == ModeOfPaymentType::CASH) {
            return [
                'employeeId' => ['required'],
                'paymentAt' => ['required'],
                'amount' => ['required', 'numeric', 'gt:0']
            ];
        }

        if ($this->type == ModeOfPaymentType::TRANSFER) {
            return [
                'employeeId' => ['required'],
                'batchNumber' => ['required'],
                'paymentAt' => ['required'],
                'amount' => ['required', 'numeric', 'gt:0']
            ];
        }
    }

    protected function messages()
    {
        return [
            'employeeId.required' => 'Disbursement officer is required.',
            'bank_name.required' => 'Bank name is required.',
            'bank_number.required' => 'Bank number is required.',
            'amount.required' => 'Enter a valid amount.',
            'amount.gt' => 'Enter a valid amount.',
            'amount.numeric' => 'Enter a valid amount.'
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function getBoard()
    {
        return Board::find($this->boardId);
    }

    public function getTask()
    {
        return Task::find($this->taskId);
    }

    public function getCard()
    {
        return Card::find($this->cardId);
    }

    public function checkout()
    {

        ($this->type == ModeOfPaymentType::CHEQUE()
        || $this->type == ModeOfPaymentType::CASH()
        || $this->type == ModeOfPaymentType::TRANSFER())
            && $this->validate();

        $board = $this->getBoard();
        $task = $this->getTask();
        $card = $this->getCard();

        Validator::make($this->validate(), [
            'amount' => ['required', 'numeric', 'min:' . $card->amount, 'max:' . $card->amount],
        ])->validate();

        $modeOfPayment = new ModelsModeOfPayment([
            'mode_of_payments' => $this->modeOfPayment,
            'type' => $this->type,
            'card_id' => $card->id ?? null,
            'employee_id' => $this->employeeId ?? null,
            'bank_name' => $this->bankName ?? null,
            'bank_number' => $this->bankNumber ?? null,
            'batch_number' => $this->batchNumber ?? null,
            'payment_at' => $this->paymentAt,
            'amount' => $this->amount ?? 0
        ]);

        $modeOfPayment->save();

        $card->state = CardState::APPROVED();
        $card->save();

        $task->cards()->updateExistingPivot($card->id, ['is_completed' => 1]);

        $this->createHistories(['card', 'task'], $board, $task, $card);

        $this->boardRunningDay($board, $card, "end");
        $this->taskRunningDay($task, $card, "end");

        return redirect()->route('boards.completed', [$board->id, $card->id]);
    }

    public function mount($boardId, $taskId, $cardId)
    {
        $this->boardId = $boardId;
        $this->taskId = $taskId;
        $this->cardId = $cardId;
        $this->paymentAt = date('Y-m-d');
    }

    public function render()
    {
        $modeOfPayment = ModelsModeOfPayment::whereHas('card');
        $employees = Employee::all('id', 'first_name', 'middle_name', 'last_name');
        $modeOfPaymentTypes = ModeOfPaymentType::getValues();
        
        $board = $this->getBoard();
        $task = $this->getTask();
        $card = $this->getCard();

        return view('livewire.cards.mode-of-payment',
            compact('modeOfPaymentTypes', 'modeOfPayment', 'employees', 'board', 'task','card'));
    }
}
