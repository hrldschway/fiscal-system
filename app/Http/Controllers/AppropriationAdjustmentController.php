<?php

namespace App\Http\Controllers;

use App\Http\Requests\AppropriationAdjustmentRequest;
use App\Models\AppropriationAdjustment;
use App\Models\AppropriationSource;
use App\Models\ChartOfAccount;
use Illuminate\Http\Request;

class AppropriationAdjustmentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $appropriationAdjustments = AppropriationAdjustment::latest()->paginate();

        return view('appropriationAdjustment.index', compact('appropriationAdjustments'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $appropriationSources = AppropriationSource::all('id', 'title');

        $chartOfAccounts = ChartOfAccount::all('id', 'code', 'name');

        return view('appropriationAdjustment.create', compact('appropriationSources', 'chartOfAccounts'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(AppropriationAdjustmentRequest $request)
    {
        $appropriationAdjustment = new AppropriationAdjustment($request->validated());
        $appropriationAdjustment->save();

        return redirect()->route('appropriationAdjustments.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\AppropriationAdjustment  $appropriationAdjustment
     * @return \Illuminate\Http\Response
     */
    public function show(AppropriationAdjustment $appropriationAdjustment)
    {
        return view('appropriationAdjustment.show', compact('appropriationAdjustment'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\AppropriationAdjustment  $appropriationAdjustment
     * @return \Illuminate\Http\Response
     */
    public function edit(AppropriationAdjustment $appropriationAdjustment)
    {
        $appropriationSources = AppropriationSource::all('id', 'title');

        $chartOfAccounts = ChartOfAccount::all('id', 'code', 'name');

        return view('appropriationAdjustment.edit', compact('appropriationAdjustment', 'appropriationSources', 'chartOfAccounts'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\AppropriationAdjustment  $appropriationAdjustment
     * @return \Illuminate\Http\Response
     */
    public function update(AppropriationAdjustmentRequest $request, AppropriationAdjustment $appropriationAdjustment)
    {
        $appropriationAdjustment->fill($request->validated())->save();

        return redirect()->route('appropriationAdjustments.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\AppropriationAdjustment  $appropriationAdjustment
     * @return \Illuminate\Http\Response
     */
    public function destroy(AppropriationAdjustment $appropriationAdjustment)
    {
        $appropriationAdjustment->delete();

        return redirect()->route('appropriationAdjustments.index');
    }
}
