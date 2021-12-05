<?php

namespace App\Http\Controllers;

use App\Http\Requests\FundAccountItemRequest;
use App\Models\FunctionProgramProject;
use App\Models\FundAccount;
use App\Models\FundAccountItem;
use App\Models\ResponsibilityCenter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class FundAccountItemController extends Controller
{
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(FundAccount $fundAccount)
    {
        $responsibilityCenters = ResponsibilityCenter::whereDoesntHave('fundAccountItems', function ($query) use ($fundAccount) {
                $query->where('fund_account_id', $fundAccount->id);
            })->orderBy('code')
            ->get();
        
        $functionProgramProjects = FunctionProgramProject::whereDoesntHave('fundAccountItems', function ($query) use ($fundAccount) {
                $query->where('fund_account_id', $fundAccount->id);
            })->orderBy('code')
            ->get();

        return view('fund_account_item.create', compact('fundAccount', 'responsibilityCenters', 'functionProgramProjects'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(FundAccountItemRequest $request, FundAccount $fundAccount)
    {
        $this->validateFpp($request);

        $fundAccountItem = new FundAccountItem($request->validated());
        $fundAccountItem->save();

        return redirect()->route('fundAccounts.show', $fundAccount->id)->withStatus('Fund Account Item was added!');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\FundAccountItem  $fundAccountItem
     * @return \Illuminate\Http\Response
     */
    public function edit(FundAccount $fundAccount, FundAccountItem $fundAccountItem)
    {
        $responsibilityCenters = ResponsibilityCenter::where(function ($query) use ($fundAccount, $fundAccountItem) {
                $query->whereHas('fundAccountItems', function ($query) use ($fundAccount, $fundAccountItem) {
                    $query->where('id', $fundAccountItem->id)
                        ->where('fund_account_id', $fundAccount->id);
                })->orWhereDoesntHave('fundAccountItems', function ($query) use ($fundAccount) {
                    $query->where('fund_account_id', $fundAccount->id);
                });
            })->orderBy('code')
            ->get();
        
        $functionProgramProjects = FunctionProgramProject::where(function ($query) use ($fundAccount, $fundAccountItem) {
                $query->whereHas('fundAccountItems', function ($query) use ($fundAccount, $fundAccountItem) {
                    $query->where('id', $fundAccountItem->id)
                        ->where('fund_account_id', $fundAccount->id);
                })->orWhereDoesntHave('fundAccountItems', function ($query) use ($fundAccount) {
                    $query->where('fund_account_id', $fundAccount->id);
                });
            })->orderBy('code')
            ->get();

        return view('fund_account_item.edit', compact('fundAccount', 'fundAccountItem', 'responsibilityCenters', 'functionProgramProjects'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\FundAccountItem  $fundAccountItem
     * @return \Illuminate\Http\Response
     */
    public function update(FundAccountItemRequest $request, FundAccount $fundAccount, FundAccountItem $fundAccountItem)
    {
        $this->validateFpp($request);

        $fundAccountItem->fill($request->validated())->save();

        return redirect()->route('fundAccounts.show', $fundAccount->id)->withStatus('Fund Account Item was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\FundAccountItem  $fundAccountItem
     * @return \Illuminate\Http\Response
     */
    public function destroy(FundAccount $fundAccount, FundAccountItem $fundAccountItem)
    {
        $fundAccountItem->delete();
        
        return redirect()->route('fundAccounts.show', $fundAccount->id)->withStatus('Fund Account Item was deleted!');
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

    protected function validateFpp($request)
    {
        Validator::make($request->all(), [
            'function_program_project_id' => [
                'required',
                Rule::unique('fund_account_items', 'function_program_project_id')
                    ->where(function ($query) use ($request) {
                        $query->where('fund_account_id', $request->fund_account_id)
                            ->where('responsibility_center_id', $request->responsibility_center_id);
                    }),
                ],
        ])->validate();
    }
}
