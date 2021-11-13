<?php

namespace App\Http\Livewire\ResponsibilityCenterType;

use App\Models\ResponsibilityCenter;
use Livewire\Component;
use Livewire\WithPagination;

class Show extends Component
{
    use WithPagination;

    public $responsibilityCenterTypeId;

    public $search;

    public function mount($responsibilityCenterTypeId)
    {
        $this->responsibilityCenterTypeId;
    }

    public function render()
    {
        $responsibilityCenters = ResponsibilityCenter::where('responsibility_center_type_id', $this->responsibilityCenterTypeId)
            ->when($this->search, function ($query) {
                $query->searchResponsibilityCenters($this->search);
            })->latest()
            ->paginate();

        return view('livewire.responsibility-center-type.show', compact('responsibilityCenters'));
    }
}
