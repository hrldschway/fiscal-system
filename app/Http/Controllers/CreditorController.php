<?php

namespace App\Http\Controllers;

use App\Exports\CreditorsExport;
use App\Http\Requests\CreditorRequest;
use App\Models\Creditor;
use Illuminate\Http\Request;

class CreditorController extends Controller
{
    public function index()
    {
        $creditors = Creditor::all()->sortByDesc('id');
        $creditors = Creditor::paginate(15);

        return view('creditor.index', compact('creditors'));
    }

    public function show(Creditor $creditor)
    {
        return view('creditor.show', compact('creditor'));
    }

    public function create()
    {
        return view('creditor.create');
    }

    public function store(CreditorRequest $request)
    {
        $creditor = new Creditor($request->validated());
        $creditor->save();

        return redirect()->route('creditors.index');
    }

    public function update(CreditorRequest $request, Creditor $creditor)
    {
        $creditor->fill(collect($request->validated())->except('password')->toArray());
        if($request->password) {
            $creditor->password = $request->password;
        }

        $creditor->save();

        return redirect()->route('creditors.index');
    }

    public function edit(Creditor $creditor)
    {
        return view('creditor.edit', compact('creditor'));
    }

    public function destroy(Creditor $creditor)
    {
        $creditor->delete();

        return redirect()->route('creditors.index');
    }

    public function export()
    {
        return new CreditorsExport();
    }
}
