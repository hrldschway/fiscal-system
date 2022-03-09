<?php

namespace App\Http\Livewire\Reports\AllotmentRelease;

use App\Models\AllotmentClass;
use App\Models\ResponsibilityCenter;
use Illuminate\Support\Facades\Cookie;
use Livewire\Component;
use Livewire\WithPagination;

class SummaryIndex extends Component
{
    use WithPagination;

    protected $queryString = [
        'selectedResponsibilityCenterId' => ['except' => ''],
        'allotmentClassId' => ['except' => ''],
        'startDate' => ['except' => ''],
        'endDate' => ['except' => '']
    ];

    public $selectedResponsibilityCenterId;

    public $allotmentClassId;

    public $responsibilityCenterText;
    
    public $dateRange;

    public $startDate;

    public $endDate;

    public $selectedYear;

    protected function setDateRange()
    {
        $this->dispatchBrowserEvent('set-date-range');
    }

    protected function getDateRange()
    {
        $startDate = trim(strtok($this->dateRange, '-'));
        $this->startDate = date('Y-m-d', strtotime($startDate));
        $endDate = trim(substr(strrchr($this->dateRange, "-"), 1));
        $this->endDate = date('Y-m-d', strtotime($endDate));
    }

    protected function getSelectedResponsibilityCenter()
    {
        return ResponsibilityCenter::find($this->selectedResponsibilityCenterId);
    }

    protected function getSelectedResponsibilityCenterText()
    {
        $responsibilityCenter = $this->getSelectedResponsibilityCenter();
        $this->responsibilityCenterText = $responsibilityCenter ? $responsibilityCenter->code 
            . ' - (' . $responsibilityCenter->title . ')' : 'All';
    }

    protected function getResponsibilityCenters()
    {
        $selectedResponsibilityCenterId = $this->selectedResponsibilityCenterId != 'all'
            ? $this->selectedResponsibilityCenterId : null;

        $responsibilityCenters = ResponsibilityCenter::query();
        if ($selectedResponsibilityCenterId) {
            $responsibilityCenters = $responsibilityCenters->where('id', $selectedResponsibilityCenterId);
        } else {
            $responsibilityCenters = $responsibilityCenters->orderBy('code');
        }
        $responsibilityCenters = $responsibilityCenters->paginate(5);
        return $responsibilityCenters;
    }

    protected function getSelectedAllotmentClass()
    {
        return AllotmentClass::find($this->allotmentClassId);
    }

    public function mount()
    {
        $this->selectedResponsibilityCenterId = request()->selectedResponsibilityCenterId ?? 'all';
        $this->allotmentClassId = request()->allotmentClassId ?? 'all';
        $this->selectedYear = Cookie::has('selected-year') ? (string) Cookie::get('selected-year') : date('Y');
        $this->startDate = $this->selectedYear . '-01-01';
        $this->endDate = $this->selectedYear . '-12-31';
    }

    public function render()
    {
        $selectedResponsibilityCenter = $this->getSelectedResponsibilityCenter();
        $responsibilityCenters = $this->getResponsibilityCenters();
        $this->getSelectedResponsibilityCenterText();
        $selectedAllotmentClass = $this->getSelectedAllotmentClass();
        return view('livewire.reports.allotment-release.summary-index', compact('selectedAllotmentClass', 'selectedResponsibilityCenter', 'responsibilityCenters'));
    }
}
