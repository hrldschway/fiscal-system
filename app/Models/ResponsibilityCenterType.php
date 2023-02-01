<?php

namespace App\Models;

use App\Enums\CardState;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;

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
}
