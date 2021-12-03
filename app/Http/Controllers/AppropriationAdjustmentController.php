<?php

namespace App\Http\Controllers;

use App\Enums\AppropriateAdjustmentTransactionState;
use App\Http\Requests\AppropriationAdjustmentRequest;
use App\Models\AppropriationAdjustment;
use App\Models\AppropriationSource;
use App\Models\ChartOfAccount;
use App\Models\ResponsibilityCenter;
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
    public function create(AppropriationAdjustment $appropriationAdjustment)
    {
        if(getSelectedYear() !== date('Y')) {
            abort(403, 'You cannot create an appropriation adjustment for year ' . getSelectedYear() . '.');
        }
        $appropriationSources = AppropriationSource::all('id', 'title');

        $chartOfAccounts = ChartOfAccount::all('id', 'code', 'name');

        $responsibilityCenters = ResponsibilityCenter::all('id', 'code', 'title');

        return view('appropriationAdjustment.create', compact('appropriationSources', 'chartOfAccounts', 'responsibilityCenters', 'appropriationAdjustment'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(AppropriationAdjustmentRequest $request)
    {
        $appropriationAdjustment = AppropriationAdjustment::firstOrNew(
            [
                'appropriation_source_id' => $request->validated()['appropriation_source_id'],
                'chart_of_account_id' => $request->validated()['chart_of_account_id'],
                'responsibility_center_id' => $request->validated()['responsibility_center_id'],
            ],
        );

        $appropriationAdjustment->reference = $request->validated()['reference'];
        $appropriationAdjustment->date_of_entry = $appropriationAdjustment->date_of_entry ?? $request->validated()['date_of_entry'];
        $appropriationAdjustment->year = $appropriationAdjustment->year ?? 2021; //todo

        $amount = $appropriationAdjustment->appropriationAdjustmentTransactions()
            ->where('state', AppropriateAdjustmentTransactionState::ADD)
            ->sum('amount') + $request->validated()['amount'];
            
        $appropriationAdjustment->amount = $amount;

        $appropriationAdjustment->save();

        if ($request->appropriationAdjustmentId) {
            return redirect()->route('appropriationAdjustments.show', $appropriationAdjustment->id)->withStatus('Fund was added!');
        }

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

        $responsibilityCenters = ResponsibilityCenter::all('id', 'code', 'title');

        return view('appropriationAdjustment.edit', compact('appropriationAdjustment', 'appropriationSources', 'chartOfAccounts', 'responsibilityCenters'));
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

    public function addFund(AppropriationAdjustment $appropriationAdjustment)
    {
        return view('appropriationAdjustment.add.fund', compact('appropriationAdjustment'));
    }

    public function getappropriationSources(Request $request)
    {
        $appropriationSources = AppropriationSource::query();
        $appropriationSources->select('id')
            ->selectRaw('title as text');
        if ($request->search) {
            $appropriationSources->where('title', 'LIKE', '%' . $request->search . '%');
        }
        $appropriationSources = $appropriationSources->paginate(5);

        return response()->json([
            'results' => $appropriationSources->items(),
            'hasMorePages' => $appropriationSources->hasMorePages()
        ]);
    }

    public function getChartOfAccounts(Request $request)
    {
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
        $chartOfAccounts = $chartOfAccounts->paginate(5);

        return response()->json([
            'results' => $chartOfAccounts->items(),
            'hasMorePages' => $chartOfAccounts->hasMorePages()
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
        $responsibilityCenters = $responsibilityCenters->paginate(5);

        return response()->json([
            'results' => $responsibilityCenters->items(),
            'hasMorePages' => $responsibilityCenters->hasMorePages()
        ]);
    }
}
