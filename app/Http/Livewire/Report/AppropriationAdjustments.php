<?php

namespace App\Http\Livewire\Report;

use App\Models\AllotmentClass;
use App\Models\AppropriationAdjustment;
use App\Models\ChartOfAccount;
use App\Models\ResponsibilityCenter;
use Illuminate\Support\Facades\Cookie;
use Livewire\Component;
use Livewire\WithPagination;

class AppropriationAdjustments extends Component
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

    public function getResponsibilityCenter()
    {
        $responsibilityCenter = ResponsibilityCenter::find($this->responsibilityCenterId);
        if ($responsibilityCenter) $responsibilityCenter->responsibilityCenterType;
        return $responsibilityCenter;
    }

    public function getAppropriationAdjustments()
    {
        return AppropriationAdjustment::when($this->responsibilityCenterId != 'All', function ($query) {
                $query->where('responsibility_center_id', $this->responsibilityCenterId);
            })->when($this->chartOfAccountId != 'All', function ($query) {
                $query->where('chart_of_account_id', $this->chartOfAccountId);
            })->when($this->allotmentClassId != 'All', function ($query) {
                $query->whereHas('chartOfAccount', function ($query) {
                    $query->where('allotment_class_id', $this->allotmentClassId);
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

        $responsibilityCenter = $this->getResponsibilityCenter();
        $appropriationAdjustments = $this->getAppropriationAdjustments($responsibilityCenter);

        return view('livewire.report.appropriation-adjustments', compact(
            'responsibilityCenters', 'allotmentClasses', 'chartOfAccounts', 'responsibilityCenter', 'appropriationAdjustments'
        ));
    }
}
