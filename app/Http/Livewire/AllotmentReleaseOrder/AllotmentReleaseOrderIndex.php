<?php

namespace App\Http\Livewire\AllotmentReleaseOrder;

use App\Models\AllotmentReleaseOrder;
use Livewire\Component;
use Livewire\WithPagination;

class AllotmentReleaseOrderIndex extends Component
{
    use WithPagination;

    protected $queryString = [
        'search' => ['except' => ''],
        'page' => ['except' => 1],
    ];

    public $search;

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function getAllotmentReleaseOrders()
    {
        $allotmentReleaseOrders = AllotmentReleaseOrder::query();
        if ($this->search) {
            $allotmentReleaseOrders->searchAllotmentReleaseOrders($this->search);
        }
        $allotmentReleaseOrders = $allotmentReleaseOrders->where('year', getSelectedYear());
        return $allotmentReleaseOrders->paginate();
    }

    public function render()
    {
        $allotmentReleaseOrders = $this->getAllotmentReleaseOrders();
        return view('livewire.allotment-release-order.allotment-release-order-index', compact('allotmentReleaseOrders'));
    }
}
