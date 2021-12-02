<?php

namespace App\Http\Controllers;

use App\Enums\AroState;
use App\Enums\AugmentationType;
use App\Http\Requests\AugmentationRequest;
use App\Models\AllotmentReleaseOrderItem;
use App\Models\AppropriationSource;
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
        return view('augmentation.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($augmentationType = AugmentationType::APPROPRIATION)
    {
        if (getSelectedYear() !== date('Y')) {
            abort(403, 'You cannot create an augmentation for year ' . getSelectedYear() . '.');
        }

        return view('augmentation.create', compact('augmentationType'));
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
        return view('augmentation.show', compact('augmentation'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Augmentation  $augmentation
     * @return \Illuminate\Http\Response
     */
    public function edit(Augmentation $augmentation)
    {
        $responsibilityCenters = ResponsibilityCenter::all('id', 'code', 'title');
        $functionProgramProjects = FunctionProgramProject::all('id', 'name', 'code');
        $chartOfAccounts = ChartOfAccount::all('id', 'code', 'name');

        return view('augmentation.edit', compact('augmentation', 'responsibilityCenters', 'functionProgramProjects', 'chartOfAccounts'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Augmentation  $augmentation
     * @return \Illuminate\Http\Response
     */
    public function update(AugmentationRequest $request, Augmentation $augmentation)
    {
        $augmentation->fill($request->validated())->save();

        return redirect()->route('augmentations.index')->withStatus('Augmentation was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Augmentation  $augmentation
     * @return \Illuminate\Http\Response
     */
    public function destroy(Augmentation $augmentation)
    {
        $augmentation->delete();

        return redirect()->route('augmentations.index')->withStatus('Augmentation was deleted!');
    }

    public function getAppropriationSources(Request $request)
    {
        $appropriationSources = AppropriationSource::query();
        $appropriationSources->select('id', 'title as text');
        if ($request->search) {
            $appropriationSources->where('title', 'LIKE', '%' . $request->search . '%');
        }
        $appropriationSources = $appropriationSources->simplePaginate(5);

        return response()->json([
            'results' => $appropriationSources->items(),
            'hasMorePages' => $appropriationSources->hasMorePages()
        ]);
    }

    public function getResponsibilityCenters(Request $request)
    {
        $responsibilityCenters = ResponsibilityCenter::query();
        $responsibilityCenters->select('id')
            ->selectRaw("CONCAT(
                IFNULL(code, ''),
                IF(title IS NULL, '',
                CONCAT(' (', title , ')')))
                as text");
        if ($request->search) {
            $responsibilityCenters->where('code', 'LIKE', '%' . $request->search . '%')
                ->orWhere('title', 'LIKE', '%' . $request->search . '%');
        }
        if ($request->except) {
            $responsibilityCenters->where('id', '!=', $request->except);
        }
        $responsibilityCenters = $responsibilityCenters->paginate(5);

        return response()->json([
            'results' => $responsibilityCenters->items(),
            'hasMorePages' => $responsibilityCenters->hasMorePages()
        ]);
    }

    public function getFunctionProgramProjects(Request $request)
    {
        $functionProgramProjects = FunctionProgramProject::query();
        $functionProgramProjects->select('id')
            ->selectRaw("CONCAT(
                IFNULL(code, ''),
                IF(name IS NULL, '',
                CONCAT(' (', name , ')')))
                as text");
        if ($request->search) {
            $functionProgramProjects->where('code', 'LIKE', '%' . $request->search . '%')
                ->orWhere('name', 'LIKE', '%' . $request->search . '%');
        }
        $functionProgramProjects = $functionProgramProjects->paginate(5);

        return response()->json([
            'results' => $functionProgramProjects->items(),
            'hasMorePages' => $functionProgramProjects->hasMorePages()
        ]);
    }

    public function getChartOfAccounts(Request $request)
    {
        $responsibilityCenter = ResponsibilityCenter::find($request->selectedResponsibilityCenter);

        $chartOfAccounts = ChartOfAccount::query();
        $chartOfAccounts->select('id')
            ->selectRaw("CONCAT(
                IFNULL(code, ''),
                IF(name IS NULL, '',
                CONCAT(' (', name , ')')))
                as text");

        if ($request->search) {
            $chartOfAccounts->where('code', 'LIKE', '%' . $request->search . '%')
                ->orWhere('name', 'LIKE', '%' . $request->search . '%');
        }

        if ($request->except) {
            $chartOfAccounts->where('id', '!=', $request->except);
        }

        if ($responsibilityCenter) {
            $chartOfAccounts->whereHas('appropriationAdjustments', function ($query) use ($responsibilityCenter) {
                $query->where('responsibility_center_id', $responsibilityCenter->id);
            });
        }

        $chartOfAccounts = $chartOfAccounts->paginate(5);

        return response()->json([
            'results' => $chartOfAccounts->items(),
            'hasMorePages' => $chartOfAccounts->hasMorePages()
        ]);
    }

    public function allotmentReleaseOrderItems(Request $request)
    {
        $allotments = AllotmentReleaseOrderItem::query();
        $allotments->select('id')->selectRaw("CONCAT('ARO #', allotment_release_order_id) as text")
            ->where('state', AroState::APPROVED);

        if ($request->responsibilityCenter) {
            $allotments->whereHas('allotmentReleaseOrder', function ($query) use ($request) {
                $query->where('responsibility_center_id', $request->responsibilityCenter);
            });
        }

        if ($request->chartOfAccount) {
            $allotments->where('chart_of_account_id', $request->chartOfAccount);
        }

        $allotments = $allotments->paginate(5);

        return response()->json([
            'results' => $allotments->items(),
            'hasMorePages' => $allotments->hasMorePages()
        ]);
    }
}
