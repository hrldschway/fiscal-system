<?php

namespace App\Http\Livewire\Reports\AllotmentRelease;

use App\Models\AllotmentClass;
use App\Models\ChartOfAccount;
use Livewire\Component;

class ChartOfAccountIndex extends Component
{
    public $responsibilityCenterId, $allotmentClassId, $startDate, $endDate;

    public function getAllotmentClass()
    {
        return AllotmentClass::find($this->allotmentClassId);
    }

    public function getChartOfAccounts()
    {
        $chartOfAccounts = ChartOfAccount::where('allotment_class_id', $this->allotmentClassId)
            ->whereHas('allotmentReleaseOrderItems', function ($query) {
                $query->whereHas('allotmentReleaseOrder', function ($query) {
                    $query->where('responsibility_center_id', $this->responsibilityCenterId)
                        ->when($this->startDate && $this->endDate, function ($query) {
                            $query->whereBetween('date_of_issue', [$this->startDate, $this->endDate]);
                        });
                });
            })->get();
        return $chartOfAccounts;
    }

    public function getChartOfAccountAllotmentReleaseOrderItems(ChartOfAccount $chartOfAccount)
    {
        return $chartOfAccount->allotmentReleaseOrderItems()
            ->whereHas('allotmentReleaseOrder', function ($query) {
                $query->where('responsibility_center_id', $this->responsibilityCenterId)
                    ->whereBetween('date_of_issue', [$this->startDate, $this->endDate]);
            })->get();
    }

    public function mount($responsibilityCenterId, $allotmentClassId, $startDate, $endDate)
    {
        $this->responsibilityCenterId = $responsibilityCenterId;
        $this->allotmentClassId = $allotmentClassId;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function render()
    {
        $allotmentClass = $this->getAllotmentClass();
        $chartOfAccounts = $this->getChartOfAccounts();
        return view('livewire.reports.allotment-release.chart-of-account-index', compact('allotmentClass', 'chartOfAccounts'));
    }
}
