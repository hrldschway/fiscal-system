<?php

namespace App\Exports;

use App\Exports\Sheets\SaaobLumpSumSheet;
use App\Models\FundAccount;
use App\Models\FundAccountItem;
use App\Models\ResponsibilityCenter;
use App\Models\ResponsibilityCenterType;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class SaaobLumpSumExport implements ShouldQueue, WithMultipleSheets
{
    use Exportable, Queueable;

    public $responsibilityCenterTypeId, $fundAccountId;
    public $startDate, $endDate;

    protected function getResponsibilityCenterTypes()
    {
        $responsibilityCenterTypes = ResponsibilityCenterType::select('id', 'name')
            ->when(ResponsibilityCenterType::where('id', $this->responsibilityCenterTypeId)->exists(), function ($query) {
                $query->where('id', $this->responsibilityCenterTypeId);
            })
            ->when(FundAccount::where('id', $this->fundAccountId)->exists(), function ($query) {
                $query->whereIn(
                    'id',
                    ResponsibilityCenter::select('responsibility_center_type_id')->distinct()
                        ->whereIn(
                            'id',
                            FundAccountItem::select('responsibility_center_id')->distinct()
                                ->where('fund_account_id', $this->fundAccountId)->pluck('responsibility_center_id')
                        )->pluck('responsibility_center_type_id')
                );
            })
            ->whereIn(
                'id',
                DB::table('responsibility_centers as rc')
                    ->select('rc.responsibility_center_type_id')->distinct()
                    ->crossJoin('chart_of_accounts as coa')
                    ->whereExists(function ($query) {
                        $query->from('appropriation_adjustments')
                            ->where('appropriation_adjustments.amount', '>', 0)
                            ->whereRaw('`appropriation_adjustments`.`chart_of_account_id` = `coa`.`id`')
                            ->whereRaw('`appropriation_adjustments`.`responsibility_center_id` = `rc`.`id`')
                            ->whereBetween('appropriation_adjustments.date_of_entry', [$this->startDate, $this->endDate]);
                    })->pluck('responsibility_center_type_id')
            );
        return $responsibilityCenterTypes->get();
    }

    public function forResponsibilityCenterType(?string $responsibilityCenterTypeId)
    {
        $this->responsibilityCenterTypeId = $responsibilityCenterTypeId;
        return $this;
    }

    public function forFundAccount(?string $fundAccountId)
    {
        $this->fundAccountId = $fundAccountId;
        return $this;
    }

    public function forStartDate(?string $startDate)
    {
        $this->startDate = $startDate;
        return $this;
    }

    public function forEndDate(?string $endDate)
    {
        $this->endDate = $endDate;
        return $this;
    }

    public function sheets(): array
    {
        $sheets = [];
        foreach ($responsibilityCenterTypes = $this->getResponsibilityCenterTypes() as $responsibilityCenterType) {
            $sheets[] = new SaaobLumpSumSheet($responsibilityCenterType, $this->startDate, $this->endDate);
        }
        return $sheets;
    }
}
