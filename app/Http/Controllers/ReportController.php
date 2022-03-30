<?php

namespace App\Http\Controllers;

use App\Enums\AroState;
use App\Enums\Department;
use App\Enums\Report;
use App\Enums\SignatoryLocation;
use App\Models\AllotmentClass;
use App\Models\AllotmentReleaseOrder;
use App\Models\AllotmentReleaseOrderItem;
use App\Models\AppropriationAdjustment;
use App\Models\AppropriationSource;
use App\Models\Augmentation;
use App\Models\Card;
use App\Models\ChartOfAccount;
use App\Models\DocumentHistory;
use App\Models\ResponsibilityCenter;
use App\Models\ResponsibilityCenterType;
use App\Models\Signatory;
use Illuminate\Http\Request;
use PDF;

class ReportController extends Controller
{
    public function saaobIndex()
    {
        return view('report.saaob.index');
    }

    public function scbaaIndex()
    {
        return view('report.scbaa');
    }

    public function lumpSumIndex()
    {
        return view('report.saaob.lump-sum');
    }

    public function summaryOfAllotmentReleases()
    {
        return view('report.statement-of-allotment-releases');
    }

    public function appropriationAdjustmentReport()
    {
        return view('report.appropriation-adjustment');
    }

    public function augmentationReport()
    {
        return view('report.augmentation');
    }

    public function responsibilityCenterTypes(Request $request)
    {
        $responsibilityCenterTypes = ResponsibilityCenterType::query();

        $responsibilityCenterTypes->select('id')
            ->selectRaw("name as text")
            ->whereHas('responsibilityCenters');

        if ($request->search) {
            $responsibilityCenterTypes->where('name', 'LIKE', '%' . $request->search . '%');
        }

        $responsibilityCenterTypes = $responsibilityCenterTypes->paginate(5);

        $fetched = $responsibilityCenterTypes->items();
        if ($request->page <= 1) {
            $fetched = collect($responsibilityCenterTypes->items())
                ->prepend(['id' => 'all', 'text' => 'All'])->toArray();
        }

        return response()->json([
            'results' => $fetched,
            'hasMorePages' => $responsibilityCenterTypes->hasMorePages()
        ]);
    }

    public function responsiblityCenters(Request $request)
    {
        $responsibilityCenterType = ResponsibilityCenterType::find($request->selectedResponsibilityCenterType);

        $responsibilityCenters = ResponsibilityCenter::query();

        $responsibilityCenters->select('id')
            ->selectRaw("CONCAT(
                IFNULL(code, ''),
                IF(title IS NULL, '',
                CONCAT(' (', title , ')')))
                as text");

        if ($responsibilityCenterType) {
            $responsibilityCenters->whereHas('responsibilityCenterType', function ($query) use ($responsibilityCenterType) {
                $query->where('id', $responsibilityCenterType->id);
            });
        }

        if ($request->search) {
            $responsibilityCenters->where('code', 'LIKE', '%' . $request->search . '%')
                ->orWhere('title', 'LIKE', '%' . $request->search . '%');
        }

        $responsibilityCenters = $responsibilityCenters->paginate(5);

        $fetched = $responsibilityCenters->items();
        if ($request->page <= 1) {
            $fetched = collect($responsibilityCenters->items())
                ->prepend(['id' => 'all', 'text' => 'All'])->toArray();
        }

        return response()->json([
            'results' => $fetched,
            'hasMorePages' => $responsibilityCenters->hasMorePages()
        ]);
    }

