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
        return view('fund_account.create');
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
        return view('fund_account.edit', compact('fundAccount'));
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
}
