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
        foreach ($previousAllotmentReleaseOrderItems = AllotmentReleaseOrderItem::selectRaw('allotment_release_order_items.*')
            ->join(
                'allotment_release_orders as aro',
                'aro.id',
                'allotment_release_order_items.allotment_release_order_id'
            )
            ->where('aro.responsibility_center_id', $responsibilityCenterId)
            ->where('aro.year', getSelectedYear())
            ->where('allotment_release_order_items.chart_of_account_id', $allotmentReleaseOrderItem->chart_of_account_id)
            ->where('allotment_release_order_items.state', AroState::APPROVED)
            ->get() as $allotmentReleaseOrderItem) {
            $currentTotalAppropriation = AppropriationAdjustmentTransaction::selectRaw(
                'SUM(CASE WHEN appropriation_adjustment_transactions.state = ? THEN appropriation_adjustment_transactions.amount ELSE -appropriation_adjustment_transactions.amount END) AS remaining',
                [AppropriateAdjustmentTransactionState::ADD]
            )
                ->withoutGlobalScope(YearRecordScope::class)
                ->join('appropriation_adjustments', 'appropriation_adjustments.id', 'appropriation_adjustment_transactions.appropriation_adjustment_id')
                ->whereIn('appropriation_adjustment_transactions.state', [AppropriateAdjustmentTransactionState::ADD, AppropriateAdjustmentTransactionState::SUBTRACT])
                ->where('appropriation_adjustments.date_of_entry', '<=', $allotmentReleaseOrderItem->allotmentReleaseOrder->date_of_issue)
                ->where('appropriation_adjustments.chart_of_account_id', $allotmentReleaseOrderItem->chart_of_account_id)
                ->where('appropriation_adjustments.responsibility_center_id', $allotmentReleaseOrderItem->allotmentReleaseOrder->responsibility_center_id)
                ->where('appropriation_adjustments.year', $allotmentReleaseOrderItem->allotmentReleaseOrder->year)
                ->pluck('remaining')
                ->first();
            $allotmentReleaseOrderItem->total_appropriation = $currentTotalAppropriation;
            $allotmentReleaseOrderItem->net_program = bcadd($allotmentReleaseOrderItem->total_appropriation, $allotmentReleaseOrderItem->reserved, 2);
            $allotmentReleaseOrderItem->prior_release = $currentTotalRelease;
            $allotmentReleaseOrderItem->present_release = (bccomp($currentTotalAppropriation, $allotmentReleaseOrderItem->total_release) === -1)
                ? $currentTotalAppropriation
                : $allotmentReleaseOrderItem->present_release;
            $currentTotalRelease += $allotmentReleaseOrderItem->present_release;
            $allotmentReleaseOrderItem->total_release = $currentTotalRelease;
            $allotmentReleaseOrderItem->balance_appropriation = $currentTotalAppropriation - $currentTotalRelease;
            $allotmentReleaseOrderItem->save();
        }
    }
}
