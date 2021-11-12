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

    public function show(ResponsibilityCenter $responsibilityCenter)
    {
        return view('responsibilityCenter.show', compact('responsibilityCenter'));
    }

    public function store(ResponsibilityCenterRequest $request)
    {
        $responsibilityCenter = new ResponsibilityCenter($request->validated());
        $responsibilityCenter->save();

        return redirect()->route('responsibilityCenters.index');
    }

    public function create()
    {
        $responsibilityCenterTypes = array_values(ResponsibilityCenterType::asArray());

        $responsibilityCenterGroups = ModelsResponsibilityCenterType::all();

        return view('responsibilityCenter.create', compact('responsibilityCenterTypes', 'responsibilityCenterGroups'));
    }

    public function update(ResponsibilityCenterRequest $request, ResponsibilityCenter $responsibilityCenter)
    {
        $responsibilityCenter->fill(collect($request->validated())->except('password')->toArray());
        if($request->password) {
            $responsibilityCenter->password = $request->password;
        }

        $responsibilityCenter->save();

        return redirect()->route('responsibilityCenters.index')->withStatus('User was updated!');
    }

    public function edit(ResponsibilityCenter $responsibilityCenter)
    {
        $responsibilityCenterTypes = array_values(ResponsibilityCenterType::asArray());

        $responsibilityCenterGroups = ModelsResponsibilityCenterType::all();

        return view('responsibilityCenter.edit', compact('responsibilityCenter', 'responsibilityCenterTypes', 'responsibilityCenterGroups'));
    }

    public function destroy(ResponsibilityCenter $responsibilityCenter)
    {
        $responsibilityCenter->delete();

        return redirect()->route('responsibilityCenters.index');
    }
}
