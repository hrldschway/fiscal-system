<?php

namespace App\Http\Livewire\Cards;

use App\Enums\CardState;
use App\Models\Card;
use App\Models\ChecklistTask;
use App\Models\Creditor;
use App\Models\Employee;
use Livewire\Component;

class PublicSearch extends Component
{
    public $searchQuery;

    public $totalChecklist = 0;

    protected $updatesQueryString = [
        'search' => ['except' => '']
    ];

    public function getCards()
    {
        $cards = Card::where('state', '!=', CardState::CANCELED);

        if ($this->searchQuery) {
            $cards = $cards->whereHasMorph('payeeable', [Creditor::class, Employee::class], function ($query, $type) {
                if ($type == Creditor::class) {
                    $query->where('name', 'LIKE', '%' . $this->searchQuery . '%')
                        ->orWhere('obligation_number', 'LIKE', '%' . $this->searchQuery . '%');
                }

                if ($type == Employee::class) {
                    $query->where('first_name', 'LIKE', '%' . $this->searchQuery . '%')
                        ->orWhere('last_name', 'LIKE', '%' . $this->searchQuery . '%')
                        ->orWhere('middle_name', 'LIKE', '%' . $this->searchQuery . '%')
                        ->orWhere('obligation_number', 'LIKE', '%' . $this->searchQuery . '%');
                }
            });
        }

        return $cards->paginate();
    }

    public function mount()
    {
        $this->totalChecklist = ChecklistTask::count();
    }

    public function render()
    {
        $cards = $this->searchQuery ? $this->getCards() : collect();

        return view('livewire.cards.public-search', compact('cards'));
    }
}
