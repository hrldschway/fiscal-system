<?php

namespace App\Http\Livewire\Report\Saaob;

use App\Models\AllotmentClass;
use App\Models\ChartOfAccount;
use App\Models\ResponsibilityCenter;
use App\Models\ResponsibilityCenterType;
use Illuminate\Support\Facades\Cookie;
use Livewire\Component;

class SaaobIndex extends Component
{
    protected $queryString = [
        'responsibilityCenterTypeId' => ['except' => ''],
        'responsibilityCenterId' => ['except' => ''],
        'allotmentClassId' => ['except' => ''],
        'startDate' => ['except' => ''],
        'endDate' => ['except' => ''],
    ];

    public $responsibilityCenterTypeId;
    public $responsibilityCenterId;
    public $allotmentClassId;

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

    public function getResponsibilityCenterType()
    {
        return ResponsibilityCenterType::find($this->responsibilityCenterTypeId);
    }

    public function getResponsibilityCenter()
    {
        $responsibilityCenter = ResponsibilityCenter::find($this->responsibilityCenterId);
        if ($responsibilityCenter) $responsibilityCenter->responsibilityCenterType;
        return $responsibilityCenter;
    }

    public function getAllotmentWithChartOfAccounts(ResponsibilityCenter $responsibilityCenter)
    {
        $dateRange = $this->startDate && $this->endDate
            ? ['startDate' => $this->startDate, 'endDate' => $this->endDate] : [];

        $allotmentClasses = ChartOfAccount::withResponsibilityCenter(
            $responsibilityCenter->id,
            $this->allotmentClassId,
            $dateRange
        )->get()->groupBy('allotment_class_id');

        return $allotmentClasses;
    }

    public function getAllotmentClass()
    {
        return AllotmentClass::find($this->allotmentClassId);
    }

    public function getAllotmentClasses()
    {
        return AllotmentClass::with('chartOfAccounts')->get();
    }

    public function updatedResponsibilityCenterTypeId()
    {
        $this->reset(['responsibilityCenterId', 'allotmentClassId']);
    }

    public function mount()
    {
        $this->selectedYear = getSelectedYear();
        $this->startDate = $this->selectedYear . '-01-01';
        $this->endDate = $this->selectedYear . '-12-31';
    }

    public function render()
    {
        $responsibilityCenterType = $this->getResponsibilityCenterType();
        $responsibilityCenter = $this->getResponsibilityCenter();
        $allotmentClass = $this->getAllotmentClass();
        $allotmentClasses = $responsibilityCenter
            ? $this->getAllotmentWithChartOfAccounts($responsibilityCenter)
            : collect();
        return view('livewire.report.saaob.saaob-index',
            compact('allotmentClass', 'allotmentClasses', 'responsibilityCenter', 'responsibilityCenterType')
        );
    }
}
