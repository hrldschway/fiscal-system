<?php

namespace App\Http\Livewire\Augmentation;

use App\Enums\AroState;
use App\Models\AllotmentClass;
use App\Models\AllotmentReleaseOrderItem;
use App\Models\Augmentation;
use App\Models\ResponsibilityCenter;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use LivewireAlert, WithPagination;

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

    protected function getListeners()
    {
        return [
            'deleteAugmentation'
        ];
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

    public function confirmDeleteAugmentation(Augmentation $augmentation)
    {
        $this->alert('warning', 'Delete Augmentation?', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'text' => 'Deleting this augmentation will also return its appropriation assigned.',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteAugmentation',
            'confirmButtonText' => 'Delete',
            'showCancelButton' => true,
            'onDismissed' => '',
            'data' => ['augmentation' => $augmentation->id]
        ]);
    }

    public function deleteAugmentation($data)
    {
        if ($augmentation = Augmentation::find(Arr::get($data, 'data.augmentation'))) {
            try {
                DB::beginTransaction();
                foreach ($allotmentReleaseOrderItems = $augmentation->allotmentReleaseOrderItems()->get() as $allotmentReleaseOrderItem) {
                    $sourceAllotmentReleaseOrderItem = AllotmentReleaseOrderItem::find($allotmentReleaseOrderItem->pivot->allotment_release_order_item_id);
                    $sourceAllotmentReleaseOrderItem->present_release += $allotmentReleaseOrderItem->pivot->amount;
                    $sourceAllotmentReleaseOrderItem->save();
                }

                foreach ($augmentationAllotmentReleaseOrderItems = AllotmentReleaseOrderItem::select('allotment_release_order_items.*')
                    ->join('allotment_release_orders', 'allotment_release_orders.id', 'allotment_release_order_items.allotment_release_order_id')
                    ->where('allotment_release_orders.year', getSelectedYear())
                    ->where('allotment_release_orders.responsibility_center_id', $augmentation->source_responsibility_center_id)
                    ->where('allotment_release_order_items.chart_of_account_id', $augmentation->source_chart_of_account_id)
                    ->where('allotment_release_order_items.state', AroState::APPROVED)
                    ->where('allotment_release_order_items.present_release', '>', 0)
                    ->get() as $augmentationAllotmentReleaseOrderItem) {
                    $augmentationAllotmentReleaseOrderItem->prior_release = (float) AllotmentReleaseOrderItem::selectRaw('SUM(allotment_release_order_items.present_release) AS prior_release')
                        ->join('allotment_release_orders as aro', 'aro.id', 'allotment_release_order_items.allotment_release_order_id')
                        ->where(
                            'aro.responsibility_center_id',
                            $augmentationAllotmentReleaseOrderItem->allotmentReleaseOrder()
                                ->select('responsibility_center_id')
                                ->pluck('responsibility_center_id')->first()
                        )
                        ->where('aro.year', getSelectedYear())
                        ->where('allotment_release_order_items.chart_of_account_id', $augmentationAllotmentReleaseOrderItem->chart_of_account_id)
                        ->where('allotment_release_order_items.state', AroState::APPROVED)
                        ->where('allotment_release_order_items.id', '<', $augmentationAllotmentReleaseOrderItem->id)
                        ->pluck('prior_release')
                        ->first();
                    $augmentationAllotmentReleaseOrderItem->total_release = bcadd($augmentationAllotmentReleaseOrderItem->prior_release, $augmentationAllotmentReleaseOrderItem->present_release, 2);
                    $augmentationAllotmentReleaseOrderItem->balance_appropriation = bcsub(
                        bcadd($augmentationAllotmentReleaseOrderItem->total_appropriation, $augmentationAllotmentReleaseOrderItem->reserved, 2),
                        $augmentationAllotmentReleaseOrderItem->total_release,
                        2
                    );

                    $augmentationAllotmentReleaseOrderItem->save();
                    $augmentation->allotmentReleaseOrderItems()->detach([$allotmentReleaseOrderItem->id]);
                }

                $augmentation->delete();
                DB::commit();

                $this->alert('success', 'Augmentation Deleted!', [
                    'position' => 'center',
                    'timer' => '2000',
                    'toast' => false,
                    'text' => '',
                    'showConfirmButton' => false,
                    'onConfirmed' => '',
                    'showCancelButton' => false,
                    'onDismissed' => '',
                    'confirmButtonText' => 'Delete',
                ]);
            } catch (\Throwable $th) {
                DB::rollBack();
                throw ($th);
            }
        }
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
        $responsibilityCenters = ResponsibilityCenter::whereNotIn('id', $sourceIds)->get();
        $allotmentClasses = AllotmentClass::whereHas('chartOfAccounts')->get();

        $augmentations = Augmentation::searchAugmentations($this->search)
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

        return view('livewire.augmentation.index', compact(
            'augmentations',
            'responsibilityCenters',
            'allotmentClasses'
        ));
    }
}
