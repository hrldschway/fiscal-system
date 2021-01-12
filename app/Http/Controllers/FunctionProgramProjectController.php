<?php

namespace App\Http\Controllers;

use App\Http\Requests\FunctionProgramProjectRequest;
use App\Models\FunctionProgramProject;
use Illuminate\Http\Request;

class FunctionProgramProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $functionProgramProjects = functionProgramProject::all()->sortByDesc('id');
        $functionProgramProjects = functionProgramProject::paginate(15);

        return view('functionProgramProject.index', compact('functionProgramProjects'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('functionProgramProject.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(FunctionProgramProjectRequest $request)
    {
        $functionProgramProject = new FunctionProgramProject ($request->validated());
        $functionProgramProject->save();

        return redirect()->route('functionProgramProjects.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(FunctionProgramProject $functionProgramProject)
    {
        return view('functionProgramProject.edit', compact('functionProgramProject'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(FunctionProgramProjectRequest $request, FunctionProgramProject $functionProgramProject)
    {
        $functionProgramProject->fill($request->validated())->save();

        return redirect()->route('functionProgramProjects.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(FunctionProgramProject $functionProgramProject)
    {
        $functionProgramProject->delete();

        return redirect()->route('functionProgramProjects.index');
    }
}
