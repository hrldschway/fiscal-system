<?php

namespace App\Traits\AllotmentReleaseOrders;

use App\Enums\AroState;
use App\Models\AllotmentReleaseOrderItem;
use App\Models\AppropriationAdjustment;
use App\Scopes\YearRecordScope;

trait AllotmentReleaseOrderItemable
{
    public function updateAroItemAmounts(AllotmentReleaseOrderItem $allotmentReleaseOrderItem, string $action)
    {
        $responsibilityCenterId = $allotmentReleaseOrderItem->allotmentReleaseOrder()
            ->select('responsibility_center_id')
            ->pluck('responsibility_center_id')
            ->first();

        if (in_array($action, $allowedActions = ['Edit', 'Delete'])) {
            $currentTotalRelease = 0;
            switch ($action) {
                case 'Edit':
                    $currentTotalRelease = $allotmentReleaseOrderItem->present_release
                        ? (float) $allotmentReleaseOrderItem->total_release
                        : (float) AllotmentReleaseOrderItem::selectRaw('COALESCE(total_release, 0) AS current_release')
                            ->join(
                                'allotment_release_orders as aro',
                                'aro.id',
                                'allotment_release_order_items.allotment_release_order_id'
                            )
                            ->where('aro.responsibility_center_id', $responsibilityCenterId)
                            ->where('aro.year', getSelectedYear())
                            ->where('allotment_release_order_items.chart_of_account_id', $allotmentReleaseOrderItem->chart_of_account_id)
                            ->where('allotment_release_order_items.state', AroState::APPROVED)
                            ->where('allotment_release_order_items.id', '<', $allotmentReleaseOrderItem->id)
                            ->pluck('current_release')
                            ->first();
                    break;
                case 'Delete':
                    $currentTotalRelease = (float) AllotmentReleaseOrderItem::selectRaw('COALESCE(total_release, 0) AS current_release')
                        ->join(
                            'allotment_release_orders as aro',
                            'aro.id',
                            'allotment_release_order_items.allotment_release_order_id'
                        )
                        ->where('aro.responsibility_center_id', $responsibilityCenterId)
                        ->where('aro.year', getSelectedYear())
                        ->where('allotment_release_order_items.chart_of_account_id', $allotmentReleaseOrderItem->chart_of_account_id)
                        ->where('allotment_release_order_items.state', AroState::APPROVED)
                        ->where('allotment_release_order_items.id', '<', $allotmentReleaseOrderItem->id)
                        ->pluck('current_release')
                        ->first();
                    break;
            }
            foreach ($allotmentReleaseOrderItems = AllotmentReleaseOrderItem::selectRaw('allotment_release_order_items.*')
                ->join(
                    'allotment_release_orders as aro',
                    'aro.id',
                    'allotment_release_order_items.allotment_release_order_id'
                )
                ->where('aro.responsibility_center_id', $responsibilityCenterId)
                ->where('aro.year', getSelectedYear())
                ->where('allotment_release_order_items.chart_of_account_id', $allotmentReleaseOrderItem->chart_of_account_id)
                ->where('allotment_release_order_items.state', AroState::APPROVED)
                ->where('allotment_release_order_items.id', '>', $allotmentReleaseOrderItem->id)
                ->get() as $allotmentReleaseOrderItem) {
                $currentTotalAppropriation =  AppropriationAdjustment::selectRaw('COALESCE(SUM(amount), 0) as total_amount')
                    ->withoutGlobalScope(YearRecordScope::class)
                    ->where('chart_of_account_id', $allotmentReleaseOrderItem->chart_of_account_id)
                    ->where('responsibility_center_id', $responsibilityCenterId)
                    ->where('date_of_entry', '<=', $allotmentReleaseOrderItem->allotmentReleaseOrder->date_of_issue)
                    ->where('year', $allotmentReleaseOrderItem->allotmentReleaseOrder->year)
                    ->pluck('total_amount')
                    ->first();
                $allotmentReleaseOrderItem->total_appropriation = $currentTotalAppropriation;
                $allotmentReleaseOrderItem->prior_release = $currentTotalRelease;
                $currentTotalRelease += $allotmentReleaseOrderItem->present_release;
                $allotmentReleaseOrderItem->total_release = $currentTotalRelease;
                $allotmentReleaseOrderItem->balance_appropriation = $currentTotalAppropriation - $currentTotalRelease;
                $allotmentReleaseOrderItem->save();
            }
        }
    }
}
