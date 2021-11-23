<?php

namespace App\Http\Livewire\AllotmentReleaseOrder;

use App\Enums\AroState;
use App\Models\AllotmentReleaseOrder;
use App\Models\AllotmentReleaseOrderItem;
use Livewire\Component;
use Livewire\WithPagination;

class AllotmentReleaseOrderItemList extends Component
{
    use WithPagination;

    public AllotmentReleaseOrder $allotmentReleaseOrder;

    public function mount($allotmentReleaseOrderId)
    {
        $this->allotmentReleaseOrder = AllotmentReleaseOrder::find($allotmentReleaseOrderId);
    }

    public function approved($allotmentReleaseOrderItemId) 
    {
        $allotmentReleaseOrderItem = AllotmentReleaseOrderItem::find($allotmentReleaseOrderItemId);
        $allotmentReleaseOrderItem->state = AroState::APPROVED;
        $allotmentReleaseOrderItem->save();
    }

    public function rejected($allotmentReleaseOrderItemId) 
    {
        $allotmentReleaseOrderItem = AllotmentReleaseOrderItem::find($allotmentReleaseOrderItemId);
        $allotmentReleaseOrderItem->state = AroState::REJECTED;
        $allotmentReleaseOrderItem->save();
    }

    public function render()
    {
        $allotmentReleaseOrderItems = $this->allotmentReleaseOrder
            ->allotmentReleaseOrderItems()->paginate();

        return view('livewire.allotment-release-order.allotment-release-order-item-list', compact('allotmentReleaseOrderItems'));
    }
}
