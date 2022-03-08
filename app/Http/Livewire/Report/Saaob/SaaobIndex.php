<?php

namespace App\Http\Livewire\Report\Saaob;

use App\Models\AllotmentClass;
use App\Models\ChartOfAccount;
use App\Models\ResponsibilityCenter;
use App\Models\ResponsibilityCenterType;
use Illuminate\Support\Facades\Cookie;
use Livewire\Component;
use Livewire\WithPagination;

class SaaobIndex extends Component
{
    use WithPagination;

    protected $queryString = [
        'responsibilityCenterTypeId' => ['except' => ''],
        'responsibilityCenterId' => ['except' => ''],
        'allotmentClassId' => ['except' => ''],
        'startDate' => ['except' => ''],
        'endDate' => ['except' => ''],
    ];

    public $responsibilityCenterTypeId;
    public $responsibilityCenterId;
    public $responsibilityCenterText;
    public $allotmentClassId;

    public $dateRange;
    public $startDate;
    public $endDate;

    public $selectedYear;

    public function updated()
    {
        $this->resetPage();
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

    public function getResponsibilityCenterType()
    {
        return ResponsibilityCenterType::find($this->responsibilityCenterTypeId);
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

    public function getResponsibilityCenters()
    {
        $responsibilityCenterType = $this->getResponsibilityCenterType();
        if ($responsibilityCenterType) {
            return $responsibilityCenterType->responsibilityCenters()
                ->orderBy('title')->paginate(5);
        }
        return ResponsibilityCenter::orderBy('title')->paginate(5);
    }

    public function getAllotmentWithChartOfAccounts(ResponsibilityCenter $responsibilityCenter)
    {
        $allotmentClassId = $this->allotmentClassId != 'all' ? $this->allotmentClassId : null;

        $dateRange = $this->startDate && $this->endDate
            ? ['startDate' => $this->startDate, 'endDate' => $this->endDate] : [];

        $allotmentClasses = ChartOfAccount::withResponsibilityCenter(
            $responsibilityCenter->id,
            $allotmentClassId,
            $dateRange
        )->get()->groupBy('allotment_class_id');

        return $allotmentClasses;
    }

    public function getSelectedAllotmentClass()
    {
        return AllotmentClass::find($this->allotmentClassId);
    }

    public function getAllotmentClasses()
    {
        return AllotmentClass::with('chartOfAccounts')->get();
    }

    public function updatedResponsibilityCenterTypeId()
    {
        $responsibilityCenterType = $this->getResponsibilityCenterType();
        if ($responsibilityCenterType) {
            if($responsibilityCenterType->responsibilityCenters()
                ->where('id', $this->responsibilityCenterId)->doesntExist()) {
                $this->responsibilityCenterId = 'all';
            }
        }
        $this->allotmentClassId = 'all';
        $this->dispatchBrowserEvent('reset-select-options');
    }

    public function mount()
    {
        $this->selectedYear = getSelectedYear();
        $this->startDate = $this->selectedYear . '-01-01';
        $this->endDate = $this->selectedYear . '-12-31';
        $this->responsibilityCenterTypeId = request()->responsibilityCenterTypeId ?? 'all';
        $this->responsibilityCenterId = request()->responsibilityCenterId ?? 'all';
        $this->allotmentClassId = request()->allotmentClassId ?? 'all';
    }

    public function render()
    {
        $responsibilityCenterType = $this->getResponsibilityCenterType();
        $selectedResponsibilityCenter = $this->getSelectedResponsibilityCenter();
        $this->getSelectedResponsibilityText();
        $responsibilityCenters = $this->getResponsibilityCenters();
        $selectedAllotmentClass = $this->getSelectedAllotmentClass();
        $allotmentClasses = $selectedResponsibilityCenter
            ? $this->getAllotmentWithChartOfAccounts($selectedResponsibilityCenter)
            : collect();
        return view('livewire.report.saaob.saaob-index',
            compact(
                'selectedAllotmentClass',
                'allotmentClasses',
                'selectedResponsibilityCenter',
                'responsibilityCenters',
                'responsibilityCenterType'
            )
        );
    }
}
