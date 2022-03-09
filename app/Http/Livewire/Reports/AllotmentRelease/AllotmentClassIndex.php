<?php

namespace App\Http\Livewire\Reports\AllotmentRelease;

use App\Models\AllotmentClass;
use Livewire\Component;
use Livewire\WithPagination;

class AllotmentClassIndex extends Component
{
    use WithPagination;

    public $responsibilityCenterId;

    public $allotmentClassId;

    public $startDate;

    public $endDate;

    public function getAllotmentClasses()
    {
        $selectedAllotmentClass = $this->allotmentClassId != 'all'
            ? $this->allotmentClassId : null;

        $allotmentClasses = AllotmentClass::query();
        $allotmentClasses = $allotmentClasses->whereHas('chartOfAccounts', function ($query) {
            $query->whereHas('allotmentReleaseOrderItems', function ($query) {
                $query->whereHas('allotmentReleaseOrder', function ($query) {
                    $query->where('responsibility_center_id', $this->responsibilityCenterId)
                        ->when($this->startDate && $this->endDate, function ($query) {
                            $query->whereBetween('date_of_issue', [$this->startDate, $this->endDate]);
                        });
                });
            });
        });

        if ($selectedAllotmentClass) {
            $allotmentClasses = $allotmentClasses->where('id', $selectedAllotmentClass);
        } else {
            $allotmentClasses = $allotmentClasses->orderBy('class');
        }

        $allotmentClasses = $allotmentClasses->paginate(5);
        return $allotmentClasses;
    }

    public function mount($responsibilityCenterId, $startDate, $endDate, $allotmentClassId)
    {
        $this->responsibilityCenterId = $responsibilityCenterId;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->allotmentClassId = $allotmentClassId;
    }

    public function render()
    {
        $allotmentClasses = $this->getAllotmentClasses();
        return view('livewire.reports.allotment-release.allotment-class-index', compact('allotmentClasses'));
    }
}
