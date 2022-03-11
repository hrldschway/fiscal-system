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
        'responsibilityCenterId' => ['except' => 'All'],
        'allotmentClassId' => ['except' => 'All'],
        'chartOfAccountId' => ['except' => 'All'],
    ];

    public $search;

    public $responsibilityCenterId = 'All';

    public $allotmentClassId = 'All';

    public $chartOfAccountId = 'All';

    public $dateRange;

    public $startDate;

    public $endDate;

    public $selectedYear;

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedResponsibilityCenterId()
    {
        $this->resetPage();
    }

    public function updatedAllotmentClassId()
    {
        $this->resetPage();
    }

    public function updatedChartOfAccountId()
    {
        $this->resetPage();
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

    public function getAppropriationAdjustments()
    {
        $appropriationAdjustments = AppropriationAdjustment::query();
    
        if ($this->search) {
            $appropriationAdjustments->where(function ($query) {
                $query->whereHas('appropriationSource', function ($query) {
                    $query->where('title', 'LIKE', '%' . $this->search . '%');
                })->orWhereHas('chartOfAccount', function ($query) {
                    $query->where('code', 'LIKE', '%' . $this->search . '%');
                    $query->orWhere('name', 'LIKE', '%' . $this->search . '%');
                });
            });
        }

        if($this->responsibilityCenterId != 'All') {
            $appropriationAdjustments->where('responsibility_center_id', $this->responsibilityCenterId);
        }

        if ($this->chartOfAccountId != 'All') {
            $appropriationAdjustments->where('chart_of_account_id', $this->chartOfAccountId);
        }

        if ($this->allotmentClassId != 'All') {
            $appropriationAdjustments->where(function ($query) {
                $query->whereHas('chartOfAccount', function ($query) {
                    $query->where('allotment_class_id', $this->allotmentClassId);
                });
            });
        }
        
        return $appropriationAdjustments->whereBetween('date_of_entry', [$this->startDate, $this->endDate])
            ->orderByDesc('date_of_entry')->orderByDesc('id')->paginate();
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
