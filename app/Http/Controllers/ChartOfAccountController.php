<?php

namespace App\Http\Controllers;

use App\Http\Requests\ChartOfAccountRequest;
use App\Imports\ChartOfAccountsImport;
use App\Models\AllotmentClass;
use App\Models\ChartOfAccount;
use App\Models\Revision;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ChartOfAccountController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('chart_of_account.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(ChartOfAccount $chartOfAccount)
    {
        $allotmentClasses = AllotmentClass::find('id', 'code', 'acronym', 'class');

        $revisions = Revision::find('id', 'title', 'year');

        $parentChartOfAccounts = ChartOfAccount::orderBy('code')->get();

        return view('chart_of_account.create', compact('allotmentClasses', 'revisions', 'parentChartOfAccounts', 'chartOfAccount'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(ChartOfAccountRequest $request)
    {
        $chartOfAccount = new ChartOfAccount($request->validated());

        $chartOfAccount->save();

        if ($chartOfAccount->parent_id) {
            return redirect()->route('chartOfAccounts.show', $chartOfAccount->parent->id)->withStatus('Chart of Account was created!');
        }

        return redirect()->route('chartOfAccounts.index')->withStatus('Chart of Account was created!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\ChartOfAccount  $chartOfAccount
     * @return \Illuminate\Http\Response
     */
    public function show(ChartOfAccount $chartOfAccount)
    {
        return view('chart_of_account.show', compact('chartOfAccount'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\ChartOfAccount  $chartOfAccount
     * @return \Illuminate\Http\Response
     */
    public function edit(ChartOfAccount $chartOfAccount)
    {
        $allotmentClasses = AllotmentClass::find('id', 'code', 'acronym', 'class');

        $revisions = Revision::find('id', 'title', 'year');

        $parentChartOfAccounts = ChartOfAccount::orderBy('code')
            ->where('id', '!=', $chartOfAccount->id)
            ->get();

        return view('chart_of_account.edit', compact('allotmentClasses', 'revisions', 'chartOfAccount', 'parentChartOfAccounts'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\ChartOfAccount  $chartOfAccount
     * @return \Illuminate\Http\Response
     */
    public function update(ChartOfAccountRequest $request, ChartOfAccount $chartOfAccount)
    {
        $chartOfAccount->fill($request->validated())->save();

        if ($chartOfAccount->parent_id) {
            return redirect()->route('chartOfAccounts.show', $chartOfAccount->parent->id)->withStatus('Chart of Account was updated!');
        }

        return redirect()->route('chartOfAccounts.show', $chartOfAccount->id)->withStatus('Chart of Account was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\ChartOfAccount  $chartOfAccount
     * @return \Illuminate\Http\Response
     */
    public function destroy(ChartOfAccount $chartOfAccount)
    {
        $parentChartOfAccountId = $chartOfAccount->parent ? $chartOfAccount->parent->id : null;

        $chartOfAccount->delete();

        if ($parentChartOfAccountId) {
            return redirect()->route('chartOfAccounts.show', $parentChartOfAccountId)->withStatus('Chart of Account was deleted!');
        }

        return redirect()->route('chartOfAccounts.index')->withStatus('Chart of Account was deleted!');
    }

    public function importForm()
    {
        return view('chart_of_account.import');
    }

    public function import(Request $request) 
    {
        Validator::make(
            $request->all(),
            ['file' => ['bail', 'required', 'mimes:xls,xlsx']],
            ['file.mimes' => 'Please upload an excel file.']
        )->validate();

        (new ChartOfAccountsImport)->import($request->file('file'));

        return redirect()->route('chartOfAccounts.index')->withStatus('Chart Of Account was imported!');
    }

    public function getParentChartOfAccounts(Request $request)
    {
        $parentChartOfAccounts = ChartOfAccount::query();
        $parentChartOfAccounts->select('id')
            ->selectRaw("CONCAT(
                IFNULL(code, ''),
                IF(name IS NULL, '',
                CONCAT(' (', name , ')')))
                as text");
        if ($request->search) {
            $parentChartOfAccounts->where('code', 'LIKE', '%' . $request->search . '%')
                ->orWhere('name', 'LIKE', '%' . $request->search . '%');
        }
        $parentChartOfAccounts = $parentChartOfAccounts->paginate(5);

        return response()->json([
            'results' => $parentChartOfAccounts->items(),
            'hasMorePages' => $parentChartOfAccounts->hasMorePages()
        ]);
    }

    public function getAllotmentClasses(Request $request)
    {
        $allotmentClasses = AllotmentClass::query();
        $allotmentClasses->select('id')
            ->selectRaw("CONCAT(
                IFNULL(code, ''),
                IF(class IS NULL, '',
                CONCAT(' (', class , ')')))
                as text");
        if ($request->search) {
            $allotmentClasses->where('code', 'LIKE', '%' . $request->search . '%')
                ->orWhere('acronym', 'LIKE', '%' . $request->search . '%')
                ->orWhere('class', 'LIKE', '%' . $request->search . '%');
        }
        $allotmentClasses = $allotmentClasses->paginate(5);

        return response()->json([
            'results' => $allotmentClasses->items(),
            'hasMorePages' => $allotmentClasses->hasMorePages()
        ]);
    }

    public function getRevisions(Request $request)
    {
        $revisions = Revision::query();
        $revisions->select('id')
            ->selectRaw("CONCAT(
                IFNULL(title, ''),
                IF(year IS NULL, '',
                CONCAT(' (', year , ')')))
                as text");
        if ($request->search) {
            $revisions->where('title', 'LIKE', '%' . $request->search . '%')
                ->orWhere('year', 'LIKE', '%' . $request->search . '%');
        }
        $revisions = $revisions->paginate(5);

        return response()->json([
            'results' => $revisions->items(),
            'hasMorePages' => $revisions->hasMorePages()
        ]);
    }
}
