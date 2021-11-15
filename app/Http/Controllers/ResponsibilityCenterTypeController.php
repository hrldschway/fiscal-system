<?php

namespace App\Http\Controllers;

use App\Http\Requests\ResponsibilityCenterTypeRequest;
use App\Models\ResponsibilityCenterType;
use Illuminate\Http\Request;

class ResponsibilityCenterTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('responsibility_center_type.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('responsibility_center_type.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(ResponsibilityCenterTypeRequest $request)
    {
        $responsibilityCenterType = new ResponsibilityCenterType($request->validated());
        $responsibilityCenterType->save();

        return redirect()->route('responsibilityCenterTypes.index')->withStatus('Responsibility Center Type was created!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\ResponsibilityCenterType  $responsibilityCenterType
     * @return \Illuminate\Http\Response
     */
    public function show(ResponsibilityCenterType $responsibilityCenterType)
    {
        return view('responsibility_center_type.show', compact('responsibilityCenterType'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\ResponsibilityCenterType  $responsibilityCenterType
     * @return \Illuminate\Http\Response
     */
    public function edit(ResponsibilityCenterType $responsibilityCenterType)
    {
        return view('responsibility_center_type.edit', compact('responsibilityCenterType'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\ResponsibilityCenterType  $responsibilityCenterType
     * @return \Illuminate\Http\Response
     */
    public function update(ResponsibilityCenterTypeRequest $request, ResponsibilityCenterType $responsibilityCenterType)
    {
        $responsibilityCenterType->fill($request->validated())->save();

        return redirect()->route('responsibilityCenterTypes.index')->withStatus('Responsibility Center Type was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\ResponsibilityCenterType  $responsibilityCenterType
     * @return \Illuminate\Http\Response
     */
    public function destroy(ResponsibilityCenterType $responsibilityCenterType)
    {
        $responsibilityCenterType->delete();

        return redirect()->route('responsibilityCenterTypes.index')->withStatus('Responsibility Center Type was deleted!');
    }
}
