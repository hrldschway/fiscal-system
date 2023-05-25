<?php

namespace App\Models;

use App\Enums\AppropriateAdjustmentTransactionState;
use App\Enums\AroState;
use App\Enums\CardState;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class ResponsibilityCenterType extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    public function responsibilityCenters()
    {
        return $this->hasMany(ResponsibilityCenter::class);
    }

    public function scopeSearchResponsibilityCenterTypes($query, $search = '')
    {
        return $query->where('name', 'LIKE', '%' . $search . '%');
    }

    public function getResponsibilityCentersByFundAccount(?string $fundAccountId, $dateRange = [])
    {
        $responsibilityCenters = ResponsibilityCenter::select(
            'responsibility_centers.id',
            'responsibility_centers.code',
            'responsibility_centers.title',
            'responsibility_center_types.name as responsibility_center_type',
        )->join('responsibility_center_types', 'responsibility_center_types.id', '=', 'responsibility_centers.responsibility_center_type_id')
            ->whereExists(function ($query) use ($dateRange) {
                $isValidDateRange = checkIfValidDate(Arr::get($dateRange, 'startDate')) && checkIfValidDate(Arr::get($dateRange, 'endDate'));
                $query->from('chart_of_accounts')->selectRaw('1')
                    ->where(function ($query) use ($dateRange, $isValidDateRange) {
                        $query->whereExists(function ($query) use ($dateRange, $isValidDateRange) {
                            $query->from('appropriation_adjustments')->selectRaw('1')
                                ->where('appropriation_adjustments.amount', '>', 0)
                                ->whereRaw('`chart_of_accounts`.`id` = `appropriation_adjustments`.`chart_of_account_id`')
                                ->whereRaw('`appropriation_adjustments`.`responsibility_center_id` = `responsibility_centers`.`id`')
                                ->when($isValidDateRange, function ($query) use ($dateRange) {
                                    $query->whereBetween('date_of_entry', [$dateRange['startDate'], $dateRange['endDate']]);
                                })->limit(1);
                        })->orWhereExists(function ($query) use ($dateRange, $isValidDateRange) {
                            $query->from('allotment_release_order_items')->selectRaw('1')
                                ->whereRaw('`chart_of_accounts`.`id` = `allotment_release_order_items`.`chart_of_account_id`')
                                ->where('present_release', '>', 0)
                                ->whereExists(function ($query) use ($dateRange, $isValidDateRange) {
                                    $query->from('allotment_release_orders')->selectRaw('1')
                                        ->whereRaw('`allotment_release_orders`.`id` = `allotment_release_order_items`.`allotment_release_order_id`')
                                        ->whereRaw('`allotment_release_orders`.`responsibility_center_id` = `responsibility_centers`.`id`')
                                        ->when($isValidDateRange, function ($query) use ($dateRange) {
                                            $query->whereBetween('date_of_issue', [$dateRange['startDate'], $dateRange['endDate']]);
                                        })->limit(1);
                                })->limit(1);
                        })->orWhereExists(function ($query) use ($dateRange, $isValidDateRange) {
                            $query->from('card_items')->selectRaw('1')
                                ->where('card_items.amount', '>', 0)
                                ->whereRaw('`chart_of_accounts`.`id` = `card_items`.`chart_of_account_id`')
                                ->whereExists(function ($query) use ($dateRange, $isValidDateRange) {
                                    $query->from('cards')->selectRaw('1')
                                        ->whereRaw('`cards`.`id` = `card_items`.`card_id`')
                                        ->whereIn('state', [CardState::INPROGRESS, CardState::APPROVED])
                                        ->whereRaw('`cards`.`responsibility_center_id` = `responsibility_centers`.`id`')
                                        ->when($isValidDateRange, function ($query) use ($dateRange) {
                                            $query->whereDate('created_at', '>=', $dateRange['startDate'])
                                                ->whereDate('created_at', '<=', $dateRange['endDate']);
                                        })->limit(1);
                                })->limit(1);
                        });
                    })->limit(1);
            })->when(FundAccount::where('id', $fundAccountId)->exists(), function ($query) use ($fundAccountId) {
                $query->whereIn(
                    'responsibility_centers.id',
                    FundAccountItem::select('responsibility_center_id')->distinct()
                        ->where('fund_account_id', $fundAccountId)->pluck('responsibility_center_id')
                );
            })->where('responsibility_center_type_id', $this->id);
        return $responsibilityCenters->get();
    }

    public function getResponsibilityCentersWithSaaob($dateRange = [], $fundAccountId = null)
    {
        $startDate = checkIfValidDate(Arr::get($dateRange, 0)) ? Arr::get($dateRange, 0) : getSelectedYear() . '-01-01';
        $endDate = checkIfValidDate(Arr::get($dateRange, 1)) ? Arr::get($dateRange, 1) : getSelectedYear() . '-12-31';
        $responsibilityCenters = DB::table('responsibility_centers as rc')
            ->select(
                'rc.title as responsibility_center_title',
                'rc.code as responsibility_center_code',
                'ac.class as allotment_class',
                'coa.code as chart_of_account_code',
                'coa.name as chart_of_account_name'
            )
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
                    ->whereRaw('`aa`.`responsibility_center_id` = `rc`.`id`')
                    ->whereBetween('aa.date_of_entry', [$startDate, $endDate]);
            }, 'appropriation')
            ->selectSub(function ($query) use ($startDate, $endDate) {
                $query->from('allotment_release_order_items as aroi')
                    ->selectRaw('IFNULL(MAX(total_release), 0) as allotment')
                    ->whereRaw('`coa`.`id` = `aroi`.`chart_of_account_id`')
                    ->where('aroi.present_release', '>', 0)
                    ->where('aroi.state', AroState::APPROVED)
                    ->whereExists(function ($query) use ($startDate, $endDate) {
                        $query->from('allotment_release_orders as aro')
                            ->whereRaw('`aro`.`id` = `aroi`.`allotment_release_order_id`')
                            ->whereRaw('`aro`.`responsibility_center_id` = `rc`.`id`')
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
                            ->whereRaw('`cards`.`responsibility_center_id` = `rc`.`id`')
                            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
                    });
            }, 'obligation')
            ->selectRaw('(SELECT IFNULL(appropriation, 0) - IFNULL(allotment, 0)) as appropriation_balance')
            ->selectRaw('(SELECT IFNULL(allotment, 0) - IFNULL(obligation, 0)) as allotment_balance')
            ->crossJoin('chart_of_accounts as coa')
            ->join('allotment_classes as ac', 'ac.id', 'coa.allotment_class_id')
            ->where('rc.responsibility_center_type_id', $this->id)
            ->when(FundAccount::where('id', $fundAccountId)->exists(), function ($query) use ($fundAccountId) {
                $query->whereIn(
                    'rc.id',
                    FundAccountItem::select('responsibility_center_id')->distinct()
                        ->where('fund_account_id', $fundAccountId)->pluck('responsibility_center_id')
                );
            })
            ->groupBy(
                'responsibility_center_title',
                'responsibility_center_code',
                'allotment_class',
                'chart_of_account_code',
                'chart_of_account_name',
                'rc.id',
                'ac.id',
                'coa.id'
            )
            ->havingRaw('appropriation > 0')
            ->orderBy('rc.id')->orderBy('ac.id')->orderBy('coa.id');

        $responsibilityCenters = $responsibilityCenters->get();
        $totalResponsibilityCenterType = [
            'chart_of_account_name' => Str::upper('TOTAL ' . $this->name),
            'appropriation' => $responsibilityCenters->sum('appropriation'),
            'allotment' => $responsibilityCenters->sum('allotment'),
            'obligation' => $responsibilityCenters->sum('obligation'),
            'appropriation_balance' => $responsibilityCenters->sum('appropriation_balance'),
            'allotment_balance' => $responsibilityCenters->sum('allotment_balance')
        ];
        $responsibilityCenters = $responsibilityCenters->groupBy('responsibility_center_title');
        $groupedByResponsibilityCenters = $responsibilityCenters->map(function ($responsibilityCenter, $responsibilityCenterTitle) {
            $groupedByAllotmentClass = $responsibilityCenter->groupBy('allotment_class');
            $groupedByAllotmentClass->map(function ($chartOfAccounts, $key) {
                $chartOfAccounts->push(
                    json_decode(
                        json_encode([
                            'chart_of_account_name' => Str::upper('TOTAL ' . $key),
                            'appropriation' => $chartOfAccounts->sum('appropriation'),
                            'allotment' => $chartOfAccounts->sum('allotment'),
                            'obligation' => $chartOfAccounts->sum('obligation'),
                            'appropriation_balance' => $chartOfAccounts->sum('appropriation_balance'),
                            'allotment_balance' => $chartOfAccounts->sum('allotment_balance')
                        ])
                    )
                );
            });
            $groupedByAllotmentClass->put(
                'Total',
                json_decode(
                    json_encode([
                        'responsibility_center_title' => $responsibilityCenterTitle,
                        'responsibility_center_code' => object_get($responsibilityCenter->first(), 'responsibility_center_code'),
                        'chart_of_account_name' => Str::upper('TOTAL ' . $responsibilityCenterTitle),
                        'appropriation' => $responsibilityCenter->sum('appropriation'),
                        'allotment' => $responsibilityCenter->sum('allotment'),
                        'obligation' => $responsibilityCenter->sum('obligation'),
                        'appropriation_balance' => $responsibilityCenter->sum('appropriation_balance'),
                        'allotment_balance' => $responsibilityCenter->sum('allotment_balance')
                    ])
                )
            );
            return $groupedByAllotmentClass;
        });
        $groupedByResponsibilityCenters->put('Total', json_decode(json_encode($totalResponsibilityCenterType)));
        return $groupedByResponsibilityCenters;
    }
}
