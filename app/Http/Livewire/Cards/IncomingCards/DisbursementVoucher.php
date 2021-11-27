<?php

namespace App\Http\Livewire\Cards\IncomingCards;

use App\Enums\Department;
use App\Models\Board;
use App\Models\Card;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class DisbursementVoucher extends Component
{
    public $boardId, $voucher;
    public $inputs = [];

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
        $board = $this->getBoard();

        $card = Card::find($cardId);

        if ($board->department == Department::ACCOUNTING) {
            if (!empty($this->validate())) {
                $validated = $this->validate();

                $card->disbursement_voucher_number = $validated['voucher'][$cardId];
                $card->accounting_received_date = today();
                $card->accounting_user_id = Auth::user()->id;
            }
        } elseif ($board->department == Department::TREASURY) {
            $card->treasury_received_date = today();
            $card->treasury_user_id = Auth::user()->id;
        }
        
        $card->save();

        return redirect()->route('boards.board', $board->id);
    }

    public function getBoard()
    {
        return Board::find($this->boardId);
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function mount($boardId)
    {
        $this->boardId = $boardId;
    }

    public function render()
    {
        $board = $this->getBoard();

        $incomingCards = Card::where('state', '!=', 'Canceled')->where('state', '!=', 'Approved')
            ->whereHas('boards', function ($query) use ($board) {
                $query->where('id', $board->id);
            })->when($board->department == Department::ACCOUNTING, function ($query) {
                $query->where('disbursement_voucher_number', null)
                    ->where('accounting_received_date', null);
            })->when($board->department == Department::TREASURY, function ($query) {
                $query->where('treasury_received_date', null);
            })->get();
        
        return view('livewire.cards.incoming-cards.disbursement-voucher', compact('board', 'incomingCards'));
    }
}
