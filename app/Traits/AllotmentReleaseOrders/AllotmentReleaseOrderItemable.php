<?php

namespace App\Traits\AllotmentReleaseOrders;

use App\Enums\AppropriateAdjustmentTransactionState;
use App\Enums\AroState;
use App\Models\AllotmentReleaseOrderItem;
use App\Models\AppropriationAdjustmentTransaction;
use App\Scopes\YearRecordScope;

trait AllotmentReleaseOrderItemable
{
    public function updateAroItemAmounts(AllotmentReleaseOrderItem $allotmentReleaseOrderItem)
    {
        $responsibilityCenterId = $allotmentReleaseOrderItem->allotmentReleaseOrder()
            ->select('responsibility_center_id')
            ->pluck('responsibility_center_id')
            ->first();

        $currentTotalRelease = 0;
        foreach ($succeedingAroItems = AllotmentReleaseOrderItem::selectRaw('allotment_release_order_items.*')
            ->join('allotment_release_orders as aro', 'aro.id', 'allotment_release_order_items.allotment_release_order_id')
            ->where('aro.responsibility_center_id', $responsibilityCenterId)
            ->where('aro.year', getSelectedYear())
            ->where('allotment_release_order_items.chart_of_account_id', $allotmentReleaseOrderItem->chart_of_account_id)
            ->where('allotment_release_order_items.state', AroState::APPROVED)
            ->where('allotment_release_order_items.allotment_release_order_id', '>', $allotmentReleaseOrderItem->allotment_release_order_id)
            ->get() as $succeedingAroItem) {
            $priorTotalReleaseAmount = AllotmentReleaseOrderItem::selectRaw('SUM(allotment_release_order_items.present_release) AS prior_release')
                ->join('allotment_release_orders as aro', 'aro.id', 'allotment_release_order_items.allotment_release_order_id')
                ->where('aro.responsibility_center_id', $responsibilityCenterId)
                ->where('aro.year', getSelectedYear())
                ->where('allotment_release_order_items.chart_of_account_id', $succeedingAroItem->chart_of_account_id)
                ->where('allotment_release_order_items.state', AroState::APPROVED)
                ->where('allotment_release_order_items.id', '<', $succeedingAroItem->id)
                ->pluck('prior_release')
                ->first();

            $currentTotalAppropriation = AppropriationAdjustmentTransaction::selectRaw(
                'SUM(CASE WHEN appropriation_adjustment_transactions.state = ? THEN appropriation_adjustment_transactions.amount ELSE -appropriation_adjustment_transactions.amount END) AS remaining',
                [AppropriateAdjustmentTransactionState::ADD]
            )
                ->withoutGlobalScope(YearRecordScope::class)
                ->join('appropriation_adjustments', 'appropriation_adjustments.id', 'appropriation_adjustment_transactions.appropriation_adjustment_id')
                ->whereIn('appropriation_adjustment_transactions.state', [AppropriateAdjustmentTransactionState::ADD, AppropriateAdjustmentTransactionState::SUBTRACT])
                ->where('appropriation_adjustments.date_of_entry', '<=', $succeedingAroItem->allotmentReleaseOrder->date_of_issue)
                ->where('appropriation_adjustments.chart_of_account_id', $succeedingAroItem->chart_of_account_id)
                ->where('appropriation_adjustments.responsibility_center_id', $succeedingAroItem->allotmentReleaseOrder->responsibility_center_id)
                ->where('appropriation_adjustments.year', $succeedingAroItem->allotmentReleaseOrder->year)
                ->where('appropriation_adjustment_transactions.date_of_entry', '<=', $succeedingAroItem->allotmentReleaseOrder->date_of_issue)
                ->pluck('remaining')
                ->first();

            $currentTotalRelease = $priorTotalReleaseAmount + $allotmentReleaseOrderItem->present_release;

            $succeedingAroItem->total_appropriation = $currentTotalAppropriation;
            $succeedingAroItem->prior_release = (float) $priorTotalReleaseAmount;
            $succeedingAroItem->net_program = bcadd($allotmentReleaseOrderItem->total_appropriation, $allotmentReleaseOrderItem->reserved, 2);
            if ($currentTotalAppropriation >= $currentTotalRelease) {
                $succeedingAroItem->total_release = $currentTotalRelease;
                $succeedingAroItem->balance_appropriation = $currentTotalAppropriation - $currentTotalRelease;
            } else {
                $succeedingAroItem->total_release = $priorTotalReleaseAmount;
                $succeedingAroItem->present_release = 0;
                $succeedingAroItem->balance_appropriation = $currentTotalAppropriation - $priorTotalReleaseAmount;
            }
            $succeedingAroItem->save();
        }
    }
}
