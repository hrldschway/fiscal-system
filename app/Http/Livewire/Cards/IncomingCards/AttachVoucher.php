<?php

namespace App\Http\Livewire\Cards\IncomingCards;

use App\Models\Card;
use App\Models\Voucher;
use Livewire\Component;

class AttachVoucher extends Component
{

    public $boardId, $cardId;
    public $voucherId;

    protected function rules()
    {
        return [
            'voucherId' => ['required']
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    protected function messages()
    {
        return [
            'voucherId.required' => 'Voucher is required.'
        ];
    }

    public function updatedVoucherId()
    {
        $this->resetErrorBag();
        $this->checkAmount();
    }

    public function getCard()
    {
        return Card::find($this->cardId);
    }

    public function checkAmount()
    {
        $card = $this->getCard();
        $voucher = Voucher::find($this->voucherId);
        $amountUsed = $voucher->cards()->sum('amount');

        $remainingBalance = $voucher->amount - $amountUsed;

        if ($card->amount > $remainingBalance) {
            $this->addError('voucherId', 'The amount should be less than or equal ' . $remainingBalance);
            $this->reset('voucherId');
        }
    }

    public function attachVoucherToCard()
    {
        $this->validate();
        $this->checkAmount();

        $card = $this->getCard();
        $card->voucher_id = $this->validate()['voucherId'];
        $card->save();

        session()->flash('status', 'Voucher attached!');

        return redirect()->route('boards.board', ['board' => $this->boardId, 'card' => $card->id]);
    }

    public function mount($boardId, $cardId)
    {
        $this->boardId = $boardId;

        $this->cardId = $cardId;
    }

    public function render()
    {
        $vouchers = Voucher::latest()->paginate();

        return view('livewire.cards.incoming-cards.attach-voucher', compact('vouchers'));
    }
}
