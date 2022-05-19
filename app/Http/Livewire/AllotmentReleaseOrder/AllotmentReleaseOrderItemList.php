<?php

namespace App\Http\Livewire\AllotmentReleaseOrder;

use App\Enums\AppropriateAdjustmentTransactionState;
use App\Enums\AroState;
use App\Models\AllotmentReleaseOrder;
use App\Models\AllotmentReleaseOrderItem;
use App\Models\AllotmentReleaseOrderItemTransaction;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class AllotmentReleaseOrderItemList extends Component
{
    use WithPagination;

    public AllotmentReleaseOrder $allotmentReleaseOrder;

    public $selectedAllotmentReleaseOrderItems = [];

    public $isSelectable = false;
    public $selectAll = false;

    public function updatedSelectAll($value)
    {
        if ($value) {
            $allotmentReleaseOrderItemIds = $this->allotmentReleaseOrder->allotmentReleaseOrderItems()
                ->where('state', AroState::FOR_APPROVAL)
                ->pluck('id')->toArray();

            foreach ($allotmentReleaseOrderItemIds as $allotmentReleaseOrderItemId) {
                $this->selectedAllotmentReleaseOrderItems[] = (string)$allotmentReleaseOrderItemId;
            }
        } else {
            $this->reset('selectedAllotmentReleaseOrderItems');
        }
    }

    public function updatedSelectedAllotmentReleaseOrderItems()
    {
        if (empty($this->selectedAllotmentReleaseOrderItems) && $this->selectAll) {
            $this->reset('selectAll');
        }
    }

    public function clearSelect()
    {
        $this->reset(['selectedAllotmentReleaseOrderItems', 'isSelectable', 'selectAll']);
    }

    public function selectItems()
    {
        $this->isSelectable = true;
    }

    public function cancelSelect()
    {
        $this->clearSelect();
    }

    protected function getAllotmentReleaseOrderItems()
    {
        return $this->allotmentReleaseOrder->allotmentReleaseOrderItems()
            ->where('present_release', '>', 0)
            ->paginate(100);
    }

    public function generateAroItemTransaction($allotmentReleaseOrderItem)
    {
        $allotmentReleaseOrderItemTransaction = new AllotmentReleaseOrderItemTransaction();
        $allotmentReleaseOrderItemTransaction->allotment_release_order_item_id = $allotmentReleaseOrderItem->id;
        $allotmentReleaseOrderItemTransaction->user_id = Auth::user()->id;
        $allotmentReleaseOrderItemTransaction->amount = $allotmentReleaseOrderItem->present_release;
        $allotmentReleaseOrderItemTransaction->state = AppropriateAdjustmentTransactionState::ADD;
        $allotmentReleaseOrderItemTransaction->save();
    }

    public function approved($allotmentReleaseOrderItemId)
    {
        $allotmentReleaseOrderItem = AllotmentReleaseOrderItem::find($allotmentReleaseOrderItemId);
        $allotmentReleaseOrderItem->state = AroState::APPROVED;
        $allotmentReleaseOrderItem->save();

        $this->generateAroItemTransaction($allotmentReleaseOrderItem);
    }

    public function approveMarked()
    {
        $allotmentReleaseOrderItems = AllotmentReleaseOrderItem::whereIn('id', $this->selectedAllotmentReleaseOrderItems)->get();

        foreach ($allotmentReleaseOrderItems as $allotmentReleaseOrderItem) {
            $allotmentReleaseOrderItem->state = AroState::APPROVED;
            $allotmentReleaseOrderItem->save();

            $this->generateAroItemTransaction($allotmentReleaseOrderItem);
        }

        $this->clearSelect();
    }

    public function approveAll()
    {
        $allotmentReleaseOrderItems = $this->allotmentReleaseOrder->allotmentReleaseOrderItems()
            ->where('state', AroState::FOR_APPROVAL)
            ->get();

        foreach ($allotmentReleaseOrderItems as $allotmentReleaseOrderItem) {
            $allotmentReleaseOrderItem->state = AroState::APPROVED;
            $allotmentReleaseOrderItem->save();

            $this->generateAroItemTransaction($allotmentReleaseOrderItem);
        }
    }

    public function rejected($allotmentReleaseOrderItemId)
    {
        $allotmentReleaseOrderItem = AllotmentReleaseOrderItem::find($allotmentReleaseOrderItemId);
        $allotmentReleaseOrderItem->state = AroState::REJECTED;
        $allotmentReleaseOrderItem->save();
    }

    public function mount($allotmentReleaseOrderId)
    {
        $this->allotmentReleaseOrder = AllotmentReleaseOrder::find($allotmentReleaseOrderId);
    }

    public function render()
    {
        $allotmentReleaseOrderItems = $this->getAllotmentReleaseOrderItems();
        $toApproveAroItemsCount = $allotmentReleaseOrderItems->where('state', AroState::FOR_APPROVAL)->count();
        $totalAppropriation = $allotmentReleaseOrderItems->sum('total_appropriation');
        $reserved = $allotmentReleaseOrderItems->sum('reserved');
        $netProgram = $allotmentReleaseOrderItems->sum('net_program');
        $priorRelease = $allotmentReleaseOrderItems->sum('prior_release');
        $presentRelease = $allotmentReleaseOrderItems->sum('present_release');
        $totalRelease = $allotmentReleaseOrderItems->sum('total_release');
        $balanceAppropriation = $allotmentReleaseOrderItems->sum('balance_appropriation');

        return view('livewire.allotment-release-order.allotment-release-order-item-list', compact('allotmentReleaseOrderItems', 'totalAppropriation', 'reserved', 'netProgram', 'priorRelease', 'presentRelease',  'totalRelease', 'balanceAppropriation', 'toApproveAroItemsCount'));
    }
}
