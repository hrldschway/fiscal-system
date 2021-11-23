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

        $allotmentReleaseOrderItems = $chartOfAccount->allotmentReleaseOrderItems;
        
        $total_appropriation = $appropriationAdjustment->amount;
        $reserved = $allotmentReleaseOrderItems->sum('reserved');
        $net_program = $total_appropriation - $reserved;
        $prior_release = $allotmentReleaseOrderItems->sum('prior_release');
        $total_released = $prior_release + $allotmentReleaseOrderItems->sum('present_release');
        $balance_appropriation = $total_appropriation - $total_released;

        return [
            'total_appropriation' => $total_appropriation,
            'reserved' => $reserved,
            'net_program' => $net_program,
            'prior_release' => $prior_release,
            'total_released' => $total_released,
            'balance_appropriation' => $balance_appropriation,
        ];
    }
}