<?php

namespace App\Http\Controllers;

use App\Models\Scbaa;
use Illuminate\Http\Request;

class ScbaaController extends Controller
{
    public function index()
    {
        return view('scbaa.index');
    }

    public function getRootParticulars(Request $request)
    {
        $scbaas = Scbaa::select('id', 'name as text')->whereNull('root_id');
        if ($request->search) {
            $scbaas = $scbaas->where('name', 'LIKE', '%' . $request->search . '%');
        }
        $scbaas = $scbaas->where('year', getSelectedYear())->paginate(5);

        return response()->json([
            'results' => $scbaas->items(),
            'hasMorePages' => $scbaas->hasMorePages()
        ]);
    }
}
