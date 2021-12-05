<?php

namespace App\Http\Livewire\Cards;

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

    public function mount()
    {
        $this->totalChecklist = ChecklistTask::count();
        
        $this->searchQuery = request()->query('searchQuery', $this->searchQuery);
    }

    public function render()
    {
        $cards = [];

        if (!empty($this->searchQuery)) {
            $cards = Card::where(function ($query) {
                $query->where('amount', $this->searchQuery)
                    ->orWhereHasMorph(
                        'payeeable',
                        [Creditor::class, Employee::class],
                        function ($query, $type) {
                            if ($type == Creditor::class) {
                                $query->where('name', 'LIKE', '%' . $this->searchQuery . '%');
                            }
    
                            if ($type == Employee::class) {
                                $query->where('first_name', 'LIKE', '%' . $this->searchQuery . '%')
                                ->orWhere('last_name', 'LIKE', '%' . $this->searchQuery . '%')
                                ->orWhere('middle_name', 'LIKE', '%' . $this->searchQuery . '%');
                            }
                        }
                    )->orWhere('obligation_number', 'LIKE', '%' . $this->searchQuery . '%');
            })
            ->get();
        }

        return view('livewire.cards.public-search', ['cards' => $cards]);
    }
}
