<?php

namespace App\Http\Livewire\Report\Saaob;

use App\Models\AllotmentClass;
use App\Models\ResponsibilityCenterType;
use Livewire\Component;

class SaaobIndex extends Component
{
    public function getResponsibilityCenterTypes()
    {
        return ResponsibilityCenterType::with('responsibilityCenters')->get();
    }

    public function getAllotmentClasses()
    {
        return AllotmentClass::with('chartOfAccounts')->get();
    }

    public function render()
    {
        $responsibilityCenterTypes = $this->getResponsibilityCenterTypes();

        $allotmentClasses = $this->getAllotmentClasses();

        return view(
            'livewire.report.saaob.saaob-index',
            compact('allotmentClasses', 'responsibilityCenterTypes')
        );
    }
}
