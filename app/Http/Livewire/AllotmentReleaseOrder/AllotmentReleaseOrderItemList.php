<?php

namespace App\Http\Livewire\AllotmentReleaseOrder;

use App\Models\AllotmentReleaseOrder;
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

    public function render()
    {
        $allotmentReleaseOrderItems = $this->allotmentReleaseOrder
            ->allotmentReleaseOrderItems()->paginate();

        return view('livewire.allotment-release-order.allotment-release-order-item-list', compact('allotmentReleaseOrderItems'));
    }
}
