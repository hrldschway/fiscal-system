<?php

namespace App\Http\Controllers;

use App\Http\Requests\AllotmentClassRequest;
use App\Models\AllotmentClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AllotmentClassController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $allotmentClasses = AllotmentClass::latest()->paginate();

        return view('allotmentClass.index', compact('allotmentClasses'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(AllotmentClass $allotmentClass)
    {
        return view('allotmentClass.create', compact('allotmentClass'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(AllotmentClassRequest $request)
    {
        $this->validateCode($request);

        $allotmentClass = new AllotmentClass($request->validated());
        $allotmentClass->save();

        return redirect()->route('allotmentClasses.index')->withStatus('Allotment Class created!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\AllotmentClass  $allotmentClass
     * @return \Illuminate\Http\Response
     */
    public function show(AllotmentClass $allotmentClass)
    {
        return view('allotmentClass.show', compact('allotmentClass'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\AllotmentClass  $allotmentClass
     * @return \Illuminate\Http\Response
     */
    public function edit(AllotmentClass $allotmentClass)
    {
        return view('allotmentClass.edit', compact('allotmentClass'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\AllotmentClass  $allotmentClass
     * @return \Illuminate\Http\Response
     */
    public function update(AllotmentClassRequest $request, AllotmentClass $allotmentClass)
    {
        $this->validateCode($request);

        $allotmentClass->fill($request->validated())->save();

        return redirect()->route('allotmentClasses.index')->withStatus('Allotment Class was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\AllotmentClass  $allotmentClass
     * @return \Illuminate\Http\Response
     */
    public function destroy(AllotmentClass $allotmentClass)
    {
        $allotmentClass->delete();

        return redirect()->route('allotmentClasses.index')->withStatus('Allotment Class was deleted!');
    }

    public function validateCode($request) 
    {
        Validator::make($request->all(), [
            'code' => ['bail', 'required', $request->_method == 'PUT' 
                        ? 'unique:allotment_classes,code,' . $request->allotmentClass->id
                        : 'unique:allotment_classes,code'],
        ])->validate();
    }
}
