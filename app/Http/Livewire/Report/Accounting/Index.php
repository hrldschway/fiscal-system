<?php

namespace App\Http\Livewire\Report\Accounting;

use App\Enums\AroState;
use App\Enums\CardState;
use App\Enums\Department;
use App\Models\Card;
use App\Models\FundAccount;
use Illuminate\Support\Facades\Cookie;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $queryString = [
        'search' => ['except' => ''],
        'selectedFundAccount' => ['except' => 'All'],
        'selectedState' => ['All'],
        'startDate' => ['except' => ''],
        'endDate' => ['except' => '']
    ];

    public $search;

    public $dateRange, $startDate, $endDate, $selectedYear;

    public $selectedFundAccount = 'All';

    public $selectedState = 'All';

    public $cardStates;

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

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedSelectedState()
    {
        $this->resetPage();
    }

    public function mount()
    {
        $this->cardStates = CardState::getValues();

        $this->selectedYear = Cookie::has('selected-year') ? (string) Cookie::get('selected-year') : date('Y');
        $this->startDate = $this->selectedYear . '-01-01';
        $this->endDate = $this->selectedYear . '-12-31';
    }

    public function render()
    {
        $dateRange = $this->startDate && $this->endDate
            ? ['startDate' => $this->startDate, 'endDate' => $this->endDate] : [];

        $cards = Card::whereHas('boards', function ($query) {
                        $query->where('department', '!=', Department::BUDGET);
                    })
                    ->where('accounting_received_date', '!=', null)
                    ->when($this->search, function ($query) {
                        $query->where(function ($query) {
                            $query->where('obligation_number', 'LIKE', '%' . $this->search . '%')
                                ->orWhereHas('voucher', function ($query) {
                                    $query->where('reference_number', 'LIKE', '%' . $this->search . '%');
                                });
                        });
                     })
                    ->when(!empty($dateRange) && $dateRange['startDate'] && $dateRange['endDate'], function ($query) use ($dateRange) {
                        $query->whereDate('created_at', '>=', $dateRange['startDate'])
                        ->whereDate('created_at', '<=', $dateRange['endDate']);
                    })
                    ->when($this->selectedFundAccount != 'All', function ($query) {
                        $query->whereHas('chartOfAccount', function ($query) {
                            $query->whereHas('allotmentReleaseOrderItems', function ($query) {
                                $query->where('state', AroState::APPROVED)
                                    ->whereHas('allotmentReleaseOrder', function ($query) {
                                        $query->where('fund_account_id', $this->selectedFundAccount);
                        });
                    });
                });
            })->when($this->selectedState != 'All', function ($query) {
                $query->where('state', $this->selectedState);
        })->get()->paginate();

        $fundAccounts = FundAccount::all();

        return view('livewire.report.accounting.index', compact('cards', 'fundAccounts'));
    }
}
