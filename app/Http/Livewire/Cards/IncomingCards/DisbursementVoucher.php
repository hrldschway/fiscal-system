<?php

namespace App\Http\Livewire\Cards\IncomingCards;

use App\Enums\CardState;
use App\Enums\Department;
use App\Models\Board;
use App\Models\Card;
use App\Models\Creditor;
use App\Models\Employee;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use App\Traits\Historable;
use App\Traits\RunningDay;
use Livewire\WithPagination;

class DisbursementVoucher extends Component
{
    use Historable, RunningDay, WithPagination;

    protected $queryString = [
        'search' => ['except' => ''],
        'page' => ['except' => 1],
    ];

    public $boardId, $selectedCardId, $search;

    protected function getPaginatedCards()
    {
        $board = $this->getBoard();
        $cards = Card::whereIn('state', [CardState::INPROGRESS, CardState::SUSPENDED]);

        if ($board) {
            $cards = $cards->whereHas('boards', function ($query) use ($board) {
                $query->where('id', $board->id);
            })->when($board->department == Department::ACCOUNTING, function ($query) {
                $query->where('accounting_received_date', null);
            })->when($board->department == Department::TREASURY, function ($query) {
                $query->where('treasury_received_date', null);
            });
        }

        if ($this->search) {
            $cards = $cards->whereHasMorph('payeeable', [Creditor::class, Employee::class], function ($query, $type) {
                if ($type == Creditor::class) {
                    $query->where('name', 'LIKE', '%' . $this->search . '%');
                }
                if ($type == Employee::class) {
                    $query->where('first_name', 'LIKE', '%' . $this->search . '%')
                        ->orWhere('middle_name', 'LIKE', '%' . $this->search . '%')
                        ->orWhere('last_name', 'LIKE', '%' . $this->search . '%');
                }
            })->orWhere('obligation_number', 'LIKE', '%' . $this->search . '%')
                ->orWhere('remarks', 'LIKE', '%' . $this->search . '%')
                ->orWhere('amount', 'LIKE', '%' . $this->search . '%')
                ->orWhereHas('voucher', function ($query) {
                    $query->where('reference_number', 'LIKE', '%' . $this->search . '%');
                });
        }

        if (Card::where('id', $this->selectedCardId)->exists()) {
            $cards = $cards->orderByRaw('FIELD(id, ' . $this->selectedCardId . ') DESC');
        }

        $cards = $cards->orderByRaw('ISNULL(voucher_id)');

        return $cards->paginate(5);
    }

    public function getBoard()
    {
        return Board::find($this->boardId);
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function findCard($cardId)
    {
        return Card::find($cardId);
    }

    public function detachVoucher($cardId)
    {
        $card = $this->findCard($cardId);
        $card->voucher_id = null;
        $card->save();
    }

    public function acceptCard($cardId)
    {
        $board = $this->getBoard();

        $task = $board->tasks->first();

        $card = $this->findCard($cardId);

        if ($board->department == Department::ACCOUNTING) {
            $card->accounting_received_date = today();
            $card->accounting_user_id = Auth::user()->id;

            $card->save();
            $this->boardRunningDay($board, $card, "start");
            $this->taskRunningDay($task, $card, "start");
            $this->createHistories(['voucher-attached'], $board, $task, $card, null, null, $card->voucher_id);
        } elseif ($board->department == Department::TREASURY) {
            $card->treasury_received_date = today();
            $card->treasury_user_id = Auth::user()->id;

            $card->save();
            $this->boardRunningDay($board, $card, "start");
            $this->taskRunningDay($task, $card, "start");
            $this->createHistories(['voucher-attached'], $board, $task, $card, null, null, $card->voucher_id);
        }

        return redirect()->route('boards.board', $board->id);
    }

    public function mount($boardId)
    {
        $this->boardId = $boardId;
        $this->selectedCardId = request()->card;
    }

    public function render()
    {
        $board = $this->getBoard();
        $incomingCards = $this->getPaginatedCards();
        return view('livewire.cards.incoming-cards.disbursement-voucher', compact('board', 'incomingCards'));
    }
}
