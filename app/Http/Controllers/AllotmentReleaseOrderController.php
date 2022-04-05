<?php

namespace App\Http\Controllers;

use App\Enums\AroState;
use App\Http\Requests\AllotmentReleaseOrderItemRequest;
use App\Models\AllotmentReleaseOrder;
use App\Models\AllotmentReleaseOrderItem;
use App\Models\AppropriationAdjustment;
use App\Models\ChartOfAccount;
use App\Models\FunctionProgramProject;
use App\Models\FundAccount;
use App\Models\ResponsibilityCenter;
use Illuminate\Http\Request;

class AllotmentReleaseOrderController extends Controller
{
    public function index()
    {
        return view('allotmentReleaseOrder.index');
    }

    public function create()
    {
        if (getSelectedYear() !== date('Y')) {
            abort(403, 'You cannot create an allotment release order for year ' . getSelectedYear() . '.');
        }
        return view('allotmentReleaseOrder.create');
    }

    public function addItem(AllotmentReleaseOrder $allotmentReleaseOrder)
    {
        return view('allotmentReleaseOrder.add-item', compact('allotmentReleaseOrder'));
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
        $fundAccount = FundAccount::find($request->selectedFundAccount);

        $functionProgramProjects = FunctionProgramProject::query();
        $functionProgramProjects->select('id')
            ->selectRaw("CONCAT(
                IFNULL(code, ''),
                IF(name IS NULL, '',
                CONCAT(' (', name , ')')))
                as text");

        if ($fundAccount) {
            $functionProgramProjects->whereHas('fundAccountItems', function ($query) use ($fundAccount) {
                $query->where('fund_account_id', $fundAccount->id);
            });
        }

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

    public function getResponsibilityCenters(Request $request)
    {
        $fundAccount = FundAccount::find($request->selectedFundAccount);
        $functionProgramProject = FunctionProgramProject::find($request->selectedFunctionProgramProject);

        $responsibilityCenters = ResponsibilityCenter::query();

        $responsibilityCenters->select('id')
            ->selectRaw("CONCAT(
                IFNULL(code, ''),
                IF(title IS NULL, '',
                CONCAT(' (', title , ')')))
                as text");

        if ($fundAccount) {
            $responsibilityCenters->whereHas('fundAccountItems', function ($query) use ($fundAccount) {
                $query->where('fund_account_id', $fundAccount->id);
            });
        }

        if ($functionProgramProject) {
            $responsibilityCenters->whereHas('fundAccountItems', function ($query) use ($functionProgramProject) {
                $query->where('function_program_project_id', $functionProgramProject->id);
            });
        };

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
        $responsiblityCenterChartOfAccounts = [];
        if ($request->responsibility_center) {
            $responsiblityCenterChartOfAccounts = AppropriationAdjustment::select('chart_of_account_id')
                ->where('responsibility_center_id', $request->responsibility_center)
                ->distinct()->pluck('chart_of_account_id');
        }
        $allotmentReleaseOrder = AllotmentReleaseOrder::find($request->allotment_release_order);
        $allotmentReleaseOrderItems = $allotmentReleaseOrder
            ? $allotmentReleaseOrder->allotmentReleaseOrderItems()->pluck('chart_of_account_id')->toArray() : [];
        $selected = $request->selected && is_array($request->selected)
            ? array_merge($request->selected, $allotmentReleaseOrderItems) : $allotmentReleaseOrderItems;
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
        if (!empty($responsiblityCenterChartOfAccounts)) {
            $chartOfAccounts->whereIn('id', $responsiblityCenterChartOfAccounts);
        }
        $chartOfAccounts = $chartOfAccounts->simplePaginate(5);

        return response()->json([
            'results' => $chartOfAccounts->items(),
            'hasMorePages' => $chartOfAccounts->hasMorePages()
        ]);
    }

    public function editItem(AllotmentReleaseOrder $allotmentReleaseOrder, AllotmentReleaseOrderItem $allotmentReleaseOrderItem)
    {
        $availableAppropriationAmount = $allotmentReleaseOrderItem->total_appropriation
            - ($allotmentReleaseOrderItem->prior_release + $allotmentReleaseOrderItem->reserved);
        return view('allotmentReleaseOrderItem.edit', compact('allotmentReleaseOrder', 'allotmentReleaseOrderItem', 'availableAppropriationAmount'));
    }

    public function updateItem(AllotmentReleaseOrderItemRequest $request, AllotmentReleaseOrder $allotmentReleaseOrder, AllotmentReleaseOrderItem $allotmentReleaseOrderItem)
    {
        $isApproved = $allotmentReleaseOrderItem->state == AroState::APPROVED;
        if ($isApproved) {
            $allotmentReleaseOrderItemTransaction = $allotmentReleaseOrderItem->allotmentReleaseOrderItemTransaction;
            if ($allotmentReleaseOrderItemTransaction) {
                $allotmentReleaseOrderItemTransaction->amount = $request->present_release;
                $allotmentReleaseOrderItemTransaction->save();
            }
        }

        $allotmentReleaseOrderItem->fill($request->validated());
        $allotmentReleaseOrderItem->total_release = $allotmentReleaseOrderItem->prior_release + $request->present_release;
        $allotmentReleaseOrderItem->balance_appropriation = $allotmentReleaseOrderItem->total_appropriation - $allotmentReleaseOrderItem->total_release;
        $allotmentReleaseOrderItem->state = AroState::FOR_APPROVAL;
        $allotmentReleaseOrderItem->save();

        return redirect()->route('allotmentReleaseOrders.show', $allotmentReleaseOrder->id)->withStatus('Allotment Release Order Item was updated!');
    }

    public function itemTransactions(AllotmentReleaseOrder $allotmentReleaseOrder, AllotmentReleaseOrderItem $allotmentReleaseOrderItem)
    {
        return view('allotmentReleaseOrderItem.item-transaction', compact('allotmentReleaseOrder', 'allotmentReleaseOrderItem'));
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
