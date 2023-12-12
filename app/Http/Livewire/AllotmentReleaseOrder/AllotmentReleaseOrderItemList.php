<?php

namespace App\Http\Livewire\AllotmentReleaseOrder;

use Akaunting\Money\Money;
use App\Enums\AppropriateAdjustmentTransactionState;
use App\Enums\AroState;
use App\Models\AllotmentReleaseOrder;
use App\Models\AllotmentReleaseOrderItem;
use App\Models\AllotmentReleaseOrderItemTransaction;
use App\Models\AppropriationAdjustmentTransaction;
use App\Traits\AllotmentReleaseOrders\AllotmentReleaseOrderItemable;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class AllotmentReleaseOrderItemList extends Component
{
    use AllotmentReleaseOrderItemable;
    use LivewireAlert;
    use WithPagination;

    public AllotmentReleaseOrder $allotmentReleaseOrder;

    public $selectedAllotmentReleaseOrderItems = [];

    public $isSelectable = false;
    public $selectAll = false;

    public function getListeners()
    {
        return [
            'updateAroItem',
            'deleteAroItem'
        ];
    }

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

    public function showEditAroItemForm(AllotmentReleaseOrderItem $allotmentReleaseOrderItem)
    {
        $priorTotalReleaseAmount = AllotmentReleaseOrderItem::selectRaw('SUM(allotment_release_order_items.present_release) AS prior_release')
            ->join('allotment_release_orders as aro', 'aro.id', 'allotment_release_order_items.allotment_release_order_id')
            ->where(
                'aro.responsibility_center_id',
                $allotmentReleaseOrderItem->allotmentReleaseOrder()
                    ->select('responsibility_center_id')
                    ->pluck('responsibility_center_id')->first()
            )
            ->where('aro.year', getSelectedYear())
            ->where('allotment_release_order_items.chart_of_account_id', $allotmentReleaseOrderItem->chart_of_account_id)
            ->where('allotment_release_order_items.state', AroState::APPROVED)
            ->where('allotment_release_order_items.id', '<', $allotmentReleaseOrderItem->id)
            ->pluck('prior_release')
            ->first();
        $currentTotalAppropriation = AppropriationAdjustmentTransaction::selectRaw(
            'SUM(CASE WHEN appropriation_adjustment_transactions.state = ? THEN appropriation_adjustment_transactions.amount ELSE -appropriation_adjustment_transactions.amount END) AS remaining',
            [AppropriateAdjustmentTransactionState::ADD]
        )
            ->join('appropriation_adjustments', 'appropriation_adjustments.id', 'appropriation_adjustment_transactions.appropriation_adjustment_id')
            ->whereIn('appropriation_adjustment_transactions.state', [AppropriateAdjustmentTransactionState::ADD, AppropriateAdjustmentTransactionState::SUBTRACT])
            ->where('appropriation_adjustments.date_of_entry', '<=', $allotmentReleaseOrderItem->allotmentReleaseOrder->date_of_issue)
            ->where('appropriation_adjustments.chart_of_account_id', $allotmentReleaseOrderItem->chart_of_account_id)
            ->where('appropriation_adjustments.responsibility_center_id', $allotmentReleaseOrderItem->allotmentReleaseOrder->responsibility_center_id)
            ->where('appropriation_adjustments.year', $allotmentReleaseOrderItem->allotmentReleaseOrder->year)
            ->pluck('remaining')
            ->first();
        $remainingAppropriationAmount = $currentTotalAppropriation - $priorTotalReleaseAmount;
        $this->alert(
            'warning',
            $allotmentReleaseOrderItem->chartOfAccount()
                ->select('name')->pluck('name')->first(),
            [
                'icon' => false,
                'showConfirmButton' => true,
                'showCancelButton' => true,
                'position' => 'center',
                'toast' => false,
                'confirmButtonText' => 'Save',
                'onConfirmed' => 'updateAroItem',
                'input' => 'text',
                'reverseButtons' => true,
                'inputLabel' => 'Present Release Amount (Available Appropriation: ' . Money::PHP($remainingAppropriationAmount) . ' )',
                'inputValue' => $allotmentReleaseOrderItem->present_release,
                'inputValidator' => '(value) => new Promise((resolve) => ' .
                    '  resolve(' .
                    '    (/^[1-9]\d*(((,\d{3}){1})?(\.\d{0,2})?)$/.test(value) && value <= ' . $remainingAppropriationAmount . ') ?' .
                    '    undefined : "Please enter a valid amount."' .
                    '  )' .
                    ')',
                'allowOutsideClick' => false,
                'timer' => null,
                'data' => ['allotmentReleaseOrderItem' => $allotmentReleaseOrderItem->id]
            ]
        );
    }

    public function updateAroItem(array $data)
    {
        if ($allotmentReleaseOrderItem = AllotmentReleaseOrderItem::find(Arr::get($data, 'data.allotmentReleaseOrderItem'))) {
            try {
                DB::beginTransaction();
                $allotmentReleaseOrderItem->prior_release = (float) AllotmentReleaseOrderItem::selectRaw('SUM(allotment_release_order_items.present_release) AS prior_release')
                    ->join('allotment_release_orders as aro', 'aro.id', 'allotment_release_order_items.allotment_release_order_id')
                    ->where(
                        'aro.responsibility_center_id',
                        $allotmentReleaseOrderItem->allotmentReleaseOrder()
                            ->select('responsibility_center_id')
                            ->pluck('responsibility_center_id')->first()
                    )
                    ->where('aro.year', getSelectedYear())
                    ->where('allotment_release_order_items.chart_of_account_id', $allotmentReleaseOrderItem->chart_of_account_id)
                    ->where('allotment_release_order_items.state', AroState::APPROVED)
                    ->where('allotment_release_order_items.id', '<', $allotmentReleaseOrderItem->id)
                    ->pluck('prior_release')
                    ->first();
                $allotmentReleaseOrderItem->present_release = Arr::get($data, 'value');
                $allotmentReleaseOrderItem->total_release = bcadd($allotmentReleaseOrderItem->prior_release, $allotmentReleaseOrderItem->present_release, 2);
                $allotmentReleaseOrderItem->balance_appropriation = bcsub(
                    bcadd($allotmentReleaseOrderItem->total_appropriation, $allotmentReleaseOrderItem->reserved, 2),
                    $allotmentReleaseOrderItem->total_release,
                    2
                );
                $allotmentReleaseOrderItem->save();
                $this->updateAroItemAmounts($allotmentReleaseOrderItem);
                DB::commit();
            } catch (\Throwable $th) {
                throw ($th);
                DB::rollBack();
            } catch (\Exception $e) {
                throw ($e);
                DB::rollBack();
            }

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => '2000',
                'toast' => false,
                'text' => 'The ARO Item has been updated.',
            ]);
        }
    }

    public function confirmDeleteAroItem(AllotmentReleaseOrderItem $allotmentReleaseOrderItem)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'Delete ARO Item?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteAroItem',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'data' => ['allotmentReleaseOrderItem' => $allotmentReleaseOrderItem->id]
        ]);
    }

    public function deleteAroItem(array $data)
    {
        if ($allotmentReleaseOrderItem = AllotmentReleaseOrderItem::find(Arr::get($data, 'data.allotmentReleaseOrderItem'))) {
            try {
                DB::beginTransaction();
                $allotmentReleaseOrderItem->delete();
                $this->updateAroItemAmounts($allotmentReleaseOrderItem);
                DB::commit();
            } catch (\Throwable $th) {
                throw ($th);
                DB::rollBack();
            } catch (\Exception $e) {
                throw ($e);
                DB::rollBack();
            }

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => '2000',
                'toast' => false,
                'text' => 'The ARO Item has been deleted.',
            ]);
        }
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
