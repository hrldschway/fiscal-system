<?php

namespace App\Http\Livewire\AppropriationAdjustment;

use App\Models\AllotmentClass;
use App\Models\AppropriationAdjustment;
use App\Models\ChartOfAccount;
use App\Models\ResponsibilityCenter;
use Illuminate\Support\Facades\Cookie;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $queryString = [
        'search' => ['except' => ''],
        'responsibilityCenter' => ['except' => 'All'],
        'allotmentClass' => ['except' => 'All'],
        'chartOfAccount' => ['except' => 'All'],
    ];

    public $search;

    public $responsibilityCenter = 'All';

    public $allotmentClass = 'All';

    public $chartOfAccount = 'All';

    public $dateRange;

    public $startDate;

    public $endDate;

    public $selectedYear;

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

    public function getAppropriationAdjustments()
    {
        return AppropriationAdjustment::searchAppropriationAdjustments($this->search)
            ->when($this->responsibilityCenter != 'All', function ($query) {
                $query->where('responsibility_center_id', $this->responsibilityCenter);
            })->when($this->chartOfAccount != 'All', function ($query) {
                $query->where('chart_of_account_id', $this->chartOfAccount);
            })->when($this->allotmentClass != 'All', function ($query) {
                $query->whereHas('chartOfAccount', function ($query) {
                    $query->where('allotment_class_id', $this->allotmentClass);
                });
            })->whereBetween('date_of_entry', [$this->startDate, $this->endDate])
            ->orderByDesc('date_of_entry')->paginate();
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
        $responsibilityCenters = ResponsibilityCenter::whereHas('appropriationAdjustments')->get();
        $allotmentClasses = AllotmentClass::whereHas('chartOfAccounts')->get();
        $chartOfAccounts = ChartOfAccount::whereHas('appropriationAdjustments')->get();

        $appropriationAdjustments = $this->getAppropriationAdjustments();

        return view('livewire.appropriation-adjustment.index', compact(
            'appropriationAdjustments',
            'responsibilityCenters',
            'allotmentClasses',
            'chartOfAccounts'
        ));
    }
}
