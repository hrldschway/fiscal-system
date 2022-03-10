<?php

namespace App\Http\Livewire\AllotmentReleaseOrder;

use App\Enums\AllotmentReleaseOrderItemTransactionState;
use App\Models\AllotmentReleaseOrderItemTransaction as AllotmentReleaseOrderItemTransactionModel;
use Livewire\Component;
use Livewire\WithPagination;

class AllotmentReleaseOrderItemTransaction extends Component
{
    use WithPagination; 

    public $allotmentReleaseOrderItemId;

    public $search;

    public $state;

    public function getStates()
    {
        return AllotmentReleaseOrderItemTransactionState::getValues();
    }

    public function getTransactions()
    {
        $transactions = AllotmentReleaseOrderItemTransactionModel::where('allotment_release_order_item_id', $this->allotmentReleaseOrderItemId);

        if ($this->state && $this->state !== 'All') {
            $transactions->where('state', $this->state);
        }
        if ($this->search) {
            $transactions->where(function ($query) {
                $query->whereHas('user', function ($query) {
                    $query->where('name', 'LIKE', '%' . $this->search . '%');
                })->orWhere('amount', 'LIKE', '%' . $this->search . '%');
            });
        }
        
        $transactions = $transactions->paginate();

        return $transactions;
    }

    public function mount($allotmentReleaseOrderItem)
    {
        $this->allotmentReleaseOrderItemId = $allotmentReleaseOrderItem;
    }

    public function render()
    {
        $states = $this->getStates();

        $transactions = $this->getTransactions();

        return view(
            'livewire.allotment-release-order.allotment-release-order-item-transaction',
            compact('states', 'transactions')
        );
    }
}
