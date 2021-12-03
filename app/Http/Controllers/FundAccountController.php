<?php

namespace App\Http\Controllers;

use App\Http\Requests\FundAccountRequest;
use App\Models\FundAccount;
use Illuminate\Http\Request;

class FundAccountController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('fund_account.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $parentFundAccounts = FundAccount::all();

        return view('fund_account.create', compact('parentFundAccounts'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(FundAccountRequest $request)
    {
        $fundAccount = new FundAccount($request->validated());
        $fundAccount->save();

        if ($request->parentFundAccountId) {
            return redirect()->route('fundAccounts.show', $request->parentFundAccountId)->withStatus('Sub fund account was added!');
        }

        return redirect()->route('fundAccounts.show', $fundAccount->id)->withStatus('Fund Account was created!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\FundAccount  $fundAccount
     * @return \Illuminate\Http\Response
     */
    public function show(FundAccount $fundAccount)
    {
        return view('fund_account.show', compact('fundAccount'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\FundAccount  $fundAccount
     * @return \Illuminate\Http\Response
     */
    public function edit(FundAccount $fundAccount)
    {
        $parentFundAccounts = FundAccount::all();

        return view('fund_account.edit', compact('fundAccount', 'parentFundAccounts'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\FundAccount  $fundAccount
     * @return \Illuminate\Http\Response
     */
    public function update(FundAccountRequest $request, FundAccount $fundAccount)
    {
        $fundAccount->fill($request->validated())->save();

        return redirect()->route('fundAccounts.show', $fundAccount->id)->withStatus('Fund Account was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\FundAccount  $fundAccount
     * @return \Illuminate\Http\Response
     */
    public function destroy(FundAccount $fundAccount)
    {
        $fundAccount->delete();

        return redirect()->route('fundAccounts.index')->withStatus('Fund Account was deleted!');
    }

    public function detachSubFundAccount(FundAccount $fundAccount, FundAccount $subFundAccount)
    {
        $subFundAccount->parent_id = null;
        $subFundAccount->save();

        return redirect()->route('fundAccounts.show', $fundAccount->id)->withStatus('Sub fund account was detached!');
    }

    public function getParentFundAccounts(Request $request)
    {
        $parentFundAccounts = FundAccount::query();

        $parentFundAccounts->select('id')
            ->selectRaw("CONCAT(
                IFNULL(code, ''),
                IF(name IS NULL, '',
                CONCAT(' (', name , ')')))
                as text");

        if ($request->search) {
            $parentFundAccounts->where('code', 'LIKE', '%' . $request->search . '%')
                ->orWhere('name', 'LIKE', '%' . $request->search . '%');
        }

        $parentFundAccounts = $parentFundAccounts->paginate(5);

        return response()->json([
            'results' => $parentFundAccounts->items(),
            'hasMorePages' => $parentFundAccounts->hasMorePages()
        ]);
    }
}
