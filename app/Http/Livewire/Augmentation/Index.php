<?php

namespace App\Http\Livewire\Augmentation;

use App\Models\AllotmentClass;
use App\Models\Augmentation;
use App\Models\ResponsibilityCenter;
use Illuminate\Support\Facades\Cookie;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $queryString = [
        'search' => ['except' => ''],
        'responsibilityCenter' => ['except' => 'All'],
        'allotmentClass' => ['except' => 'All'],
        'startDate' => ['except' => ''],
        'endDate' => ['except' => '']
    ];

    public $search;

    public $responsibilityCenter = 'All';

    public $allotmentClass = 'All';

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

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function mount()
    {
        $this->selectedYear = Cookie::has('selected-year')
            ? (string) Cookie::get('selected-year') : date('Y');
        $this->startDate = $this->selectedYear . '-01-01';
        $this->endDate = $this->selectedYear . '-12-31';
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
            })
            ->whereBetween('date_entry', [$this->startDate, $this->endDate])
            ->latest()->paginate();

        return view('livewire.augmentation.index', compact(
            'augmentations',
            'responsibilityCenters',
            'allotmentClasses'
        ));
    }
}