    public function getResponsibilityCentersWithAugmentations(Request $request)
    {
        $sourceIds = Augmentation::distinct('source_responsibility_center_id')
            ->pluck('source_responsibility_center_id');

        $responsibilityCenters = ResponsibilityCenter::query();
        $responsibilityCenters = $responsibilityCenters->whereIn('id', $sourceIds)
            ->select('id')->selectRaw("CONCAT(
                IFNULL(code, ''),
                IF(title IS NULL, '',
                CONCAT(' (', title, ')')))
                as text");

        if ($request->search) {
            $responsibilityCenters = $responsibilityCenters->searchAugmentations($request->search);
        }
        $responsibilityCenters = $responsibilityCenters->paginate(5);

        $fetched = $responsibilityCenters->items();
        if ($request->page <= 1) {
            $fetched = collect($responsibilityCenters->items())
                ->prepend(['id' => 'all', 'text' => 'All'])->toArray();
        }

        return response()->json([
            'results' => $fetched,
            'hasMorePages' => $responsibilityCenters->hasMorePages()
        ]);
    }

    public function getResponsibilityCentersWithAro(Request $request)
    {
        $responsibilityCentersWithAro = ResponsibilityCenter::whereHas('allotmentReleaseOrders');
        $responsibilityCentersWithAro->select('id')
            ->selectRaw("CONCAT(
                IFNULL(code, ''),
                IF(title IS NULL, '',
                CONCAT(' (', title , ')')))
                as text");
        if ($request->search) {
            $responsibilityCentersWithAro->where('code', 'LIKE', '%' . $request->search . '%')
                ->orWhere('title', 'LIKE', '%' . $request->search . '%');
        }

        $responsibilityCentersWithAro = $responsibilityCentersWithAro->paginate(5);

        $fetched = $responsibilityCentersWithAro->items();
        if ($request->page <= 1) {
            $fetched = collect($responsibilityCentersWithAro->items())
                ->prepend(['id' => 'all', 'text' => 'All', 'selected' => true])->toArray();
        }

        return response()->json([
            'results' => $fetched,
            'hasMorePages' => $responsibilityCentersWithAro->hasMorePages()
        ]);
    }

    public function getResponsiblityCentersWithAppropriationAdjustment(Request $request)
    {
        $responsiblityCentersWithAppropriationAdjustments = ResponsibilityCenter::whereHas('appropriationAdjustments');
        $responsiblityCentersWithAppropriationAdjustments->select('id')
            ->selectRaw("CONCAT(
                IFNULL(code, ''),
                IF(title IS NULL, '',
                CONCAT(' (', title , ')')))
                as text");
        if ($request->search) {
            $responsiblityCentersWithAppropriationAdjustments->where('code', 'LIKE', '%' . $request->search . '%')
                ->orWhere('title', 'LIKE', '%' . $request->search . '%');
        }
        $responsiblityCentersWithAppropriationAdjustments = $responsiblityCentersWithAppropriationAdjustments->paginate(5);

        $fetched = $responsiblityCentersWithAppropriationAdjustments->items();
        if ($request->page <= 1) {
            $fetched = collect($responsiblityCentersWithAppropriationAdjustments->items())
                ->prepend(['id' => 'all', 'text' => 'All', 'selected' => true])->toArray();
        }

        return response()->json([
            'results' => $fetched,
            'hasMorePages' => $responsiblityCentersWithAppropriationAdjustments->hasMorePages()
        ]);
    }

    public function getAllotmentClassesWithAppropriationAdjustment(Request $request)
    {
        $allotmentClasses = AllotmentClass::whereHas('appropriationAdjustments');
        if($request->search) {
            $allotmentClasses = $allotmentClasses->where('code', 'LIKE', '%' . $request->search . '%')
                ->orWhere('class', 'LIKE', '%' . $request->search . '%');
        }
        $allotmentClasses = $allotmentClasses->simplePaginate(5);

        $fetched = $allotmentClasses->items();
        if ($request->page <= 1) {
            $fetched = collect($allotmentClasses->items())
                ->prepend(['id' => 'all', 'text' => 'All', 'selected' => true])->toArray();
        }

        return response()->json([
            'results' => $fetched,
            'hasMorePages' => $allotmentClasses->hasMorePages()
        ]);
    }

