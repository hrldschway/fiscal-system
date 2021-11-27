<?php

namespace App\Http\Livewire\Report;

use App\Models\ChartOfAccount;
use App\Models\ResponsibilityCenter;
use Illuminate\Support\Facades\Cookie;
use Livewire\Component;

class SummaryOfAllotmentReleases extends Component
{
    public $responsibilityCenterId;

    public $allotmentClassId;

    public $chartOfAccountId;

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

    public function getAllotmentWithChartOfAccounts()
    {
        $allotmentClasses = ChartOfAccount::when($this->allotmentClassId, function ($query) {
            $query->where('allotment_class_id', $this->allotmentClassId);
        })->where(function($query) {
            return $query->whereHas('allotmentReleaseOrderItems', function ($query) {
                $query->whereHas('allotmentReleaseOrder', function ($query) {
                    $query->where('responsibility_center_id', $this->responsibilityCenterId)
                        ->when($this->startDate && $this->endDate, function ($query) {
                            $query->whereBetween('date_of_issue', [$this->startDate, $this->endDate]);
                        });
                });
            });
        })->get()->groupBy('allotment_class_id');

        return $allotmentClasses;
    }

    public function updatedStartDate()
    {
        dump($this->startDate);
    }

    public function mount()
    {
        $this->selectedYear = Cookie::has('selected-year') ? (string) Cookie::get('selected-year') : date('Y');
        $this->startDate = $this->selectedYear . '-01-01';
        $this->endDate = $this->selectedYear . '-12-31';
    }

    public function render()
    {
        $responsibilityCenter = $this->getResponsibilityCenter();
        $allotmentClasses = $responsibilityCenter
            ? $this->getAllotmentWithChartOfAccounts($responsibilityCenter)
            : collect();
        return view(
            'livewire.report.summary-of-allotment-releases',
            compact('responsibilityCenter', 'allotmentClasses')
        );
    }
}
