<?php

namespace App\Models;

use App\Enums\CardState;
use App\Enums\ResponsibilityCenterType;
use App\Enums\AppropriateAdjustmentTransactionState;
use App\Enums\AroState;
use App\Models\ResponsibilityCenterType as ModelsResponsibilityCenterType;
use App\QueryBuilders\ResponsibilityCenterQueryBuilder;
use BenSampo\Enum\Traits\CastsEnums;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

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

    public function getAllotmentClasses($dateRange = [], $allotmentClassId = null)
    {
        $startDate = checkIfValidDate(Arr::get($dateRange, 0)) ? Arr::get($dateRange, 0) : getSelectedYear() . '-01-01';
        $endDate = checkIfValidDate(Arr::get($dateRange, 1)) ? Arr::get($dateRange, 1) : getSelectedYear() . '-12-31';
        $chartOfAccounts = DB::table('chart_of_accounts as coa')
            ->select('coa.id', 'coa.name', 'coa.code', 'ac.class as allotment_class')
            ->selectSub(function ($query) use ($startDate, $endDate) {
                $query->from('appropriation_adjustments as aa')
                    ->selectRaw(
                        'COALESCE(SUM(CASE WHEN aat.state = ? THEN aat.amount ELSE -aat.amount END), 0) AS appropriation',
                        [AppropriateAdjustmentTransactionState::ADD]
                    )
                    ->leftJoin('appropriation_adjustment_transactions as aat', function ($leftJoin) {
                        $leftJoin->on('aat.appropriation_adjustment_id', 'aa.id')
                            ->whereIn(
                                'aat.state',
                                [
                                    AppropriateAdjustmentTransactionState::ADD,
                                    AppropriateAdjustmentTransactionState::SUBTRACT
                                ]
                            );
                    })
                    ->whereRaw('`coa`.`id` = `aa`.`chart_of_account_id`')
                    ->where('aa.responsibility_center_id', $this->id)
                    ->whereBetween('aa.date_of_entry', [$startDate, $endDate]);
            }, 'appropriation')
            ->selectSub(function ($query) use ($startDate, $endDate) {
                $query->from('allotment_release_order_items as aroi')
                    ->selectRaw('COALESCE(MAX(total_release), 0) as allotment')
                    ->whereRaw('`coa`.`id` = `aroi`.`chart_of_account_id`')
                    ->where('aroi.present_release', '>', 0)
                    ->where('aroi.state', AroState::APPROVED)
                    ->whereExists(function ($query) use ($startDate, $endDate) {
                        $query->from('allotment_release_orders as aro')
                            ->whereRaw('`aro`.`id` = `aroi`.`allotment_release_order_id`')
                            ->where('aro.responsibility_center_id', $this->id)
                            ->whereBetween('aro.date_of_issue', [$startDate, $endDate]);
                    });
            }, 'allotment')
            ->selectSub(function ($query) use ($startDate, $endDate) {
                $query->from('card_items')->selectRaw('COALESCE(SUM(card_items.amount), 0)')
                    ->whereRaw('`coa`.`id` = `card_items`.`chart_of_account_id`')
                    ->whereExists(function ($query) use ($startDate, $endDate) {
                        $query->from('cards')
                            ->whereIn('state', [CardState::INPROGRESS, CardState::APPROVED])
                            ->whereRaw('`cards`.`id` = `card_items`.`card_id`')
                            ->where('cards.responsibility_center_id', $this->id)
                            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
                    });
            }, 'obligation')
            ->selectRaw('(SELECT IFNULL(appropriation, 0) - IFNULL(allotment, 0)) as appropriation_balance')
            ->selectRaw('(SELECT IFNULL(allotment, 0) - IFNULL(obligation, 0)) as allotment_balance')
            ->join('allotment_classes as ac', 'ac.id', 'coa.allotment_class_id')
            ->groupBy('ac.id', 'coa.id', 'coa.name', 'coa.code', 'ac.class')
            ->having('appropriation', '>', 0)
            ->when(AllotmentClass::where('id', $allotmentClassId)->exists(), function ($query) use ($allotmentClassId) {
                $query->where('coa.allotment_class_id', $allotmentClassId);
            });

        $chartOfAccounts = $chartOfAccounts->get();
        $groupedByAllotmentClass = $chartOfAccounts->groupBy('allotment_class');
        $groupedByAllotmentClass->map(function ($chartOfAccounts, $key) {
            $chartOfAccounts->push(
                json_decode(
                    json_encode([
                        'name' => Str::upper('TOTAL ' . $key),
                        'appropriation' => $chartOfAccounts->sum('appropriation'),
                        'allotment' => $chartOfAccounts->sum('allotment'),
                        'obligation' => $chartOfAccounts->sum('obligation'),
                        'appropriation_balance' => $chartOfAccounts->sum('appropriation_balance'),
                        'allotment_balance' => $chartOfAccounts->sum('allotment_balance')
                    ])
                )
            );
        });
        $groupedByAllotmentClass->push(
            json_decode(
                json_encode([
                    'name' => Str::upper('TOTAL ' . $this->title),
                    'appropriation' => $chartOfAccounts->sum('appropriation'),
                    'allotment' => $chartOfAccounts->sum('allotment'),
                    'obligation' => $chartOfAccounts->sum('obligation'),
                    'appropriation_balance' => $chartOfAccounts->sum('appropriation_balance'),
                    'allotment_balance' => $chartOfAccounts->sum('allotment_balance')
                ])
            )
        );
        return $groupedByAllotmentClass;
    }
}
