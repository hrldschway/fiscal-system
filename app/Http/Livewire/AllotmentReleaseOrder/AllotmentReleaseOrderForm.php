<?php

namespace App\Http\Livewire\AllotmentReleaseOrder;

use App\Enums\AppropriationSourceType;
use App\Models\FunctionProgramProject;
use App\Models\ResponsibilityCenter;
use Livewire\Component;

class AllotmentReleaseOrderForm extends Component
{
    public function getFunctionProgramProjects()
    {
        return FunctionProgramProject::all();
    }

    public function getResponsibilityCenters()
    {
        return ResponsibilityCenter::all();
    }

    public function getAppropriationSourceTypes()
    {
        return AppropriationSourceType::getValues();
    }

    public function render()
    {
        $functionProgramProjects = $this->getFunctionProgramProjects();
        $responsibilityCenters = $this->getResponsibilityCenters();
        $appropriationSourceTypes = $this->getAppropriationSourceTypes();
        return view(
            'livewire.allotment-release-order.allotment-release-order-form',
            compact('functionProgramProjects', 'responsibilityCenters', 'appropriationSourceTypes')
        );
    }
}
