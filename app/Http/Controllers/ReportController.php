<?php

namespace App\Http\Controllers;

use App\Enums\AppropriateAdjustmentTransactionState;
use App\Enums\AroState;
use App\Enums\Department;
use App\Enums\Report;
use App\Enums\SignatoryLocation;
use App\Exports\SaaobExport;
use App\Exports\SaaobLumpSumExport;
use App\Models\AllotmentClass;
use App\Models\AllotmentReleaseOrder;
use App\Models\AppropriationSource;
use App\Models\Augmentation;
use App\Models\Card;
use App\Models\CardItem;
use App\Models\ChartOfAccount;
use App\Models\DocumentHistory;
use App\Models\FundAccount;
use App\Models\ResponsibilityCenter;
use App\Models\ResponsibilityCenterType;
use App\Models\Scbaa;
use App\Models\ScbaaRoot;
use App\Models\Signatory;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use PDF;
use SnappyPDF;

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
        if ($request->search) {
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
        if ($request->search) {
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

    public function getFundAccounts(Request $request)
    {
        $fundAccounts = FundAccount::select('id')
            ->selectRaw(
                "CONCAT(
                IFNULL(code, ''),
                IF(name IS NULL, '',
                CONCAT(' (', name , ')')))
                as text"
            );
        if ($request->search) {
            $fundAccounts = $fundAccounts->where('code', 'LIKE', '%' . $request->search . '%')
                ->where('name', 'LIKE', '%' . $request->search . '%');
        }
        $fundAccounts = $fundAccounts->simplePaginate(5);

        $fetched = $fundAccounts->items();
        if ($request->page <= 1) {
            $fetched = collect($fundAccounts->items())
                ->prepend(['id' => 'all', 'text' => 'All', 'selected' => true])->toArray();
        }

        return response()->json([
            'results' => $fetched,
            'hasMorePages' => $fundAccounts->hasMorePages()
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

    public function saaobExcelExport(Request $request)
    {
        return Excel::download(
            (new SaaobExport)->forResponsibilityCenterType($request->responsibilityCenterTypeId)
                ->forResponsibilityCenter($request->responsiblityCenterId)
                ->forAllotmentClass($request->allotmentClassId)
                ->forStartDate($request->startDate)->forEndDate($request->endDate),
            'saaob-export.xlsx'
        );
    }

    public function saaobLumpSumExcelExport(Request $request)
    {
        return Excel::download(
            (new SaaobLumpSumExport)
                ->forResponsibilityCenterType($request->responsibilityCenterTypeId)
                ->forFundAccount($request->fundAccountId)
                ->forStartDate($request->startDate)
                ->forEndDate($request->endDate),
            Carbon::today()->format('Y-m-d') . '-saaob-lump-sum.xlsx'
        );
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

    public function printObligations(Request $request, ResponsibilityCenter $responsibilityCenter)
    {
        $chartOfAccountIds = CardItem::select('chart_of_account_id')->whereHas('card', function ($query) use ($responsibilityCenter) {
            $query->where('responsibility_center_id', $responsibilityCenter->id);
        })->distinct('chart_of_account_id')->pluck('chart_of_account_id');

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
        $allotmentReleaseOrder->month_issued = $allotmentReleaseOrder->date_of_issue->format('F');
        $chartOfAccounts = DB::table('chart_of_accounts')
            ->select(
                'chart_of_accounts.id',
                'chart_of_accounts.code',
                'chart_of_accounts.name',
            )->selectRaw('allotment_classes.class as allotment_class')
            ->selectRaw('allotment_classes.code as allotment_class_code')
            ->selectRaw('SUM(IFNULL(appropriation_adjustment_transactions.amount, 0)) as appropriation')
            ->selectSub(function ($query) use ($allotmentReleaseOrder) {
                $query->from('allotment_release_order_items')->select('allotment_release_order_items.reserved')
                    ->whereRaw('`chart_of_accounts`.`id` = `allotment_release_order_items`.`chart_of_account_id`')
                    ->leftJoin('allotment_release_orders', 'allotment_release_order_items.allotment_release_order_id', 'allotment_release_orders.id')
                    ->where('allotment_release_orders.responsibility_center_id', $allotmentReleaseOrder->responsibility_center_id)
                    ->where('allotment_release_orders.year', $allotmentReleaseOrder->year)
                    ->where('allotment_release_orders.date_of_issue', '<', $allotmentReleaseOrder->date_of_issue->format('Y-m-d'))
                    ->orderBy('allotment_release_orders.created_at', 'desc')->limit(1);
            }, 'reserved')->selectSub(function ($query) use ($allotmentReleaseOrder) {
                $query->from('allotment_release_order_items')->select('allotment_release_order_items.total_release')
                    ->whereRaw('`chart_of_accounts`.`id` = `allotment_release_order_items`.`chart_of_account_id`')
                    ->leftJoin('allotment_release_orders', 'allotment_release_order_items.allotment_release_order_id', 'allotment_release_orders.id')
                    ->where('allotment_release_orders.responsibility_center_id', $allotmentReleaseOrder->responsibility_center_id)
                    ->where('allotment_release_orders.year', $allotmentReleaseOrder->year)
                    ->where('allotment_release_orders.date_of_issue', '<', $allotmentReleaseOrder->date_of_issue->format('Y-m-d'))
                    ->where('allotment_release_orders.id', '!=', $allotmentReleaseOrder->id)
                    ->orderBy('allotment_release_orders.created_at', 'desc')->limit(1);
            }, 'previous')->selectSub(function ($query) use ($allotmentReleaseOrder) {
                $query->from('allotment_release_order_items')->select('allotment_release_order_items.present_release')
                    ->whereRaw('`chart_of_accounts`.`id` = `allotment_release_order_items`.`chart_of_account_id`')
                    ->leftJoin('allotment_release_orders', 'allotment_release_order_items.allotment_release_order_id', 'allotment_release_orders.id')
                    ->where('allotment_release_orders.id', $allotmentReleaseOrder->id)
                    ->orderBy('allotment_release_orders.created_at', 'desc')->limit(1);
            }, 'present')
            ->join('allotment_classes', 'chart_of_accounts.allotment_class_id', 'allotment_classes.id')
            ->leftJoin('appropriation_adjustments', function ($leftJoin) use ($allotmentReleaseOrder) {
                $leftJoin->on('appropriation_adjustments.chart_of_account_id', 'chart_of_accounts.id')
                    ->leftJoin('appropriation_adjustment_transactions', function ($leftJoin) {
                        $leftJoin->on('appropriation_adjustment_transactions.appropriation_adjustment_id', 'appropriation_adjustments.id')
                            ->where('state', AppropriateAdjustmentTransactionState::ADD);
                    })->where('appropriation_adjustments.responsibility_center_id', $allotmentReleaseOrder->responsibility_center_id)
                    ->where('appropriation_adjustments.date_of_entry', '<=', $allotmentReleaseOrder->date_of_issue->format('Y-m-d'))
                    ->where('year', $allotmentReleaseOrder->year);
            })
            ->where('responsibility_center_id', $allotmentReleaseOrder->responsibility_center_id)
            ->groupBy(
                'chart_of_accounts.id',
                'chart_of_accounts.code',
                'chart_of_accounts.name',
                'allotment_classes.class',
                'allotment_classes.code',
            )->orderBy('allotment_classes.id')
            ->orderBy('chart_of_accounts.code');

        $chartOfAccounts = $chartOfAccounts->get();
        $allotmentClasses = $chartOfAccounts->groupBy('allotment_class');

        $totalAppropriation = $chartOfAccounts->sum('appropriation');
        $totalReserved = $chartOfAccounts->sum('reserved');
        $totalPrevious = $chartOfAccounts->sum('previous');
        $totalPresent = $chartOfAccounts->sum('present');

        $allotmentClasses->each(function ($allotmentClass, $key) use ($allotmentClasses, $totalAppropriation, $totalReserved, $totalPrevious, $totalPresent) {
            $allotmentClass->push(
                json_decode(
                    json_encode([
                        'id' => 0,
                        'code' => null,
                        'name' => 'Sub-total',
                        'appropriation' => $allotmentClass->sum('appropriation'),
                        'reserved' => $allotmentClass->sum('reserved'),
                        'previous' => $allotmentClass->sum('previous'),
                        'present' => $allotmentClass->sum('present')
                    ])
                )
            );

            if ($key === $allotmentClasses->keys()->last()) {
                $allotmentClass->push(
                    json_decode(
                        json_encode(([
                            'id' => 0,
                            'code' => null,
                            'name' => 'TOTAL APPROPRIATION',
                            'appropriation' => $totalAppropriation,
                            'reserved' => $totalReserved,
                            'previous' => $totalPrevious,
                            'present' => $totalPresent
                        ]))
                    )
                );
            }
        });

        $leftSignatory = Signatory::where('location', SignatoryLocation::LEFT)
            ->where('report', Report::ALLOTMENT_RELEASE_ORDER_REPORT)
            ->first();

        $middleSignatory = Signatory::where('location', SignatoryLocation::MIDDLE)
            ->where('report', Report::ALLOTMENT_RELEASE_ORDER_REPORT)
            ->first();

        $pdf = SnappyPDF::loadView('report.pdf.allotment-release-order', compact(
            'allotmentClasses',
            'allotmentReleaseOrder',
            'totalPresent',
            'leftSignatory',
            'middleSignatory',
        ))->setOption('margin-bottom', '25mm')
            ->setOption('footer-font-size', '8')
            ->setOption('footer-font-name', 'Franklin Gothic Regular')
            ->setOption('footer-right', 'Page [page] of [topage] pages  ');

        $fileName = 'ARO-' . $allotmentReleaseOrder->date_of_issue->format('Y') . '-' . $allotmentReleaseOrder->aro_no . '.pdf';

        return $pdf->stream($fileName);
    }

    public function printScbaa(ScbaaRoot $scbaaRoot)
    {
        $subScbaas = ScbaaRoot::where('precedent_root_id', $scbaaRoot->id)
            ->whereYear('year', getSelectedYear())->get();
        $scbaaParticulars = Scbaa::with('scbaaAmount')
            ->select('id', 'parent_id', 'depth', 'path', 'name')
            ->where('root_id', $scbaaRoot->id)->where('year', getSelectedYear())
            ->orderBy('path')->get();
        $pdf = PDF::loadView('report.pdf.scbaa', compact('scbaaRoot', 'subScbaas', 'scbaaParticulars'))
            ->setPaper('a4', 'landscape');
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
