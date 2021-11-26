<?php

namespace App\Http\Livewire\Cards;

use App\Enums\CardState;
use App\Models\AllotmentClass;
use App\Models\Card;
use App\Models\ChartOfAccount;
use App\Models\Creditor;
use App\Models\Employee;
use App\Models\ResponsibilityCenter;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $queryString = [
        'search' => ['except' => ''],
        'selectedCardState' => ['except' => 'All'],
        'responsibilityCenter' => ['except' => 'All'],
        'allotmentClass' => ['except' => 'All'],
        'chartOfAccount' => ['except' => 'All'],
        'sort'
    ];

    public $search;

    public $selectedCardState = 'All';

    public $sort = null;

    public $responsibilityCenter = 'All';

    public $allotmentClass = 'All';

    public $chartOfAccount = 'All';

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

        $responsibilityCenters = ResponsibilityCenter::whereHas('card')->get();
        $allotmentClasses = AllotmentClass::whereHas('chartOfAccounts')->get();

        $chartOfAccounts = ChartOfAccount::whereHas('cards')->get();

        $totalAmount = Card::sum('amount');

        $inProgressTotalAmount = Card::where('state', CardState::INPROGRESS)->sum('amount');
        $suspendedTotalAmount = Card::where('state', CardState::SUSPENDED)->sum('amount');
        $approvedTotalAmount = Card::where('state', CardState::APPROVED)->sum('amount');

        $cards = Card::when($this->search, function ($query) {
                $query->whereHasMorph('payeeable', [Creditor::class, Employee::class], function ($query, $type) {
                    if ($type == Creditor::class) {
                        $query->where('name', 'LIKE', '%' . $this->search . '%')
                            ->orWhere('obligation_number', 'LIKE', '%' . $this->search . '%');
                    }

                    if ($type == Employee::class) {
                        $query->where('first_name', 'LIKE', '%' . $this->search . '%')
                            ->orWhere('last_name', 'LIKE', '%' . $this->search . '%')
                            ->orWhere('middle_name', 'LIKE', '%' . $this->search . '%')
                            ->orWhere('obligation_number', 'LIKE', '%' . $this->search . '%');
                    }
                });
            })->when($this->allotmentClass != 'All', function($query) {
                $query->whereHas('chartOfAccount', function($query){
                    $query->where('allotment_class_id', $this->allotmentClass);
                });
            })->when($this->selectedCardState != 'All', function ($query) {
                $query->where('state', $this->selectedCardState);
            })->when($this->sort != null, function ($query) {
                $query->orderBy('created_at', $this->sort);
            })->when($this->responsibilityCenter != 'All', function($query) {
                $query->where('responsibility_center_id', $this->responsibilityCenter);
            })->when($this->chartOfAccount != 'All', function($query) {
                $query->where('chart_of_account_id', $this->chartOfAccount);
            })->paginate();

        return view('livewire.cards.index', compact('cards', 'totalAmount', 'inProgressTotalAmount', 
        'suspendedTotalAmount', 'approvedTotalAmount', 'responsibilityCenters', 'chartOfAccounts', 'allotmentClasses'));
    }
}
