<?php

namespace App\Http\Livewire\AllotmentReleaseOrder;

use App\Models\AllotmentReleaseOrder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class AllotmentReleaseOrderIndex extends Component
{
    use LivewireAlert;
    use WithPagination;

    public $search;

    protected $queryString = [
        'search' => ['except' => ''],
        'page' => ['except' => 1],
    ];

    protected function getListeners()
    {
        return [
            'deleteARO'
        ];
    }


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

    public function confirmDeleteAro(AllotmentReleaseOrder $allotmentReleaseOrder)
    {
        $this->alert('warning', 'Delete ARO?', [
            'position' => 'center',
            'timer' => '',
            'toast' => false,
            'text' => 'Deleting this ARO will also delete its items. Continue?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteARO',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'data' => ['allotmentReleaseOrder' => $allotmentReleaseOrder->id]
        ]);
    }

    public function deleteARO($data)
    {
        if ($allotmentReleaseOrder = AllotmentReleaseOrder::find(Arr::get($data, 'data.allotmentReleaseOrder'))) {
            if ($allotmentReleaseOrder->has_approved_item) {
                return $this->alert('error', 'Unable to delete ARO', [
                    'position' => 'center',
                    'timer' => 3000,
                    'toast' => false,
                    'text' => 'The ARO has approved item. Please delete it first.',
                ]);
            } else {
                try {
                    DB::beginTransaction();
                    $allotmentReleaseOrder->allotmentReleaseOrderItems()->delete();
                    $allotmentReleaseOrder->delete();
                    DB::commit();
                } catch (\Throwable $th) {
                    throw ($th);
                    DB::rollBack();
                }

                return $this->alert('success', 'Delete ARO', [
                    'position' => 'center',
                    'timer' => 3000,
                    'toast' => false,
                    'text' => 'The ARO has been deleted.',
                ]);
            }
        } else {
            return $this->alert('error', 'Unable to delete ARO', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The ARO you are trying to delete does not exists.',
            ]);
        }
    }

    public function render()
    {
        $allotmentReleaseOrders = $this->getAllotmentReleaseOrders();
        return view('livewire.allotment-release-order.allotment-release-order-index', compact('allotmentReleaseOrders'));
    }
}
