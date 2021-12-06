<?php

namespace App\Http\Livewire\Cards;

use App\Enums\ModeOfPaymentType;
use App\Models\Board;
use App\Models\Card;
use App\Models\Employee;
use App\Models\ModeOfPayment as ModelsModeOfPayment;
use BenSampo\Enum\Rules\EnumValue;
use Illuminate\Support\Facades\Validator;
use Livewire\Component;

class ModeOfPayment extends Component
{
    public $boardId;
    public $cardId;
    public $employeeId = null;
    public $modeOfPayment;
    public $type = ModeOfPaymentType::CHEQUE;
    public $amount = null;
    public $bankName = null;
    public $bankNumber = null;
    public $batchNumber = null;
    public $paymentAt;

    protected function rules()
    {
        if ($this->type == ModeOfPaymentType::CHEQUE) {
            return [
                'bankName' => ['required'],
                'bankNumber' => ['required'],
                'paymentAt' => ['required'],
                'amount' => ['required', 'numeric', 'min:0']
            ];
        }

        if ($this->type == ModeOfPaymentType::CASH) {
            return [
                'employeeId' => ['required'],
                'paymentAt' => ['required'],
                'amount' => ['required', 'numeric', 'min:0']
            ];
        }

        if ($this->type == ModeOfPaymentType::TRANSFER) {
            return [
                'batchNumber' => ['required'],
                'paymentAt' => ['required'],
                'amount' => ['required', 'numeric', 'min:0']
            ];
        }
    }

    protected function messages()
    {
        return [
            'employee_id.required' => 'Disbursement officer is required.',
            'bank_name.required' => 'Bank name is required.',
            'bank_number.required' => 'Bank number is required.',
            'amount.required' => 'Enter a valid amount.',
            'amount.min' => 'Enter a valid amount.',
            'amount.numeric' => 'Enter a valid amount.'
        ];
    }

    public function checkout()
    {
        ($this->type == ModeOfPaymentType::CHEQUE()
        || $this->type == ModeOfPaymentType::CASH()
        || $this->type == ModeOfPaymentType::TRANSFER())
            && $this->validate();

        $card = Card::find($this->cardId);

        Validator::make($this->validate(), [
            'amount' => ['required', 'numeric', 'min:' . $card->amount, 'max:' . $card->amount],
        ])->validate();

        $modeOfPayment = new ModelsModeOfPayment([
            'mode_of_payments' => $this->modeOfPayment,
            'type' => $this->type,
            'card_id' => $this->cardId ?? null,
            'employee_id' => $this->employeeId ?? null,
            'bank_name' => $this->bankName ?? null,
            'bank_number' => $this->bankNumber ?? null,
            'batch_number' => $this->batchNumber ?? null,
            'payment_at' => $this->paymentAt,
            'amount' => $this->amount ?? 0
        ]);
        $modeOfPayment->save();

        return redirect()->route('boards.completed', [$this->boardId, $this->cardId]);
    }

    public function mount($board, $card, $employee)
    {
        $this->boardId = $board;
        $this->cardId = $card;
        $this->employeeId = $employee;
        $this->paymentAt = date('Y-m-d');
    }


    public function render()
    {
        $modeOfPayment = ModelsModeOfPayment::whereHas('card');
        $employees = Employee::all('id', 'first_name', 'middle_name', 'last_name');
        $modeOfPaymentTypes = ModeOfPaymentType::getValues();

        return view('livewire.cards.mode-of-payment', compact('modeOfPaymentTypes', 'modeOfPayment', 'employees'));
    }
}
