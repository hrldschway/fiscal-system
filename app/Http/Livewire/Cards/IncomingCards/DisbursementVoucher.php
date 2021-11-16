<?php

namespace App\Http\Livewire\Cards\IncomingCards;

use App\Models\Board;
use App\Models\Card;
use Livewire\Component;

class DisbursementVoucher extends Component
{
    public $boardId, $voucher;

    protected $rules = [
        'voucher.*' => ['required', 'alpha_dash'],
    ];

    protected $messages = [
        'voucher.*.required' => 'The Voucher number cannot be empty.',
        'voucher.*.alph_dash' => 'The Voucher number may only contain alpha-numeric characters, as well as dashes and underscores.'
    ];
    
    protected $validationAttributes = [
        'voucher.*' => 'voucher number'
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function acceptCard($cardId)
    {
        $this->validate();

        if (!empty($this->validate())) {
            $card = Card::find($cardId);
            $card->disbursement_voucher_number = $this->voucher[$cardId];
            $card->save();
            
            $board = $this->getBoard();

            return redirect()->route('boards.board', $board->id);
        }
    }

    public function getBoard()
    {
        return Board::find($this->boardId);
    }

    public function mount($boardId)
    {
        $this->boardId = $boardId;
    }

    public function render()
    {
        $board = $this->getBoard();

        $incomingCards = Card::where('state', '!=', 'Canceled')
            ->where('disbursement_voucher_number', null)
            ->whereHas('boards', function ($query) use ($board) {
                $query->where('name', '!=', 'Budget')
                    ->where('id', $board->id);
            })->get();
        
        return view('livewire.cards.incoming-cards.disbursement-voucher', compact('incomingCards'));
    }
}
