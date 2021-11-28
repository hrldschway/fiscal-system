<?php

namespace App\Http\Controllers;

use App\Enums\AroState;
use App\Http\Requests\AllotmentReleaseOrderItemRequest;
use App\Models\AllotmentReleaseOrder;
use App\Models\AllotmentReleaseOrderItem;
use App\Models\ChartOfAccount;
use App\Models\FunctionProgramProject;
use App\Models\FundAccount;
use App\Models\ResponsibilityCenter;
use App\Services\AppropriationAdjustmentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AllotmentReleaseOrderController extends Controller
{
    public function index()
    {
        return view('allotmentReleaseOrder.index');
    }

    public function create()
    {
        return view('allotmentReleaseOrder.create');
    }

    public function show(AllotmentReleaseOrder $allotmentReleaseOrder)
    {
        $allotmentReleaseOrder->functionProgramProject;
        $allotmentReleaseOrder->responsibilityCenter;
        
        return view('allotmentReleaseOrder.show', compact('allotmentReleaseOrder'));
    }

    public function edit(AllotmentReleaseOrder $allotmentReleaseOrder)
    {
        return view('allotmentReleaseOrder.edit', compact('allotmentReleaseOrder'));
    }

    public function destroy(AllotmentReleaseOrder $allotmentReleaseOrder)
    {
        $allotmentReleaseOrder->allotmentReleaseOrderItems()->delete();
        $allotmentReleaseOrder->delete();

        return redirect()->route('allotmentReleaseOrders.index')
            ->withStatus('The allotment release order has been deleted');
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
                ->orWhere('title', 'LIKE', '%' . $request->search . '%');
        }
        $functionProgramProjects = $functionProgramProjects->paginate(5);

        return response()->json([
            'results' => $functionProgramProjects->items(),
            'hasMorePages' => $functionProgramProjects->hasMorePages()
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

    public function getChartOfAccounts(Request $request)
    {
        $selected = $request->selected && is_array($request->selected) ? $request->selected : [];
        $chartOfAccounts = ChartOfAccount::query();
        $chartOfAccounts->select('id')
            ->selectRaw("CONCAT(
                IFNULL(code, ''),
                IF(name IS NULL, '',
                CONCAT(' (', name , ')')))
                as text")
            ->whereNotIn('id', $selected);
        if ($request->search) {
            $chartOfAccounts->where('code', 'LIKE', '%' . $request->search . '%')
                ->orWhere('name', 'LIKE', '%' . $request->search . '%');
        }
        $chartOfAccounts = $chartOfAccounts->simplePaginate(5);

        return response()->json([
            'results' => $chartOfAccounts->items(),
            'hasMorePages' => $chartOfAccounts->hasMorePages()
        ]);
    }

    public function editItem(AllotmentReleaseOrder $allotmentReleaseOrder, AllotmentReleaseOrderItem $allotmentReleaseOrderItem) 
    {
        return view('allotmentReleaseOrderItem.edit', compact('allotmentReleaseOrder', 'allotmentReleaseOrderItem'));
    }

    public function updateItem(AllotmentReleaseOrderItemRequest $request, AllotmentReleaseOrder $allotmentReleaseOrder, AllotmentReleaseOrderItem $allotmentReleaseOrderItem) 
    {
        $balance = $allotmentReleaseOrderItem->balance_appropriation + $allotmentReleaseOrderItem->present_release;

        Validator::make($request->all(), [
            'present_release' => ['required', 'numeric', 'min:0.1', 'lte:' . $balance],
        ])->validate();

        $appropriationAdjustment = $allotmentReleaseOrderItem->chartOfAccount->appropriationAdjustments()
            ->where('amount', $allotmentReleaseOrderItem->total_appropriation)->first();

        $allotmentReleaseOrderItem->fill($request->validated());
        $allotmentReleaseOrderItem->state = AroState::FOR_APPROVAL;
        $allotmentReleaseOrderItem->save();

        $updatedData = (new AppropriationAdjustmentService())->status($appropriationAdjustment->id, $allotmentReleaseOrderItem->chartOfAccount->id);

        $allotmentReleaseOrderItem->total_appropriation = $updatedData['total_appropriation'];
        $allotmentReleaseOrderItem->reserved = $updatedData['reserved'];
        $allotmentReleaseOrderItem->net_program = $updatedData['net_program'];
        $allotmentReleaseOrderItem->prior_release = $updatedData['prior_release'];
        $allotmentReleaseOrderItem->total_release = $updatedData['total_release'];
        $allotmentReleaseOrderItem->balance_appropriation = $updatedData['balance_appropriation'];
        $allotmentReleaseOrderItem->save();

        return redirect()->route('allotmentReleaseOrders.show', $allotmentReleaseOrder->id)->withStatus('Allotment Release Order Item was updated!');
    }

    public function getFundAccounts(Request $request)
    {
        $fundAccounts = FundAccount::query();
        $fundAccounts->select('id')
            ->selectRaw("CONCAT(
                IFNULL(code, ''),
                IF(name IS NULL, '',
                CONCAT(' (', name , ')')))
                as text");
        
        if ($request->search) {
            $fundAccounts->where('code', 'LIKE', '%' . $request->search . '%')
                ->orWhere('name', 'LIKE', '%' . $request->search . '%');
        }

        $fundAccounts = $fundAccounts->paginate(5);

        return response()->json([
            'results' => $fundAccounts->items(),
            'hasMorePages' => $fundAccounts->hasMorePages()
        ]);
    }
}
