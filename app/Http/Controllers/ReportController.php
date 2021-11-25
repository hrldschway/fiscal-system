<?php

namespace App\Http\Controllers;

use App\Models\ResponsibilityCenter;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function saaobIndex()
    {
        return view('report.saaob.index');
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
}