    public function getChartOfAccountsWithAppropriationAdjustment(Request $request)
    {
        $chartOfAccounts = ChartOfAccount::whereHas('appropriationAdjustments');
        if($request->search) {
            $chartOfAccounts = $chartOfAccounts->where('code', 'LIKE', '%' . $request->search . '%')
                ->orWhere('title', 'LIKE', '%' . $request->search . '%');
        }
        $chartOfAccounts = $chartOfAccounts->simplePaginate(5);

        $fetched = $chartOfAccounts->items();
        if ($request->page <= 1) {
            $fetched = collect($chartOfAccounts->items())
                ->prepend(['id' => 'all', 'text' => 'All', 'selected' => true])->toArray();
        }

        return response()->json([
            'results' => $fetched,
            'hasMorePages' => $chartOfAccounts->hasMorePages()
        ]);
    }

    public function allotmentClasses(Request $request)
    {
        $allotmentClasses = AllotmentClass::query();
        $allotmentClasses->select('id', 'class as text');
        if ($request->search) {
            $allotmentClasses->where('class', 'LIKE', '%' . $request->search . '%');
        }
        $allotmentClasses = $allotmentClasses->paginate(5);

        $fetched = $allotmentClasses->items();
        if ($request->page <= 1) {
            $fetched = collect($allotmentClasses->items())
                ->prepend(['id' => 'all', 'text' => 'All', 'selected' => true])->toArray();
        }

        return response()->json([
            'results' => $fetched,
            'hasMorePages' => $allotmentClasses->hasMorePages()
        ]);
    }

    public function getAppropriationSources(Request $request)
    {
        $appropriationSources = AppropriationSource::query();
        $appropriationSources = $appropriationSources->select('id', 'title as text');
        if ($request->search) {
            $appropriationSources = $appropriationSources->where('title', 'LIKE', '%' . $request->search . '%');
        }
        $appropriationSources = $appropriationSources->simplePaginate(5);

        $fetched = $appropriationSources->items();
        if ($request->page <= 1) {
            $fetched = collect($appropriationSources->items())
                ->prepend(['id' => 'all', 'text' => 'All', 'selected' => true])->toArray();
        }

        return response()->json([
            'results' => $fetched,
            'hasMorePages' => $appropriationSources->hasMorePages()
        ]);
    }

    public function appropriationSources()
    {
        return view('report.appropriation-source');
    }

    public function accounting()
    {
        return view('report.accounting.index');
    }

    public function printSaaob(Request $request, ResponsibilityCenter $responsibilityCenter)
    {
        $startDate = $request->startDate;
        $endDate = $request->endDate;
        $dateRange = ['startDate' => $startDate, 'endDate' => $endDate];

        $allotmentClasses = ChartOfAccount::withResponsibilityCenter(
            $responsibilityCenter->id,
            $request->allotmentClassId,
            $dateRange
        )->get()->groupBy('allotment_class_id');

        $leftSignatory = Signatory::where('location', SignatoryLocation::LEFT)
            ->where('report', Report::SAAOB_REPORT)
            ->first();

        $middleSignatory = Signatory::where('location', SignatoryLocation::MIDDLE)
            ->where('report', Report::SAAOB_REPORT)
            ->first();

        $rightSignatory = Signatory::where('location', SignatoryLocation::RIGHT)
            ->where('report', Report::SAAOB_REPORT)
            ->first();

        $pdf = PDF::loadView('report.pdf.saaob', compact(
            'responsibilityCenter',
            'allotmentClasses',
            'startDate',
            'endDate',
            'leftSignatory',
            'middleSignatory',
            'rightSignatory',
        ));

        $fileName = 'saaob-for-' . $startDate . '-to-' . $endDate . '.pdf';
        return $pdf->stream($fileName);
    }

