<?php

namespace App\AttributeAccessors;

use App\Enums\AppropriateAdjustmentTransactionState;
use App\Models\AppropriationAdjustment;
use App\Models\AppropriationAdjustmentTransaction;
use App\Models\AppropriationSource;

trait ChartOfAccountAttributeAccessor
{
    public function getResponsibilityCenterTotalAppropriationAmount($responsibilityCenterId, $dateRange = []): float
    {
        return $this->selectResponsibilityCenterAppropriationAmount($this->id, $responsibilityCenterId, $dateRange)
            ->pluck('remaining')
            ->first();
    }

    public function getResponsibilityCenterTotalAllotmentAmount($responsibilityCenterId, $dateRange = []): float
    {
        return object_get($this->selectResponsibilityCenterAllotmentAmount($this->id, $responsibilityCenterId, $dateRange)->first(), 'total_release', 0);
    }

    public function getResponsibilityCenterTotalObligationAmount($responsibilityCenterId, $dateRange = []): float
    {
        return $this->selectResponsibilityCenterObligationAmount($this->id, $responsibilityCenterId, $dateRange)->sum('amount');
    }

    public function getResponsibilityCenterBalanceAppropriationAmount($responsibilityCenterId, $dateRange = []): float
    {
        return $this->getResponsibilityCenterTotalAppropriationAmount($responsibilityCenterId, $dateRange)
            - $this->getResponsibilityCenterTotalAllotmentAmount($responsibilityCenterId, $dateRange);
    }

    public function getResponsibilityCenterBalanceAllotmentAmount($responsibilityCenterId, $dateRange = []): float
    {
        return $this->getResponsibilityCenterTotalAllotmentAmount($responsibilityCenterId, $dateRange)
            - $this->getResponsibilityCenterTotalObligationAmount($responsibilityCenterId, $dateRange);
    }

    public function getPriorReleaseAttribute(): float
    {
        return $this->allotmentReleaseOrderItems()->select('SUM(present_release)')->sum('present_release');
    }

    public function getResponsibilityCenterScbaaOriginalAmount($responsibilityCenterId): float
    {
        $originalAppropriationSourceId = object_get(AppropriationSource::select('id')
            ->whereYear('created_at', getSelectedYear())->first(), 'id', null);
        if ($originalAppropriationSourceId) {
            $appropriationAdjustmentId = object_get(AppropriationAdjustment::select('id')
                ->where('appropriation_source_id', $originalAppropriationSourceId)
                ->where('responsibility_center_id', $responsibilityCenterId)
                ->where('chart_of_account_id', $this->id)
                ->where('year', getSelectedYear())
                ->first(), 'id', null);

            $appropriationAdjustmentTransaction = AppropriationAdjustmentTransaction::where('appropriation_adjustment_id', $appropriationAdjustmentId)
                ->where('amount', '>', 0)->where('state', AppropriateAdjustmentTransactionState::ADD)->first();

            return object_get($appropriationAdjustmentTransaction, 'amount', 0);
        }
        return 0;
    }

    public function getResponsibilityCenterScbaaFinalAmount($responsibilityCenterId): float
    {
        return object_get(AppropriationAdjustment::where('responsibility_center_id', $responsibilityCenterId)
            ->where('chart_of_account_id', $this->id)->where('year', getSelectedYear())->first(), 'amount', 0);
    }

    public function getResponsibilityCenterSupplementalAmount(int $responsibilityCenterId, int $appropriationSourceId): float
    {
        $appropriationSource = AppropriationSource::find($appropriationSourceId);
        if ($appropriationSource) {
            return object_get($appropriationSource->appropriationAdjustments()
                ->select('amount')->where('chart_of_account_id', $this->id)
                ->where('responsibility_center_id', $responsibilityCenterId)->first(), 'amount', 0);
        }
        return 0;
    }
}
