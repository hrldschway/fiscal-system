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

    public $hasPrintableResponsibilityCenter = false;

    public $search;

    public $selectedCardState = 'All';

    public $sort = null;

    public $responsibilityCenter = 'All';

    public $allotmentClass = 'All';

    public $chartOfAccount = 'All';

    public $dateRange, $startDate, $endDate, $selectedYear;

    protected function checkIfPrintable()
    {
        $responsibilityCenter = ResponsibilityCenter::find($this->responsibilityCenter);
        $dateRange = $this->startDate && $this->endDate
            ? ['startDate' => $this->startDate, 'endDate' => $this->endDate] : [];

        $cards = Card::query();

        if ($this->search) {
            $cards = $cards->whereHasMorph('payeeable', [Creditor::class, Employee::class], function ($query, $type) {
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
        }

        if ($this->allotmentClass != 'All') {
            $cards = $cards->whereHas('cardItems', function ($query) {
                $query->whereHas('chartOfAccount', function ($query) {
                    $query->where('allotment_class_id', $this->allotmentClass);
                });
            });
        }

        if ($this->selectedCardState != 'All') {
            $cards = $cards->where('state', $this->selectedCardState);
        }

        if ($this->sort != null) {
            $cards = $cards->orderBy('created_at', $this->sort);
        }

        if ($this->responsibilityCenter != 'All') {
            $cards = $cards->where('responsibility_center_id', $this->responsibilityCenter);
        }

        if ($this->chartOfAccount != 'All') {
            $cards = $cards->whereHas('cardItems', function ($query) {
                $query->where('chart_of_account_id', $this->chartOfAccount);
            });
        }

        if (!empty($dateRange) && $dateRange['startDate'] && $dateRange['endDate']) {
            $cards = $cards->whereDate('created_at', '>=', $dateRange['startDate'])
                ->whereDate('created_at', '<=', $dateRange['endDate']);
        }

        $this->hasPrintableResponsibilityCenter = $responsibilityCenter && $cards->exists();
    }

    public function setDateRange()
    {
        $this->dispatchBrowserEvent('set-date-range');
    }

    public function getDateRange()
    {
        $startDate = trim(strtok($this->dateRange, '-'));
        $this->startDate = date('Y-m-d', strtotime($startDate));
        $endDate = trim(substr(strrchr($this->dateRange, "-"), 1));
        $this->endDate = date('Y-m-d', strtotime($endDate));
    }

    public function updated()
    {
        $this->resetPage();
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updateCardState($cardState)
    {
        $this->selectedCardState = $cardState;
        $this->resetPage();
    }

    public function updateSort($sort)
    {
        $this->sort = $sort;
        $this->resetPage();
    }

    protected function getCardQuery()
    {
        $dateRange = $this->startDate && $this->endDate
            ? ['startDate' => $this->startDate, 'endDate' => $this->endDate] : [];

        $cards = Card::query();

        if ($this->search) {
            $cards = $cards->whereHasMorph('payeeable', [Creditor::class, Employee::class], function ($query, $type) {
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
        }

        if ($this->allotmentClass != 'All') {
            $cards = $cards->whereHas('cardItems', function ($query) {
                $query->whereHas('chartOfAccount', function ($query) {
                    $query->where('allotment_class_id', $this->allotmentClass);
                });
            });
        }

        if ($this->selectedCardState != 'All') {
            $cards = $cards->where('state', $this->selectedCardState);
        }

        if ($this->sort != null) {
            $cards = $cards->orderBy('created_at', $this->sort);
        }

        if ($this->responsibilityCenter != 'All') {
            $cards = $cards->where('responsibility_center_id', $this->responsibilityCenter);
        }

        if ($this->chartOfAccount != 'All') {
            $cards = $cards->whereHas('cardItems', function ($query) {
                $query->whereHas('chartOfAccount', function ($query) {
                    $query->where('chart_of_account_id', $this->chartOfAccount);
                });
            });
        }

        if (!empty($dateRange) && $dateRange['startDate'] && $dateRange['endDate']) {
            $cards = $cards->whereDate('created_at', '>=', $dateRange['startDate'])
                ->whereDate('created_at', '<=', $dateRange['endDate']);
        }

        return $cards;
    }

    protected function getPaginatedCards()
    {
        $cards = $this->getCardQuery();
        return $cards->paginate();
    }

    protected function getCardTotalAmount()
    {
        $cards = $this->getCardQuery();
        return $cards->sum('amount');
    }

    protected function getInProgressCardTotalAmount()
    {
        $cards = $this->getCardQuery();
        return $cards->where('state', CardState::INPROGRESS)->sum('amount');
    }

    protected function getSuspendedCardTotalAmount()
    {
        $cards = $this->getCardQuery();
        return $cards->where('state', CardState::SUSPENDED)->sum('amount');
    }

    protected function getApprovedTotalAmount()
    {
        $cards = $this->getCardQuery();
        return $cards->where('state', CardState::APPROVED)->sum('amount');
    }

    public function getCardAmount(Card $card)
    {
        $cardItems = $card->cardItems();
        if (AllotmentClass::find($this->allotmentClass)) {
            $cardItems = $cardItems->whereHas('chartOfAccount', function ($query) {
                $query->where('allotment_class_id', $this->allotmentClass);
            });
        }

        if (ChartOfAccount::find($this->chartOfAccount)) {
            $cardItems = $cardItems->whereHas('chartOfAccount', function ($query) {
                $query->where('chart_of_account_id', $this->chartOfAccount);
            });
        }
        return $cardItems->sum('amount');
    }

    public function mount($selectedCardState = null)
    {
        $this->selectedYear = getSelectedYear();
        $this->startDate = $this->selectedYear . '-01-01';
        $this->endDate = $this->selectedYear . '-12-31';

        if ($selectedCardState) {
            $this->selectedCardState = $selectedCardState;
        }
    }

    public function render()
    {
        $cards = $this->getPaginatedCards();
        $totalAmount = $this->getCardTotalAmount();
        $inProgressTotalAmount = $this->getInProgressCardTotalAmount();
        $suspendedTotalAmount = $this->getSuspendedCardTotalAmount();
        $approvedTotalAmount = $this->getApprovedTotalAmount();
        $cardStates = CardState::getValues();
        $allotmentClasses = AllotmentClass::whereHas('chartOfAccounts')->get();
        $this->checkIfPrintable();

        return view('livewire.cards.index', compact(
            'cards',
            'totalAmount',
            'inProgressTotalAmount',
            'suspendedTotalAmount',
            'approvedTotalAmount',
            'allotmentClasses'
        ));
    }
}
