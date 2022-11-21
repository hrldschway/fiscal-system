<?php

namespace App\Http\Controllers;

use App\Models\ScbaaRoot;
use Illuminate\Http\Request;

class ScbaaController extends Controller
{
    public function index()
    {
        return view('scbaa.index');
    }

    public function getRootParticulars(Request $request)
    {
        $scbaaRoots = ScbaaRoot::select('id', 'name as text')
            ->whereNull('precedent_root_id')->whereYear('year', getSelectedYear());
        if ($request->search) {
            $scbaaRoots = $scbaaRoots->where('name', 'LIKE', '%' . $request->search . '%');
        }
        $scbaaRoots = $scbaaRoots->paginate(5);

        return response()->json([
            'results' => $scbaaRoots->items(),
            'hasMorePages' => $scbaaRoots->hasMorePages()
        ]);
    }
}
