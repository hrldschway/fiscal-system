<?php

namespace App\Http\Controllers;

use App\Models\AllotmentClass;
use App\Models\ResponsibilityCenter;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function saaobIndex()
    {
        return view('report.saaob.index');
    }

    public function summaryOfAllotmentReleases()
    {
        return view('report.statement-of-allotment-releases');
    }

    public function responsiblityCenters(Request $request)
    {
        $responsibilityCenters = ResponsibilityCenter::query();
        $responsibilityCenters->select('id')
            ->selectRaw("CONCAT(
                IFNULL(code, ''),
                IF(title IS NULL, '',
                CONCAT(' (', title , ')')))
                as text");
        if($request->search) {
            $responsibilityCenters->where('code', 'LIKE', '%' . $request->search . '%')
                ->orWhere('title', 'LIKE', '%' . $request->search . '%');
        }
        $responsibilityCenters = $responsibilityCenters->paginate(5);

        return response()->json([
            'results' => $responsibilityCenters->items(),
            'hasMorePages' => $responsibilityCenters->hasMorePages()
        ]);
    }

    public function allotmentClasses(Request $request)
    {
        $allotmentClasses = AllotmentClass::query();
        $allotmentClasses->select('id', 'class as text');
        if($request->search) {
            $allotmentClasses->where('class', 'LIKE', '%' . $request->search . '%');
        }
        $allotmentClasses = $allotmentClasses->paginate(5);

        return response()->json([
            'results' => collect($allotmentClasses->items())->prepend(['id' => '', 'text' => 'All'])->toArray(),
            'hasMorePages' => $allotmentClasses->hasMorePages()
        ]);
    }

    public function appropriationSources()
    {
        return view('report.appropriation-source');
    }
    
    public function accounting()
    {
        return view('report.accounting.index');
    }
}
