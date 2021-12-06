<?php

namespace App\Http\Livewire\Cards;

use App\Models\Card;
use App\Models\Creditor;
use App\Models\Employee;
use Illuminate\Support\Facades\Cookie;
use Livewire\Component;
use Livewire\WithPagination;

class ReportSummaryTransaction extends Component
{
    use WithPagination;

    protected $queryString = [
        'search' => ['except' => ''],
        'isPaid' => ['except' => 'All']
    ];

    public $search;

    public $dateRange;

    public $startDate;

    public $endDate;

    public $selectedYear;

    public $isPaid = 'All';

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

    public function getCards()
    {
        return Card::when($this->search, function ($query) {
            $query->whereHasMorph('payeeable', [Creditor::class, Employee::class], function ($query, $type) {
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
        })->whereDate('created_at', '>=', $this->startDate)
        ->whereDate('created_at', '<=', $this->endDate)
        ->when($this->isPaid == 'paid', function ($query) {
            $query->whereHas('modeOfPayments');
        })->when($this->isPaid == 'unpaid', function ($query) {
            $query->whereDoesntHave('modeOfPayments');
        })->paginate();
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function mount()
    {
        $this->selectedYear = Cookie::has('selected-year')
            ? (string) Cookie::get('selected-year') : date('Y');
        $this->startDate = $this->selectedYear . '-01-01';
        $this->endDate = $this->selectedYear . '-12-31';
    }

    public function render()
    {
        $cards = $this->getCards();

        $totalAmount = Card::whereDate('created_at', '>=', $this->startDate)
            ->whereDate('created_at', '<=', $this->endDate)->sum('amount');

        $totalPaid = Card::whereHas('modeOfPayment')
            ->whereDate('created_at', '>=', $this->startDate)
            ->whereDate('created_at', '<=', $this->endDate)->sum('amount');

        $totalUnpaid = Card::whereDoesntHave('modeOfPayment')
            ->whereDate('created_at', '>=', $this->startDate)
            ->whereDate('created_at', '<=', $this->endDate)->sum('amount');

        return view('livewire.cards.report-summary-transaction', compact('cards', 'totalPaid', 'totalUnpaid', 'totalAmount'));
    }
}
