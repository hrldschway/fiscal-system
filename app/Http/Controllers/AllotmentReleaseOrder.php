<?php

namespace App\Http\Controllers;

use App\Models\FunctionProgramProject;
use App\Models\ResponsibilityCenter;
use Illuminate\Http\Request;

class AllotmentReleaseOrder extends Controller
{
    public function index()
    {
        return view('allotmentReleaseOrder.index');
    }

    public function create()
    {
        return view('allotmentReleaseOrder.create');
    }

    public function getFunctionProgramProjects(Request $request)
    {
        $functionProgramProjects = FunctionProgramProject::query();
        $functionProgramProjects->select('id')
            ->selectRaw("CONCAT(
                IFNULL(code, ''),
                IF(name IS NULL, '',
                CONCAT(' (', name , ')')))
                as text");
        if($request->search) {
            $functionProgramProjects->where('code', 'LIKE', '%' . $request->search . '%')
                ->orWhere('title', 'LIKE', '%' . $request->search . '%');
        }
        $functionProgramProjects = $functionProgramProjects->paginate(5);

        return response()->json([
            'results' => $functionProgramProjects->items(), 
            'hasMorePages' => $functionProgramProjects->hasMorePages()
        ]);
    }
    
    public function getResponsibilityCenters(Request $request)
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
