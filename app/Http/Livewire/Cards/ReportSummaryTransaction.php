<?php

namespace App\Http\Livewire\Cards;

use App\Models\Card;
use App\Models\Creditor;
use App\Models\Employee;
use Livewire\Component;
use Livewire\WithPagination;

class ReportSummaryTransaction extends Component
{
    use WithPagination;

    protected $queryString = [
        'search' => ['except' => '']
    ];

    public $search;

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $cards = Card::when($this->search, function ($query) {
                $query->whereHasMorph('payeeable', [Creditor::class, Employee::class], function ($query, $type) {
                    if ($type == Creditor::class) {
                        $query->where('name', 'LIKE', '%' . $this->search . '%')
                            ->orWhere('obligation_number', 'LIKE', '%' . $this->search . '%')
                            ->orWhere('remarks', 'LIKE', '%' . $this->search . '%')
                            ->orWhere('amount', 'LIKE', '%' . $this->search . '%');
                    }
                    if ($type == Employee::class) {
                        $query->where('first_name', 'LIKE', '%' . $this->search . '%')
                        ->orWhere('middle_name', 'LIKE', '%' . $this->search . '%')
                        ->orWhere('last_name', 'LIKE', '%' . $this->search . '%')
                            ->orWhere('obligation_number', 'LIKE', '%' . $this->search . '%')
                            ->orWhere('remarks', 'LIKE', '%' . $this->search . '%')
                            ->orWhere('amount', 'LIKE', '%' . $this->search . '%');
                    }
                });
        })->paginate();

        return view('livewire.cards.report-summary-transaction', compact('cards'));
    }
}
