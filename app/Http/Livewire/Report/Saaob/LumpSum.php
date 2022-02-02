<?php

namespace App\Http\Livewire\Report\Saaob;

use App\Models\ChartOfAccount;
use App\Models\ResponsibilityCenter;
use App\Models\ResponsibilityCenterType;
use App\Models\SaaobReport;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class LumpSum extends Component
{
    public $responsibilityCenterTypeId;

    public static function getAllotmentClasses(ResponsibilityCenter $responsibilityCenter)
    {
        DB::select('CALL prepareSaaobCoaSP(?, ?)', [$responsibilityCenter->id, getSelectedYear()]);
        $chartOfAccountIds = SaaobReport::distinct('chart_of_account_id')->pluck('id');
        return ChartOfAccount::whereIn('id', $chartOfAccountIds)->get()->groupBy('allotment_class_id');
    }

    public function getResponsibilityCenterType()
    {
        $responsibilityCenterType = ResponsibilityCenterType::find($this->responsibilityCenterTypeId);
        if ($responsibilityCenterType) $responsibilityCenterType->responsibilityCenters;
        return $responsibilityCenterType;
    }

    public function render()
    {
        $responsibilityCenterType = $this->getResponsibilityCenterType();
        return view('livewire.report.saaob.lump-sum', compact('responsibilityCenterType'));
    }
}
