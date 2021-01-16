<?php

namespace App\Http\Controllers;

use App\Http\Requests\ObligationRequestRequest;
use App\Models\Creditor;
use App\Models\Employee;
use App\Models\ObligationRequest;
use Illuminate\Http\Request;

class ObligationRequestController extends Controller
{
    public function index()
    {
        $obligationRequests = ObligationRequest::all()->sortByDesc('id');
        $obligationRequests = ObligationRequest::paginate(15);

        return view('obligationRequest.index', compact('obligationRequests'));
    }

    public function show(ObligationRequest $obligationRequest)
    {
        return view('obligationRequest.show', compact('obligationRequest'));
    }

    public function create()
    {
        $employees = Employee::all('id', 'name');

        $creditors = Creditor::all('id', 'name')->flatten(1);

        $payees = collect(['employees' => $employees, 'creditors' => $creditors]);

        return view('obligationRequest.create', compact('payees'));
    }

    public function store(ObligationRequestRequest $request)
    {
        $obligationRequest = new ObligationRequest($request->validated());

        $obligationRequest->payable_id = strrchr($request->validated()['payable'], ' ');

        $obligationRequest->payable_type = "App\Models\\" . strtok($request->validated()['payable'], ' ');

        $obligationRequest->save();

        return redirect()->route('obligationRequests.index');
    }

    public function update(ObligationRequestRequest $request, ObligationRequest $obligationRequest)
    {
        $obligationRequest->fill(collect($request->validated())->except('password')->toArray());
        if($request->password) {
            $obligationRequest->password = $request->password;
        }

        $obligationRequest->save();

        return redirect()->route('obligationRequests.index');
    }

    public function edit(ObligationRequest $obligationRequest)
    {
        $employees = Employee::all('id', 'name');

        $creditors = Creditor::all('id', 'name')->flatten(1);

        $payees = collect(['employees' => $employees, 'creditors' => $creditors]);

        return view('obligationRequest.edit', compact('obligationRequest', 'payees'));
    }

    public function destroy(ObligationRequest $obligationRequest)
    {
        $obligationRequest->delete();

        return redirect()->route('obligationRequests.index');
    }

    public function public()
    {
        return view('obligationRequest.public');
    }
}
