<?php

namespace App\Http\Livewire\AllotmentReleaseOrder;

use App\Models\AllotmentReleaseOrder;
use Livewire\Component;

class AllotmentReleaseOrderIndex extends Component
{
    public $search;

    public function getAllotmentReleaseOrders()
    {
        $allotmentReleaseOrders = AllotmentReleaseOrder::query();
        if($this->search) {
            $allotmentReleaseOrders->searchAllotmentReleaseOrders($this->search);
        }
        return $allotmentReleaseOrders->paginate();
    }

    public function render()
    {
        $allotmentReleaseOrders = $this->getAllotmentReleaseOrders();
        return view('livewire.allotment-release-order.allotment-release-order-index', compact('allotmentReleaseOrders'));
    }
}
