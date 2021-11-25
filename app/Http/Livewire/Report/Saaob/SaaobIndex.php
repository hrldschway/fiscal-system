<?php

namespace App\Http\Livewire\Report\Saaob;

use App\Models\AllotmentClass;
use App\Models\ChartOfAccount;
use App\Models\ResponsibilityCenter;
use Livewire\Component;

class SaaobIndex extends Component
{
    public $responsibilityCenterId;

    public $allotmentClassId;

    public function getResponsibilityCenter()
    {
        $responsibilityCenter = ResponsibilityCenter::find($this->responsibilityCenterId);
        if($responsibilityCenter) $responsibilityCenter->responsibilityCenterType;
        return $responsibilityCenter;
    }

    public function getAllotmentWithChartOfAccounts(ResponsibilityCenter $responsibilityCenter)
    {
        $allotmentClasses = ChartOfAccount::withResponsibilityCenter($responsibilityCenter->id, $this->allotmentClassId)
            ->get()->groupBy('allotment_class_id');

        return $allotmentClasses;
    }

    public function getAllotmentClasses()
    {
        return AllotmentClass::with('chartOfAccounts')->get();
    }

    public function mount()
    {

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
