<?php

namespace App\Services;

use App\Models\AppropriationAdjustment;
use App\Models\ChartOfAccount;

class AppropriationAdjustmentService
{
    public function status($appropriation_adjustment_id, $chart_of_account_id)
    {
        $appropriationAdjustment = AppropriationAdjustment::find($appropriation_adjustment_id);

        $chartOfAccount = ChartOfAccount::find($chart_of_account_id)
            ->whereHas('appropriationAdjustments', function ($query) use ($appropriationAdjustment) {
                $query->where('id', $appropriationAdjustment->id);
            })->first();

        $allotmentReleaseOrderItem = $chartOfAccount->allotmentReleaseOrderItems()->latest()->first();

        $total_appropriation = $appropriationAdjustment->amount;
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
    }
}