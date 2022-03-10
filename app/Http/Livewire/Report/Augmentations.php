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
        'responsibilityCenterId' => ['except' => ''],
        'allotmentClassId' => ['except' => ''],
        'startDate' => ['except' => ''],
        'endDate' => ['except' => '']
    ];

    public $search;

    public $responsibilityCenterId;

    public $responsibilityCenterText;

    public $allotmentClassId;

    public $dateRange;

    public $startDate;

    public $endDate;

    public $selectedYear;

    public $isPrintable = false;

    protected function setId($value)
    {
        return $value && is_int(abs($value)) ? $value : 'all';
    }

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

    public function updatedResponsibilityCenterId()
    {
        $this->resetPage();
    }

    public function updatedAllotmentClassId()
    {
        $this->resetPage();
    }

    public function getSelectedResponsibilityCenter()
    {
        $responsibilityCenter = ResponsibilityCenter::find($this->responsibilityCenterId);
        if ($responsibilityCenter) $responsibilityCenter->responsibilityCenterType;
        return $responsibilityCenter;
    }

    public function getSelectedResponsibilityText()
    {
        $responsibilityCenter = $this->getSelectedResponsibilityCenter();
        $this->responsibilityCenterText = $responsibilityCenter
            ? $responsibilityCenter->code . '- (' . $responsibilityCenter->title . ')' : 'All';
    }

    public function getAllotmentClass()
    {
        return AllotmentClass::find($this->allotmentClassId);
    }

    public function checkIfPrintable()
    {
        $hasAugmentation = Augmentation::searchAugmentations($this->search)
            ->when($this->responsibilityCenterId != 'all', function ($query) {
                $query->where('source_responsibility_center_id', $this->responsibilityCenterId);
            })->when($this->allotmentClassId != 'all', function ($query) {
                $query->whereHas('sourceChartOfAccount', function ($query) {
                    $query->where('allotment_class_id', $this->allotmentClassId);
                });
            })->whereBetween('date_entry', [$this->startDate, $this->endDate])
            ->latest()->exists();

        $responsibilityCenter = $this->getSelectedResponsibilityCenter();

        $this->isPrintable = $responsibilityCenter && $hasAugmentation;
    }

    public function getResponsibilityCenters()
    {
        $selectedResponsibilityCenterId = $this->responsibilityCenterId != 'all'
            ? $this->responsibilityCenterId : null;

        $responsibilityCenters = ResponsibilityCenter::query()
            ->whereHas('augmentations');
        if ($selectedResponsibilityCenterId) {
            $responsibilityCenters = $responsibilityCenters
                ->where('id', $selectedResponsibilityCenterId);
        }
        $responsibilityCenters = $responsibilityCenters->get();
        return $responsibilityCenters;
    }

    public function getAugmentations()
    {
        $responsibilityCenters = $this->getResponsibilityCenters()->pluck('id');
        $augmentations = Augmentation::query();
        $augmentations = $augmentations->searchAugmentations($this->search)
            ->whereIn('source_responsibility_center_id', $responsibilityCenters);
        if ($this->allotmentClassId != 'all') {
            $augmentations = $augmentations->whereHas('sourceChartOfAccount', function ($query) {
                $query->where('allotment_class_id', $this->allotmentClassId);
            });
        }
        $augmentations = $augmentations->whereBetween('date_entry', [$this->startDate, $this->endDate])->latest();
        $augmentations = $augmentations->paginate();
        return $augmentations;
    }

    public function mount()
    {
        $this->selectedYear = Cookie::has('selected-year')
            ? (string) Cookie::get('selected-year') : date('Y');
        $this->startDate = $this->selectedYear . '-01-01';
        $this->endDate = $this->selectedYear . '-12-31';
        $this->responsibilityCenterId = $this->setId(request()->setResponsibilityCenterId);
        $this->allotmentClassId = $this->setId(request()->allotmentClassId);
    }

    public function render()
    {
        $selectedResponsibilityCenter = $this->getSelectedResponsibilityCenter();
        $allotmentClasses = AllotmentClass::whereHas('chartOfAccounts')->get();
        $selectedAllotmentClass = $this->getAllotmentClass();
        $augmentations = $this->getAugmentations();

        $this->checkIfPrintable();
        $this->getSelectedResponsibilityText();

        return view('livewire.report.augmentations', compact(
            'selectedResponsibilityCenter',
            'selectedAllotmentClass',
            'augmentations'
        ));
    }
}
