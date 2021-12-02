<?php

namespace App\Http\Livewire\Cards\IncomingCards;

use App\Models\Board;
use App\Models\Card;
use App\Models\Voucher;
use Livewire\Component;

class AttachVoucher extends Component
{

    public $boardId;
    public $cardId;
    public $card;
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
    
    public function attachVoucherToCard()
    {
        $this->validate();
        $card = Card::find($this->cardId);
        $card->voucher_id = $this->validate()['voucherId'];
        $card->save();

        session()->flash('status', 'Voucher attached!');
        
        return redirect()->route('boards.board', [$this->boardId, $this->cardId]);
    }

    public function mount($boardId, $cardId)
    {
        $this->boardId = $boardId;
        $boardId = Board::find($this->boardId);

        $this->cardId = $cardId;
        $cardId = Card::find($this->cardId);
    }

    public function render()
    {
        $vouchers = Voucher::latest()->paginate();

        return view('livewire.cards.incoming-cards.attach-voucher', compact('vouchers'));
    }
}
