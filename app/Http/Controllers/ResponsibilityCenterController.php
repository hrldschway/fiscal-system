<?php

namespace App\Http\Controllers;

use App\Enums\ResponsibilityCenterType;
use App\Http\Requests\ResponsibilityCenterRequest;
use App\Imports\ResponsibilityCentersImport;
use App\Models\ResponsibilityCenter;
use App\Models\ResponsibilityCenterType as ModelsResponsibilityCenterType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ResponsibilityCenterController extends Controller
{
    public function index()
    {
        $responsibilityCenters = ResponsibilityCenter::all()->sortByDesc('id');
        $responsibilityCenters = ResponsibilityCenter::paginate(15);

        return view('responsibilityCenter.index', compact('responsibilityCenters'));
    }

    public function create(ResponsibilityCenter $responsibilityCenter)
    {
        $responsibilityCenterTypes = array_values(ResponsibilityCenterType::asArray());

        $responsibilityCenterGroups = ModelsResponsibilityCenterType::all();

        return view('responsibilityCenter.create', compact('responsibilityCenterTypes', 'responsibilityCenterGroups', 'responsibilityCenter'));
    }
    
    public function store(ResponsibilityCenterRequest $request)
    {
        $this->validateCode($request);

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
        $this->validateCode($request);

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

    public function getResponsibilityCenterTypes(Request $request)
    {
        $responsibilityCenterTypes = ModelsResponsibilityCenterType::query();
        $responsibilityCenterTypes->select('id')
            ->selectRaw('name as text');
        if ($request->search) {
            $responsibilityCenterTypes->where('name', 'LIKE', '%' . $request->search . '%');
        }
        $responsibilityCenterTypes = $responsibilityCenterTypes->paginate(5);

        return response()->json([
            'results' => $responsibilityCenterTypes->items(),
            'hasMorePages' => $responsibilityCenterTypes->hasMorePages()
        ]);
    }

    public function validateCode($request)
    {
        Validator::make($request->all(), [
            'code' => ['bail', 'required', $request->_method == 'PUT' 
                        ? 'unique:responsibility_centers,code,' . $request->responsibilityCenter->id
                        : 'unique:responsibility_centers,code'],
        ])->validate();
    }

    public function importForm()
    {
        return view('responsibilityCenter.import');
    }

    public function import(Request $request) 
    {
        Validator::make(
            $request->all(),
            ['file' => ['bail', 'required', 'mimes:xls,xlsx']],
            ['file.mimes' => 'Please upload an excel file.']
        )->validate();

        (new ResponsibilityCentersImport)->import($request->file('file'));

        return redirect()->route('responsibilityCenters.index')->withStatus('Responsibility Center was imported!');
    }
}
