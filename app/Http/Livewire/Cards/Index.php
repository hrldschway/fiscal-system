<?php

namespace App\Http\Livewire\Cards;

use App\Enums\CardState;
use App\Models\Card;
use App\Models\Creditor;
use App\Models\Employee;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $queryString = [
        'search' => ['except' => ''],
        'selectedCardState' => ['except' => 'All'],
        'sort'
    ];

    public $search;

    public $selectedCardState = 'All';

    public $sort = null;

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updateCardState($cardState)
    {
        $this->selectedCardState = $cardState;
    }

    public function updateSort($sort)
    {
        $this->sort = $sort;
    }

    public function render()
    {
        $cardStates = CardState::getValues();

        $cards = Card::when($this->search, function ($query) {
                $query->whereHasMorph('payeeable', [Creditor::class, Employee::class], function ($query) {
                    $query->where('name', 'LIKE', '%' . $this->search . '%')
                        ->orWhere('obligation_number', 'LIKE', '%' . $this->search . '%');
                });
            })->when($this->selectedCardState != 'All', function ($query) {
                $query->where('state', $this->selectedCardState);
            })->when($this->sort != null, function ($query) {
                $query->orderBy('created_at', $this->sort);
            })->paginate();

        return view('livewire.cards.index', compact('cards'));
    }
}