    public function printSummaryTransaction(Request $request)
    {
        $isPaid = $request->isPaid;
        $startDate = $request->startDate;
        $endDate = $request->endDate;

        $cards = Card::whereBetween('created_at', [$startDate, $endDate])
            ->when($isPaid == 'paid', function ($query) {
                $query->whereHas('modeOfPayments');
            })
            ->when($isPaid == 'unpaid', function ($query) {
                $query->whereDoesntHave('modeOfPayments');
            })
            ->get();

        $leftSignatory = Signatory::where('location', SignatoryLocation::LEFT)
            ->where('report', Report::SUMMARY_OF_TRANSACTIONS_REPORT)
            ->first();

        $middleSignatory = Signatory::where('location', SignatoryLocation::MIDDLE)
            ->where('report', Report::SUMMARY_OF_TRANSACTIONS_REPORT)
            ->first();

        $rightSignatory = Signatory::where('location', SignatoryLocation::RIGHT)
            ->where('report', Report::SUMMARY_OF_TRANSACTIONS_REPORT)
            ->first();

        $pdf = PDF::loadView('report.pdf.summary-transaction', compact(
            'cards',
            'isPaid',
            'startDate',
            'endDate',
            'leftSignatory',
            'middleSignatory',
            'rightSignatory',
        ));

        $fileName = 'summary-transaction-for-' . $startDate . '-to-' . $endDate . '.pdf';
        return $pdf->stream($fileName);
    }

    public function printAccountingReport(Request $request)
    {
        $selectedFundAccount = $request->selectedFundAccount;
        $startDate = $request->startDate;
        $endDate = $request->endDate;

        $cards = Card::whereHas('boards', function ($query) {
            $query->where('department', '!=', Department::BUDGET);
        })
            ->where('accounting_received_date', '!=', null)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->when($selectedFundAccount != 'All', function ($query) use ($selectedFundAccount) {
                $query->whereHas('chartOfAccount', function ($query) use ($selectedFundAccount) {
                    $query->whereHas('allotmentReleaseOrderItems', function ($query) use ($selectedFundAccount) {
                        $query->where('state', AroState::APPROVED)
                            ->whereHas('allotmentReleaseOrder', function ($query) use ($selectedFundAccount) {
                                $query->where('fund_account_id', $selectedFundAccount);
                            });
                    });
                });
            })->get();

        $leftSignatory = Signatory::where('location', SignatoryLocation::LEFT)
            ->where('report', Report::ACCOUNTING_REPORT)
            ->first();

        $middleSignatory = Signatory::where('location', SignatoryLocation::MIDDLE)
            ->where('report', Report::ACCOUNTING_REPORT)
            ->first();

        $rightSignatory = Signatory::where('location', SignatoryLocation::RIGHT)
            ->where('report', Report::ACCOUNTING_REPORT)
            ->first();

        $pdf = PDF::loadView('report.pdf.accounting-report', compact(
            'cards',
            'selectedFundAccount',
            'startDate',
            'endDate',
            'leftSignatory',
            'middleSignatory',
            'rightSignatory',
        ));

        $fileName = 'accounting-report-for-' . $startDate . '-to-' . $endDate . '.pdf';
        return $pdf->stream($fileName);
    }

    public function printAugmentationReport(Request $request)
    {
        $startDate = $request->startDate;
        $endDate = $request->endDate;

        $responsibilityCenter = ResponsibilityCenter::find($request->responsibilityCenterId);

        $chartOfAccountIds = Augmentation::distinct('source_chart_of_account_id')
            ->pluck('source_chart_of_account_id')->toArray();
        $allotmentClasses = ChartOfAccount::whereIn('id', $chartOfAccountIds)
            ->get()->groupBy('allotment_class_id');

        $leftSignatory = Signatory::where('location', SignatoryLocation::LEFT)
            ->where('report', Report::AUGMENTATION_REPORT)
            ->first();

        $middleSignatory = Signatory::where('location', SignatoryLocation::MIDDLE)
            ->where('report', Report::AUGMENTATION_REPORT)
            ->first();

        $rightSignatory = Signatory::where('location', SignatoryLocation::RIGHT)
            ->where('report', Report::AUGMENTATION_REPORT)
            ->first();

        $pdf = PDF::loadView('report.pdf.augmentation-report', compact(
            'responsibilityCenter',
            'allotmentClasses',
            'startDate',
            'endDate',
            'leftSignatory',
            'middleSignatory',
            'rightSignatory',
        ));

        $fileName = 'augmentation-report-for-' . $startDate . '-to-' . $endDate . '.pdf';
        return $pdf->stream($fileName);
    }

