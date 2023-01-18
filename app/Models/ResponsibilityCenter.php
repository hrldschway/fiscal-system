<?php

namespace App\Models;

use App\Enums\CardState;
use App\Enums\ResponsibilityCenterType;
use App\Models\ResponsibilityCenterType as ModelsResponsibilityCenterType;
use App\QueryBuilders\ResponsibilityCenterQueryBuilder;
use BenSampo\Enum\Traits\CastsEnums;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;

class ResponsibilityCenter extends Model
{
    use CastsEnums, HasFactory;

    protected $fillable = [
        'responsibility_center_type_id',
        'code',
        'title',
        'acronym',
        'description',
        'type'
    ];

    protected $enumCasts = [
        'type' => ResponsibilityCenterType::class,
    ];

    public function newEloquentBuilder($query): ResponsibilityCenterQueryBuilder
    {
        return new ResponsibilityCenterQueryBuilder($query);
    }

    protected function getFullTitleAttribute()
    {
        return $this->code . ($this->title ? ' (' . $this->title . ')' : null);
    }

    public function employee()
    {
        return $this->hasOne(Employee::class);
    }

    public function cards()
    {
        return $this->hasMany(Card::class);
    }

    public function scopeSearchResponsibilityCenters($query, $searchQuery = '')
    {
        return $this->selectResponsibilityCenters($searchQuery);
    }

    public function allotmentReleaseOrders()
    {
        return $this->hasMany(AllotmentReleaseOrder::class);
    }

    public function augmentations()
    {
        return $this->hasMany(Augmentation::class, 'source_responsibility_center_id');
    }

    public function responsibilityCenterType()
    {
        return $this->belongsTo(ModelsResponsibilityCenterType::class);
    }

    public function fundAccountItems()
    {
        return $this->hasMany(FundAccountItem::class);
    }

    public function appropriationAdjustments()
    {
        return $this->hasMany(AppropriationAdjustment::class);
    }

    public function getAllotmentClassIdsAttribute()
    {
        return $this->selectAllotmentClassIds($this->id)
            ->pluck('allotment_class_id');
    }

    public function getAllotmentClassWithChartOfAccounts($allotmentClassId = null, $dateRange = ['startDate' => null, 'endDate' => null])
    {
        $allotmentClassId = AllotmentClass::where('id', $allotmentClassId)->exists() ? $allotmentClassId : null;

        $dateRange = checkIfValidDate($dateRange['startDate']) && checkIfValidDate($dateRange['endDate'])
            ? ['startDate' => $dateRange['startDate'], 'endDate' => $dateRange['endDate']] : [];

        $allotmentClasses = ChartOfAccount::withResponsibilityCenter(
            $this->id,
            $allotmentClassId,
            $dateRange
        )->get()->groupBy('allotment_class_id');

        return $allotmentClasses;
    }

    public function getAllotmentClasses($dateRange)
    {
        $isValidDateRange = checkIfValidDate(Arr::get($dateRange, 'startDate')) && checkIfValidDate(Arr::get($dateRange, 'endDate'));
        $chartOfAccounts = ChartOfAccount::select('chart_of_accounts.id', 'chart_of_accounts.name', 'chart_of_accounts.code')
            ->selectRaw('allotment_classes.class as allotment_class')
            ->selectSub(function ($query) use ($dateRange, $isValidDateRange) {
                $query->from('appropriation_adjustments')->selectRaw('SUM(IFNULL(amount, 0))')
                    ->whereRaw('`chart_of_accounts`.`id` = `appropriation_adjustments`.`chart_of_account_id`')
                    ->where('responsibility_center_id', $this->id)
                    ->when($isValidDateRange, function ($query) use ($dateRange) {
                        $query->whereBetween('date_of_entry', [$dateRange['startDate'], $dateRange['endDate']]);
                    });
            }, 'appropriation')
            ->selectSub(function ($query) use ($dateRange, $isValidDateRange) {
                $query->from('allotment_release_order_items')->selectRaw('IFNULL(total_release, 0) as total_release')
                    ->whereRaw('`chart_of_accounts`.`id` = `allotment_release_order_items`.`chart_of_account_id`')
                    ->where('present_release', '>', 0)
                    ->whereExists(function ($query) use ($dateRange, $isValidDateRange) {
                        $query->from('allotment_release_orders')
                            ->whereRaw('`allotment_release_orders`.`id` = `allotment_release_order_items`.`allotment_release_order_id`')
                            ->where('responsibility_center_id', $this->id)
                            ->when($isValidDateRange, function ($query) use ($dateRange) {
                                $query->whereBetween('date_of_issue', [$dateRange['startDate'], $dateRange['endDate']]);
                            });
                    })->orderByDesc('created_at')->limit(1);
            }, 'allotment')
            ->selectSub(function ($query) use ($dateRange, $isValidDateRange) {
                $query->from('card_items')->selectRaw('SUM(IFNULL(amount, 0))')
                    ->whereRaw('`chart_of_accounts`.`id` = `card_items`.`chart_of_account_id`')
                    ->whereExists(function ($query) use ($dateRange, $isValidDateRange) {
                        $query->from('cards')
                            ->whereRaw('`cards`.`id` = `card_items`.`card_id`')
                            ->whereIn('state', [CardState::INPROGRESS, CardState::APPROVED])
                            ->where('responsibility_center_id', $this->id)
                            ->when($isValidDateRange, function ($query) use ($dateRange) {
                                $query->whereDate('created_at', '>=', $dateRange['startDate'])
                                    ->whereDate('created_at', '<=', $dateRange['endDate']);
                            });
                    });
            }, 'obligation')
            ->selectRaw('(SELECT IFNULL(appropriation, 0) - IFNULL(allotment, 0)) as appropriation_balance')
            ->selectRaw('(SELECT IFNULL(allotment, 0) - IFNULL(obligation, 0)) as allotment_balance')
            ->join('allotment_classes', 'chart_of_accounts.allotment_class_id', '=', 'allotment_classes.id')
            ->where(function ($query) use ($dateRange, $isValidDateRange) {
                return $query->whereHas('cardItems', function ($query) use ($dateRange, $isValidDateRange) {
                    $query->whereHas('card', function ($query) use ($dateRange, $isValidDateRange) {
                        $query->where('responsibility_center_id', $this->id)
                            ->when($isValidDateRange, function ($query) use ($dateRange) {
                                $query->whereDate('created_at', '>=', $dateRange['startDate'])
                                    ->whereDate('created_at', '<=', $dateRange['endDate']);
                            });
                    });
                })->orWhereHas('allotmentReleaseOrderItems', function ($query) use ($dateRange, $isValidDateRange) {
                    $query->whereHas('allotmentReleaseOrder', function ($query) use ($dateRange, $isValidDateRange) {
                        $query->where('responsibility_center_id', $this->id)
                            ->when($isValidDateRange, function ($query) use ($dateRange) {
                                $query->whereBetween('date_of_issue', [$dateRange['startDate'], $dateRange['endDate']]);
                            });
                    });
                })->orWhereHas('appropriationAdjustments', function ($query) use ($dateRange, $isValidDateRange) {
                    $query->where('responsibility_center_id', $this->id)
                        ->when($isValidDateRange, function ($query) use ($dateRange) {
                            $query->whereBetween('date_of_entry', [$dateRange['startDate'], $dateRange['endDate']]);
                        });
                });
            })->orderBy('chart_of_accounts.id')->orderBy('allotment_classes.id');
        return $chartOfAccounts->get()->groupBy('allotment_class');
    }
}
