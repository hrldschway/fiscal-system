<?php

namespace App\Http\Controllers;

use App\Http\Requests\AppropriationSourceRequest;
use App\Models\AppropriationSource;
use Illuminate\Http\Request;

class AppropriationSourceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $appropriationSources = AppropriationSource::latest()->paginate();

        return view('appropriationSource.index', compact('appropriationSources'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('appropriationSource.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(AppropriationSourceRequest $request)
    {
        $appropriationSource = new AppropriationSource($request->validated());
        $appropriationSource->save();

        return redirect()->route('appropriationSources.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\AppropriationSource  $appropriationSource
     * @return \Illuminate\Http\Response
     */
    public function show(AppropriationSource $appropriationSource)
    {
        return view('appropriationSource.show', compact('appropriationSource'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\AppropriationSource  $appropriationSource
     * @return \Illuminate\Http\Response
     */
    public function edit(AppropriationSource $appropriationSource)
    {
        return view('appropriationSource.edit', compact('appropriationSource'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\AppropriationSource  $appropriationSource
     * @return \Illuminate\Http\Response
     */
    public function update(AppropriationSourceRequest $request, AppropriationSource $appropriationSource)
    {
        $appropriationSource->fill($request->validated())->save();

        return redirect()->route('appropriationSources.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\AppropriationSource  $appropriationSource
     * @return \Illuminate\Http\Response
     */
    public function destroy(AppropriationSource $appropriationSource)
    {
        $appropriationSource->delete();

        return redirect()->route('appropriationSources.index');
    }
}