    public function printAllotmentRelease(Request $request, ResponsibilityCenter $responsibilityCenter)
    {
        $startDate = $request->startDate;
        $endDate = $request->endDate;
        $dateRange = ['startDate' => $startDate, 'endDate' => $endDate];

        $allotmentClasses = ChartOfAccount::withResponsibilityCenter(
            $responsibilityCenter->id,
            $request->allotmentClassId,
            $dateRange
        )->whereHas('allotmentReleaseOrderItems')->get()->groupBy('allotment_class_id');

        $leftSignatory = Signatory::where('location', SignatoryLocation::LEFT)
            ->where('report', Report::ALLOTMENT_RELEASE_REPORT)
            ->first();

        $middleSignatory = Signatory::where('location', SignatoryLocation::MIDDLE)
            ->where('report', Report::ALLOTMENT_RELEASE_REPORT)
            ->first();

        $rightSignatory = Signatory::where('location', SignatoryLocation::RIGHT)
            ->where('report', Report::ALLOTMENT_RELEASE_REPORT)
            ->first();

        $pdf = PDF::loadView('report.pdf.allotment-release', compact(
            'allotmentClasses',
            'responsibilityCenter',
            'startDate',
            'endDate',
            'leftSignatory',
            'middleSignatory',
            'rightSignatory',
        ));
        $fileName = 'allotment-release-for-' . $startDate . '-to-' . $endDate . '.pdf';
        return $pdf->stream($fileName);
    }

    public function printAppropriationAdjustment(Request $request)
    {
        $responsibilityCenterId = $request->responsibilityCenterId;
        $allotmentClassId = $request->allotmentClassId;
        $chartOfAccountId = $request->chartOfAccountId;
        $startDate = $request->startDate;
        $endDate = $request->endDate;

        $responsibilityCenter = ResponsibilityCenter::find($responsibilityCenterId);

        $appropriationAdjustments = AppropriationAdjustment::when($responsibilityCenterId != 'all', function ($query) use ($responsibilityCenterId) {
            $query->where('responsibility_center_id', $responsibilityCenterId);
        })->when($chartOfAccountId != 'all', function ($query) use ($chartOfAccountId) {
            $query->where('chart_of_account_id', $chartOfAccountId);
        })->when($allotmentClassId != 'all', function ($query) use ($allotmentClassId) {
            $query->whereHas('chartOfAccount', function ($query) use ($allotmentClassId) {
                $query->where('allotment_class_id', $allotmentClassId);
            });
        })->whereBetween('date_of_entry', [$startDate, $endDate])->get();

        $leftSignatory = Signatory::where('location', SignatoryLocation::LEFT)
            ->where('report', Report::APPROPRIATION_ADJUSTMENT_REPORT)
            ->first();

        $middleSignatory = Signatory::where('location', SignatoryLocation::MIDDLE)
            ->where('report', Report::APPROPRIATION_ADJUSTMENT_REPORT)
            ->first();

        $rightSignatory = Signatory::where('location', SignatoryLocation::RIGHT)
            ->where('report', Report::APPROPRIATION_ADJUSTMENT_REPORT)
            ->first();

        $pdf = PDF::loadView('report.pdf.appropriation-adjustment', compact(
            'appropriationAdjustments',
            'responsibilityCenter',
            'responsibilityCenterId',
            'allotmentClassId',
            'startDate',
            'endDate',
            'leftSignatory',
            'middleSignatory',
            'rightSignatory',
        ));

        $fileName = 'allotment-release-for-' . $startDate . '-to-' . $endDate . '.pdf';
        return $pdf->stream($fileName);
    }

