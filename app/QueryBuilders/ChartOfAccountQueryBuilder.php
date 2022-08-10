<?php

namespace App\QueryBuilders;

use App\Enums\CardState;
use App\Models\AllotmentReleaseOrderItem;
use App\Models\AppropriationAdjustment;
use App\Models\CardItem;
use Illuminate\Database\Eloquent\Builder;

class ChartOfAccountQueryBuilder extends Builder
{
    public function selectChartOfAccounts($search = null): Builder
    {
        return $this->where('name', 'LIKE', '%' . $search . '%')
            ->OrWhere('code', 'LIKE', '%' . $search . '%')
            ->orWhereHas('allotmentClass', function ($query) use ($search) {
                $query->where('code', 'LIKE', '%' . $search . '%');
                $query->orWhere('acronym', 'LIKE', '%' . $search . '%');
                $query->orWhere('class', 'LIKE', '%' . $search . '%');
            })->orWhereHas('revision', function ($query) use ($search) {
                $query->where('title', 'LIKE', '%' . $search . '%');
                $query->orWhere('year', 'LIKE', '%' . $search . '%');
            });
    }

    public function selectWithResponsibilityCenter($responsibilityCenterId, $allotmentClassId = null, $dateRange = []): Builder
    {
        return $this->when($allotmentClassId, function ($query) use ($allotmentClassId) {
            $query->where('allotment_class_id', $allotmentClassId);
        })->where(function ($query) use ($responsibilityCenterId, $dateRange) {
            return $query->whereHas('cardItems', function ($query) use ($responsibilityCenterId, $dateRange) {
                $query->whereHas('card', function ($query) use ($responsibilityCenterId, $dateRange) {
                    $query->where('responsibility_center_id', $responsibilityCenterId)
                        ->when(!empty($dateRange) && $dateRange['startDate'] && $dateRange['endDate'], function ($query) use ($dateRange) {
                            $query->whereDate('created_at', '>=', $dateRange['startDate'])
                                ->whereDate('created_at', '<=', $dateRange['endDate']);
                        });
                });
            })->orWhereHas('allotmentReleaseOrderItems', function ($query) use ($responsibilityCenterId, $dateRange) {
                $query->whereHas('allotmentReleaseOrder', function ($query) use ($responsibilityCenterId, $dateRange) {
                    $query->where('responsibility_center_id', $responsibilityCenterId)
                        ->when(!empty($dateRange) && $dateRange['startDate'] && $dateRange['endDate'], function ($query) use ($dateRange) {
                            $query->whereBetween('date_of_issue', [$dateRange['startDate'], $dateRange['endDate']]);
                        });
                });
            })->orWhereHas('appropriationAdjustments', function ($query) use ($responsibilityCenterId, $dateRange) {
                $query->where('responsibility_center_id', $responsibilityCenterId)
                    ->when(!empty($dateRange) && $dateRange['startDate'] && $dateRange['endDate'], function ($query) use ($dateRange) {
                        $query->whereBetween('date_of_entry', [$dateRange['startDate'], $dateRange['endDate']]);
                    });
            });
        });
    }

    public function selectResponsibilityCenterAppropriationAmount($chartOfAccountId, $responsibilityCenterId, $dateRange = []): Builder
    {
        return AppropriationAdjustment::where('chart_of_account_id', $chartOfAccountId)
            ->selectRaw('SUM(amount) as amount')
            ->where('responsibility_center_id', $responsibilityCenterId)
            ->when(!empty($dateRange) && $dateRange['startDate'] && $dateRange['endDate'], function ($query) use ($dateRange) {
                $query->whereBetween('date_of_entry', [$dateRange['startDate'], $dateRange['endDate']]);
            });
    }

    public function selectResponsibilityCenterAllotmentAmount($chartOfAccountId, $responsibilityCenterId, $dateRange = []): Builder
    {
        return AllotmentReleaseOrderItem::where('chart_of_account_id', $chartOfAccountId)
            ->select('total_release')->where('present_release', '>', 0)
            ->whereHas('allotmentReleaseOrder', function ($query) use ($responsibilityCenterId, $dateRange) {
                $query->where('responsibility_center_id', $responsibilityCenterId)
                    ->when(!empty($dateRange) && $dateRange['startDate'] && $dateRange['endDate'], function ($query) use ($dateRange) {
                        $query->whereBetween('date_of_issue', [$dateRange['startDate'], $dateRange['endDate']]);
                    });
            })->latest()->limit(1);
    }

    public function selectResponsibilityCenterObligationAmount($chartOfAccountId, $responsibilityCenterId, $dateRange = [])
    {
        return CardItem::selectRaw('SUM(amount) as amount')->where('chart_of_account_id', $chartOfAccountId)
            ->whereHas('card', function ($query) use ($responsibilityCenterId, $dateRange) {
                $query->where('responsibility_center_id', $responsibilityCenterId)
                    ->whereIn('state', [CardState::INPROGRESS, CardState::APPROVED])
                    ->when(!empty($dateRange) && $dateRange['startDate'] && $dateRange['endDate'], function ($query) use ($dateRange) {
                        $query->whereDate('created_at', '>=', $dateRange['startDate'])
                            ->whereDate('created_at', '<=', $dateRange['endDate']);
                    });
            });
    }
}
