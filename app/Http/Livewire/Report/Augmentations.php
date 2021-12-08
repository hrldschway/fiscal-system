<?php

namespace App\Http\Livewire\Report;

use App\Models\AllotmentClass;
use App\Models\Augmentation;
use App\Models\ResponsibilityCenter;
use Illuminate\Support\Facades\Cookie;
use Livewire\Component;
use Livewire\WithPagination;

class Augmentations extends Component
{
    use WithPagination;

    protected $queryString = [
        'search' => ['except' => ''],
        'responsibilityCenterId' => ['except' => 'All'],
        'allotmentClassId' => ['except' => 'All'],
        'startDate' => ['except' => ''],
        'endDate' => ['except' => '']
    ];

    public $search;

    public $responsibilityCenterId = 'All';

    public $allotmentClassId = 'All';

    public $dateRange;

    public $startDate;

    public $endDate;

    public $selectedYear;

    public $isPrintable = false;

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

    public function getResponsibilityCenter()
    {
        $responsibilityCenter = ResponsibilityCenter::find($this->responsibilityCenterId);
        if ($responsibilityCenter) $responsibilityCenter->responsibilityCenterType;
        return $responsibilityCenter;
    }

    public function getAllotmentClass()
    {
        $allotmentClass = AllotmentClass::find($this->allotmentClassId);
        return $allotmentClass;
    }

    public function checkIfPrintable()
    {
        $hasAugmentation = Augmentation::searchAugmentations($this->search)
            ->when($this->responsibilityCenterId != 'All', function ($query) {
                $query->where('source_responsibility_center_id', $this->responsibilityCenterId);
            })->when($this->allotmentClassId != 'All', function ($query) {
                $query->whereHas('sourceChartOfAccount', function ($query) {
                    $query->where('allotment_class_id', $this->allotmentClassId);
                });
            })->whereBetween('date_entry', [$this->startDate, $this->endDate])
            ->latest()->exists();

        $responsibilityCenter = $this->getResponsibilityCenter();

        $this->isPrintable = $responsibilityCenter && $hasAugmentation;
    }

    public function mount()
    {
        $this->selectedYear = Cookie::has('selected-year')
            ? (string) Cookie::get('selected-year') : date('Y');
        $this->startDate = $this->selectedYear . '-01-01';
        $this->endDate = $this->selectedYear . '-12-31';
    }

    public function getAugmentations()
    {
        return Augmentation::searchAugmentations($this->search)
            ->when($this->responsibilityCenterId != 'All', function ($query) {
                $query->where('source_responsibility_center_id', $this->responsibilityCenterId);
            })
            ->when($this->allotmentClassId != 'All', function ($query) {
                $query->whereHas('sourceChartOfAccount', function ($query) {
                    $query->where('allotment_class_id', $this->allotmentClassId);
                });
            })
            ->whereBetween('date_entry', [$this->startDate, $this->endDate])
            ->latest()->paginate();
    }

    public function render()
    {
        $sourceIds = Augmentation::distinct('source_responsibility_center_id')->pluck('source_responsibility_center_id');
        $responsibilityCenters = ResponsibilityCenter::whereIn('id', $sourceIds)->get();

        $allotmentClasses = AllotmentClass::whereHas('chartOfAccounts')->get();

        $responsibilityCenter = $this->getResponsibilityCenter();

        $allotmentClass = $this->getAllotmentClass();

        $augmentations = $this->getAugmentations($responsibilityCenter, $allotmentClass);

        $this->checkIfPrintable();

        return view('livewire.report.augmentations', compact(
            'responsibilityCenters',
            'responsibilityCenter',
            'allotmentClasses',
            'allotmentClass',
            'augmentations'
        ));
    }
}
