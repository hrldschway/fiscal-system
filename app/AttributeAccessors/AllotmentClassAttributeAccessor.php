<?php

namespace App\AttributeAccessors;

use App\Models\AppropriationAdjustment;
use App\Models\AppropriationSource;
use App\Models\ChartOfAccount;

trait AllotmentClassAttributeAccessor
{
    protected function getFullTitleAttribute()
    {
        return $this->code . ($this->class ? ' (' . $this->class . ')' : null);
    }

    public function scopeSearchAllotmentClasses($query, $searchQuery = '')
    {
        return $query->selectAllotmentClasses($searchQuery);
    }

    public function getResponsibilityCenterScbaaOriginalAmount(int $allotmentClassId, int $responsibilityCenterId): float
    {
        $originalAppropriationSource = AppropriationSource::select('id')
            ->whereYear('created_at', getSelectedYear())->first();

        if ($originalAppropriationSource) {
            $chartOfAccountIds = $originalAppropriationSource->appropriationAdjustments()
                ->select('chart_of_account_id')->distinct('chart_of_account_id')
                ->pluck('chart_of_account_id');

            $allotmentClassChartOfAccounts = ChartOfAccount::where('allotment_class_id', $allotmentClassId)
                ->whereIn('id', $chartOfAccountIds)->get();

            $totalAmount = 0;
            foreach ($allotmentClassChartOfAccounts as $allotmentClassChartOfAccount) {
                $totalAmount += $allotmentClassChartOfAccount->getResponsibilityCenterScbaaOriginalAmount($responsibilityCenterId);
            }

            return $totalAmount;
        }

        return 0;
    }

    public function getResponsibilityCenterScbaaFinalAmount(int $responsibilityCenterId): float
    {
        return AppropriationAdjustment::selectRaw('sum(amount) as amount)')
            ->where('responsibility_center_id', $responsibilityCenterId)
            ->whereHas('chartOfAccount', function ($query) {
                $query->where('allotment_class_id', $this->id);
            })->where('year', getSelectedYear())->sum('amount');
    }

    public function getResponsibilityCenterSupplementalAmount(int $responsibilityCenterId, int $appropriationSourceId): float
    {
        $appropriationSource = AppropriationSource::find($appropriationSourceId);
        if ($appropriationSource) {
            return $appropriationSource->appropriationAdjustments()
                ->select('amount')->whereHas('chartOfAccount', function ($query) {
                    $query->where('allotment_class_id', $this->id);
                })->where('year', getSelectedYear())
                ->where('responsibility_center_id', $responsibilityCenterId)
                ->sum('amount');
        }
        return 0;
    }
}
