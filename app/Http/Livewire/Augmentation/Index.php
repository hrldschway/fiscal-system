<?php

namespace App\Http\Livewire\Augmentation;

use App\Models\AllotmentClass;
use App\Models\Augmentation;
use App\Models\ResponsibilityCenter;
use App\Models\ResponsibilityCenterType;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $queryString = [
        'search' => ['except' => ''],
        'responsibilityCenter' => ['except' => 'All'],
        'allotmentClass' => ['except' => 'All'],
    ];

    public $search;

    public $responsibilityCenter = 'All';

    public $allotmentClass = 'All';

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function render()
    {  
        $sourceIds = Augmentation::whereHas('sourceResponsibilityCenter')->pluck('id');
        $responsibilityCenters = ResponsibilityCenter::whereIn('id', $sourceIds)->get();
        $allotmentClasses = AllotmentClass::whereHas('chartOfAccounts')->get();

        $augmentations = Augmentation::searchAugmentations($this->search)
                ->when($this->responsibilityCenter != 'All', function ($query) {
                    $query->where('source_responsibility_center_id', $this->responsibilityCenter);
                })
                ->when($this->allotmentClass != 'All', function ($query) {
                    $query->whereHas('sourceChartOfAccount', function ($query) {
                        $query->where('allotment_class_id', $this->allotmentClass);
                    });
                })->latest()->paginate();

        return view('livewire.augmentation.index', compact('augmentations', 'responsibilityCenters',
            'allotmentClasses'));
    }
}
