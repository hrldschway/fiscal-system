<?php

namespace App\Http\Controllers;

use App\Enums\ResponsibilityCenterType;
use App\Http\Requests\ResponsibilityCenterRequest;
use App\Models\ResponsibilityCenter;
use App\Models\ResponsibilityCenterType as ModelsResponsibilityCenterType;
use Illuminate\Http\Request;

class ResponsibilityCenterController extends Controller
{
    public function index()
    {
        $responsibilityCenters = ResponsibilityCenter::all()->sortByDesc('id');
        $responsibilityCenters = ResponsibilityCenter::paginate(15);

        return view('responsibilityCenter.index', compact('responsibilityCenters'));
    }

    public function create()
    {
        $responsibilityCenterTypes = array_values(ResponsibilityCenterType::asArray());

        $responsibilityCenterGroups = ModelsResponsibilityCenterType::all();

        return view('responsibilityCenter.create', compact('responsibilityCenterTypes', 'responsibilityCenterGroups'));
    }
    
    public function store(ResponsibilityCenterRequest $request)
    {
        $responsibilityCenter = new ResponsibilityCenter($request->validated());
        $responsibilityCenter->save();

        if ($request->from) {
            return redirect()->to($request->from)->withStatus('Responsibility Center was created!');
        }

        return redirect()->route('responsibilityCenters.index')->withStatus('Responsibility Center was created!');
    }

    public function show(ResponsibilityCenter $responsibilityCenter)
    {
        return view('responsibilityCenter.show', compact('responsibilityCenter'));
    }

    public function edit(ResponsibilityCenter $responsibilityCenter)
    {
        $responsibilityCenterTypes = array_values(ResponsibilityCenterType::asArray());

        $responsibilityCenterGroups = ModelsResponsibilityCenterType::all();

        return view('responsibilityCenter.edit', compact('responsibilityCenter', 'responsibilityCenterTypes', 'responsibilityCenterGroups'));
    }

    public function update(ResponsibilityCenterRequest $request, ResponsibilityCenter $responsibilityCenter)
    {
        $responsibilityCenter->fill(collect($request->validated())->except('password')->toArray());
        
        if($request->password) {
            $responsibilityCenter->password = $request->password;
        }

        $responsibilityCenter->save();
        
        if ($request->from) {
            return redirect()->to($request->from)->withStatus('Responsibility Center was updated!');
        }

        return redirect()->route('responsibilityCenters.index')->withStatus('Responsibility Center was updated!');
    }

    public function destroy(Request $request, ResponsibilityCenter $responsibilityCenter)
    {
        $responsibilityCenter->delete();

        if ($request->from) {
            return redirect()->to($request->from)->withStatus('Responsibility Center was deleted!');
        }

        return redirect()->route('responsibilityCenters.index')->withStatus('Responsibility Center was deleted!');
    }
}
