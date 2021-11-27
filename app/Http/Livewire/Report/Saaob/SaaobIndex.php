<?php

namespace App\Http\Livewire\Report\Saaob;

use App\Models\AllotmentClass;
use App\Models\ChartOfAccount;
use App\Models\ResponsibilityCenter;
use Illuminate\Support\Facades\Cookie;
use Livewire\Component;

class SaaobIndex extends Component
{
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

    public function getAllotmentClasses()
    {
        return AllotmentClass::with('chartOfAccounts')->get();
    }

    public function mount()
    {
        $this->selectedYear = Cookie::has('selected-year') ? (string) Cookie::get('selected-year') : date('Y');
    }

    public function render()
    {
        $responsibilityCenter = $this->getResponsibilityCenter();
        $allotmentClasses = $responsibilityCenter
            ? $this->getAllotmentWithChartOfAccounts($responsibilityCenter)
            : collect();
        return view(
            'livewire.report.saaob.saaob-index',
            compact('allotmentClasses', 'responsibilityCenter')
        );
    }
}
