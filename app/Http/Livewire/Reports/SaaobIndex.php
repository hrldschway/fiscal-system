<?php

namespace App\Http\Livewire\Reports;

use App\Enums\Report;
use App\Models\AllotmentClass;
use App\Models\CardItem;
use App\Models\ChartOfAccount;
use App\Models\ResponsibilityCenter;
use App\Models\ResponsibilityCenterType;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class SaaobIndex extends Component
{
    use LivewireAlert;
    use WithPagination;

    public $responsibilityCenterTypeId, $responsibilityCenterId, $responsibilityCenterText;
    public $allotmentClassId, $selectedYear, $startDate, $endDate;

    protected $queryString = [
        'responsibilityCenterTypeId' => ['except' => ''],
        'responsibilityCenterId' => ['except' => ''],
        'allotmentClassId' => ['except' => ''],
        'startDate' => ['except' => ''],
        'endDate' => ['except' => ''],
    ];

    protected function getListeners()
    {
        return [
            'viewDocument',
            'preparePrintableReport',
            'printReport'
        ];
    }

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

    public function getSelectedAllotmentClass()
    {
        return AllotmentClass::find($this->allotmentClassId);
    }

    public function getResponsibilityCenterQuery()
    {
        $responsibilityCenters = DB::table('responsibility_centers')
            ->select('responsibility_centers.id as id', 'code', 'title', 'responsibility_center_types.name as name')
            ->leftJoin('responsibility_center_types', 'responsibility_centers.responsibility_center_type_id', '=', 'responsibility_center_types.id');

        if (ResponsibilityCenterType::where('id', $this->responsibilityCenterTypeId)->exists()) {
            $responsibilityCenters = $responsibilityCenters->where('responsibility_center_types.id', $this->responsibilityCenterTypeId);
        }

        return $responsibilityCenters;
    }

    public function getPaginatedResponsibilityCenters()
    {
        $responsibilityCenters = $this->getResponsibilityCenterQuery()->paginate(5);
        $responsibilityCenters->getCollection()->map(function ($responsibilityCenter) {
            return $responsibilityCenter->allotmentClasses = $this->getAllotmentClasses($responsibilityCenter->id);
        });
        return $responsibilityCenters;
    }

    public function getAllotmentClasses($responsibilityCenterId)
    {
        $chartOfAccounts = DB::table('chart_of_accounts')
            ->select('chart_of_accounts.id', 'chart_of_accounts.allotment_class_id', 'chart_of_accounts.name', 'chart_of_accounts.code')
            ->distinct('chart_of_accounts.id');

        if (AllotmentClass::where('id', $this->allotmentClassId)->exists()) {
            $chartOfAccounts = $chartOfAccounts->where('chart_of_accounts.allotment_class_id', $this->allotmentClassId);
        }

        $chartOfAccounts = $chartOfAccounts->leftJoin('card_items', 'chart_of_accounts.id', '=', 'card_items.chart_of_account_id')
            ->leftJoin('cards', 'card_items.card_id', '=', 'cards.id')
            ->leftJoin('allotment_release_order_items', 'chart_of_accounts.id', '=', 'allotment_release_order_items.chart_of_account_id')
            ->leftJoin('allotment_release_orders', 'allotment_release_order_items.allotment_release_order_id', '=', 'allotment_release_orders.id')
            ->leftJoin('appropriation_adjustments', 'chart_of_accounts.id', '=', 'appropriation_adjustments.chart_of_account_id');

        $chartOfAccounts = $chartOfAccounts->where(function ($query) use ($responsibilityCenterId) {
            $query->where('cards.responsibility_center_id', $responsibilityCenterId)
                ->orWhere('allotment_release_orders.responsibility_center_id', $responsibilityCenterId)
                ->orWhere('appropriation_adjustments.responsibility_center_id', $responsibilityCenterId);
        });

        if (checkIfValidDate($this->startDate) && $this->endDate) {
            $chartOfAccounts = $chartOfAccounts->where(function ($query) {
                $query->whereDate('cards.created_at', '>=', $this->startDate)
                    ->whereDate('cards.created_at', '<=', $this->endDate)
                    ->orWhereBetween('allotment_release_orders.date_of_issue', [$this->startDate, $this->endDate])
                    ->orWhereBetween('appropriation_adjustments.date_of_entry', [$this->startDate, $this->endDate]);
            });
        }

        $chartOfAccounts = $chartOfAccounts->get();

        $chartOfAccountIds = $chartOfAccounts->pluck('id');

        $appropriations = DB::table('appropriation_adjustments')
            ->select('chart_of_account_id')
            ->selectRaw('SUM(amount) as appropriation')
            ->whereIn('chart_of_account_id', $chartOfAccountIds)
            ->where('responsibility_center_id', $responsibilityCenterId)
            ->whereBetween('date_of_entry', [$this->startDate, $this->endDate])
            ->orderBy('chart_of_account_id')
            ->groupBy('chart_of_account_id')
            ->pluck('appropriation', 'chart_of_account_id');

        $obligations = DB::table('card_items')
            ->select('card_items.chart_of_account_id')
            ->selectRaw('SUM(card_items.amount) as obligation')
            ->join('cards', 'card_items.card_id', '=', 'cards.id')
            ->whereIn('card_items.chart_of_account_id', $chartOfAccountIds)
            ->where('cards.responsibility_center_id', $responsibilityCenterId)
            ->whereDate('cards.created_at', '>=', $this->startDate)
            ->whereDate('cards.created_at', '<=', $this->endDate)
            ->orderBy('chart_of_account_id')
            ->groupBy('card_items.chart_of_account_id')
            ->pluck('obligation', 'card_items.chart_of_account_id');

        $chartOfAccounts->map(function ($item) use ($responsibilityCenterId, $appropriations, $obligations) {
            $allotment = object_get(DB::table('allotment_release_order_items')
                ->select('allotment_release_order_items.total_release as allotment')
                ->join('allotment_release_orders', 'allotment_release_order_items.allotment_release_order_id', '=', 'allotment_release_orders.id')
                ->where('allotment_release_order_items.chart_of_account_id', $item->id)
                ->where('allotment_release_orders.responsibility_center_id', $responsibilityCenterId)
                ->whereBetween('allotment_release_orders.date_of_issue', [$this->startDate, $this->endDate])
                ->orderByDesc('allotment_release_orders.date_of_issue')
                ->first(), 'allotment', 0);

            $item->appropriation = Arr::get($appropriations, $item->id, 0);
            $item->allotment = $allotment;
            $item->obligation = Arr::get($obligations, $item->id, 0);
            $item->appropriationBalance = $item->appropriation - $item->allotment;
            $item->allotmentBalance = $item->allotment - $item->obligation;
            return $item;
        });

        return $chartOfAccounts->groupBy('allotment_class_id');
    }

    public function mount()
    {
        $this->reportType = Report::SAAOB_REPORT;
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
        $selectedAllotmentClass = $this->getSelectedAllotmentClass();
        $responsibilityCenters = $this->getPaginatedResponsibilityCenters();
        $this->getSelectedResponsibilityText();

        return view('livewire.reports.saaob-index', compact(
            'responsibilityCenterType',
            'selectedAllotmentClass',
            'responsibilityCenters'
        ));
    }
}
