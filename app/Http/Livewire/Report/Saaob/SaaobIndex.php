<?php

namespace App\Http\Livewire\Report\Saaob;

use App\Models\AllotmentClass;
use App\Models\ResponsibilityCenter;
use Livewire\Component;

class SaaobIndex extends Component
{
    public $responsibilityCenterId;

    public function getResponsibilityCenter()
    {
        $responsibilityCenter = ResponsibilityCenter::find($this->responsibilityCenterId);
        if($responsibilityCenter) $responsibilityCenter->responsibilityCenterType;
        return $responsibilityCenter;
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

        $allotmentClasses = $this->getAllotmentClasses();

        return view(
            'livewire.report.saaob.saaob-index',
            compact('allotmentClasses', 'responsibilityCenter')
        );
    }
}
