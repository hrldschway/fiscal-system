<?php

namespace App\Services;

use App\Enums\AroState;
use App\Models\AppropriationAdjustment;
use App\Models\ChartOfAccount;
use App\Models\ResponsibilityCenter;

class AppropriationAdjustmentService
{
    public function status($appropriation_adjustment_id, $chart_of_account_id, ResponsibilityCenter $responsibilityCenter)
    {
        $appropriationAdjustment = AppropriationAdjustment::find($appropriation_adjustment_id);

        $chartOfAccount = ChartOfAccount::find($chart_of_account_id)
            ->whereHas('appropriationAdjustments', function ($query) use ($appropriationAdjustment) {
                $query->where('id', $appropriationAdjustment->id);
            })->first();

        $allotmentReleaseOrderItem = $chartOfAccount->allotmentReleaseOrderItems()
            ->whereHas('allotmentReleaseOrder', function ($query) use ($responsibilityCenter) {
                $query->where('responsibility_center_id', $responsibilityCenter->id);
            })->where('state', AroState::APPROVED)->where('present_release', '>', 0)
            ->latest()->first();

        if ($allotmentReleaseOrderItem) {
            $total_appropriation = $allotmentReleaseOrderItem->total_appropriation;
            $reserved = $allotmentReleaseOrderItem->reserved;
            $net_program = $total_appropriation - $reserved;
            $prior_release = $allotmentReleaseOrderItem->prior_release;
            $present_release = $allotmentReleaseOrderItem->present_release;
            $total_release = $prior_release + $allotmentReleaseOrderItem->present_release;
            $balance_appropriation = $total_appropriation - $total_release;

            return [
                'total_appropriation' => $total_appropriation,
                'reserved' => $reserved,
                'net_program' => $net_program,
                'prior_release' => $prior_release,
                'present_release' => $present_release,
                'total_release' => $total_release,
                'balance_appropriation' => $balance_appropriation,
            ];
        } else {
            return [
                'total_appropriation' => 0,
                'reserved' => 0,
                'net_program' => 0,
                'prior_release' => 0,
                'present_release' => 0,
                'total_release' => 0,
                'balance_appropriation' => 0,
            ];
        }
    }
}
