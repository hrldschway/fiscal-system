<?php

namespace App\Http\Controllers;

use App\Http\Requests\AugmentationRequest;
use App\Models\Augmentation;
use App\Models\ChartOfAccount;
use App\Models\FunctionProgramProject;
use App\Models\ResponsibilityCenter;
use Illuminate\Http\Request;

class AugmentationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $augmentations = Augmentation::latest()->paginate();

        return view('augmentation.index', compact('augmentations'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $responsibilityCenters = ResponsibilityCenter::all('id', 'code', 'title');
        $functionProgramProjects = FunctionProgramProject::all('id', 'name', 'code');
        $chartOfAccounts = ChartOfAccount::all('id', 'code', 'name');

        return view('augmentation.create', compact('responsibilityCenters', 'functionProgramProjects', 'chartOfAccounts'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(AugmentationRequest $request)
    {
        $augmentation = new Augmentation($request->validated());
        $augmentation->save();

        return redirect()->route('augmentations.index')->withStatus('Augmentaion was created!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Augmentation  $augmentation
     * @return \Illuminate\Http\Response
     */
    public function show(Augmentation $augmentation)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Augmentation  $augmentation
     * @return \Illuminate\Http\Response
     */
    public function edit(Augmentation $augmentation)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Augmentation  $augmentation
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Augmentation $augmentation)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Augmentation  $augmentation
     * @return \Illuminate\Http\Response
     */
    public function destroy(Augmentation $augmentation)
    {
        //
    }
}