    public function printObligations(Request $request, ResponsibilityCenter $responsibilityCenter)
    {
        $chartOfAccountIds = Card::where('responsibility_center_id', $responsibilityCenter->id)
            ->distinct('chart_of_account_id')->pluck('chart_of_account_id');
        $allotmentClasses = ChartOfAccount::whereIn('id', $chartOfAccountIds)->get()->groupBy('allotment_class_id');
        $startDate = $request->startDate;
        $endDate = $request->endDate;

        $pdf = PDF::loadView('report.pdf.obligations', compact(
            'startDate',
            'endDate',
            'responsibilityCenter',
            'allotmentClasses'
        ));

        $fileName = 'obligation-report-for-' . $startDate . '-to-' . $endDate . '.pdf';

        return $pdf->stream($fileName);
    }

    public function printAllotmentReleaseOrders(AllotmentReleaseOrder $allotmentReleaseOrder)
    {
        $responsibilityCenter = $allotmentReleaseOrder->responsibilityCenter;

        $chartOfAccountIds = AppropriationAdjustment::where('responsibility_center_id', $responsibilityCenter->id)->pluck('chart_of_account_id');

        $allotmentClasses = ChartOfAccount::whereIn('id', $chartOfAccountIds)->orderBy('allotment_class_id')->get()->groupBy('allotment_class_id');

        $leftSignatory = Signatory::where('location', SignatoryLocation::LEFT)
            ->where('report', Report::ALLOTMENT_RELEASE_ORDER_REPORT)
            ->first();

        $middleSignatory = Signatory::where('location', SignatoryLocation::MIDDLE)
            ->where('report', Report::ALLOTMENT_RELEASE_ORDER_REPORT)
            ->first();

        $pdf = PDF::loadView('report.pdf.allotment-release-order', compact(
            'allotmentClasses',
            'allotmentReleaseOrder',
            'leftSignatory',
            'middleSignatory',
        ));

        $fileName = 'allotment-release-order-report' . '.pdf';

        return $pdf->stream($fileName);
    }

    public function printScbaa()
    {
        $pdf = PDF::loadView('report.pdf.scbaa')->setPaper('a4', 'landscape');
        $fileName = 'scbaa-report' . '.pdf';

        return $pdf->stream($fileName);
    }

    public function printLumpSum(ResponsibilityCenterType $responsibilityCenterType)
    {
        $responsibilityCenterType->responsibilityCenters;

        $leftSignatory = Signatory::where('location', SignatoryLocation::LEFT)
            ->where('report', Report::SAAOB_LUMP_SUM_REPORT)
            ->first();

        $middleSignatory = Signatory::where('location', SignatoryLocation::MIDDLE)
            ->where('report', Report::SAAOB_LUMP_SUM_REPORT)
            ->first();

        $rightSignatory = Signatory::where('location', SignatoryLocation::RIGHT)
            ->where('report', Report::SAAOB_LUMP_SUM_REPORT)
            ->first();

        $pdf = PDF::loadView('report.pdf.saaob-lump-sum', compact(
            'responsibilityCenterType',
            'leftSignatory',
            'middleSignatory',
            'rightSignatory',
        ));

        $fileName = 'saaob-lump-sum-report' . '.pdf';

        return $pdf->stream($fileName);
    }

    public function previewDocument(DocumentHistory $documentHistory)
    {
        $filePath = public_path() . $documentHistory->file_path;

        if (!file_exists($filePath)) {
            return redirect()->back()->withStatus('The printable report does not exists in storage.');
        }

        return response()->file($filePath);
    }
}
