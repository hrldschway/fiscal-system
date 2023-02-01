<?php

namespace App\Http\Livewire\Report\Saaob;

use App\Enums\CardState;
use App\Enums\DocumentHistoryType;
use App\Enums\Report;
use App\Enums\SignatoryLocation;
use App\Models\DocumentHistory;
use App\Models\FundAccount;
use App\Models\FundAccountItem;
use App\Models\ResponsibilityCenter;
use App\Models\ResponsibilityCenterType;
use App\Models\Signatory;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class LumpSum extends Component
{
    use LivewireAlert;
    use WithPagination;

    public $dateOfIssue, $startDate, $endDate, $selectedYear;
    public $responsibilityCenterTypeId, $responsibilityCenterTypeText;
    public $fundAccountId, $fundAccountText;
    public $reportType;
    public $hasQueuedReport = false;
    public $createdDocumentId;

    public $queryString = [
        'page' => ['as' => 'p'],
        'responsibilityCenterTypeId' => ['except' => '', 'as' => 'rct'],
        'fundAccountId' => ['except' => '', 'as' => 'fa'],
        'startDate' => ['except' => '', 'as' => 'from'],
        'endDate' => ['except' => '', 'as' => 'to']
    ];

    protected function getListeners()
    {
        return [
            'viewDocument'
        ];
    }

    protected function getSelectedResponsibilityCenterType()
    {
        return ResponsibilityCenterType::select('id', 'name')
            ->find($this->responsibilityCenterTypeId);
    }

    protected function getSelectedFundAccount()
    {
        return FundAccount::select('id')
            ->selectRaw(
                "CONCAT(IFNULL(code, ''),
                IF(name IS NULL, '',
                CONCAT(' (', name , ')')))
                as text"
            )->find($this->fundAccountId);
    }

    protected function updatedResponsibilityCenterTypeId($value)
    {
        $this->responsibilityCenterTypeText = object_get($this->getSelectedResponsibilityCenterType(), 'name');
        $this->resetPage();
    }

    protected function updatedFundAccountId($value)
    {
        $this->fundAccountText = object_get($this->getSelectedFundAccount(), 'text');
        $this->resetPage();
    }

    public function setDateRange($startDate, $endDate)
    {
        $this->startDate = Carbon::parse($startDate)->setTimezone('Asia/Manila')->format('Y-m-d');
        $this->endDate = Carbon::parse($endDate)->setTimezone('Asia/Manila')->format('Y-m-d');
    }

    public function getResponsibilityCenterTypeQuery()
    {
        $responsibilityCenterTypes = ResponsibilityCenterType::select('id', 'name')
            ->when(ResponsibilityCenterType::where('id', $this->responsibilityCenterTypeId)->exists(), function ($query) {
                $query->where('id', $this->responsibilityCenterTypeId);
            })->when(FundAccount::where('id', $this->fundAccountId)->exists(), function ($query) {
                $query->whereIn(
                    'id',
                    ResponsibilityCenter::select('responsibility_center_type_id')->distinct()
                        ->whereIn(
                            'id',
                            FundAccountItem::select('responsibility_center_id')->distinct()
                                ->where('fund_account_id', $this->fundAccountId)->pluck('responsibility_center_id')
                        )->pluck('responsibility_center_type_id')
                );
            })->whereIn(
                'id',
                ResponsibilityCenter::select('responsibility_center_type_id')->distinct()
                    ->whereExists(function ($query) {
                        $dateRange = ['startDate' => $this->startDate, 'endDate' => $this->endDate];
                        $isValidDateRange = checkIfValidDate(Arr::get($dateRange, 'startDate')) && checkIfValidDate(Arr::get($dateRange, 'endDate'));

                        $query->from('chart_of_accounts')->selectRaw('1')
                            ->where(function ($query) use ($dateRange, $isValidDateRange) {
                                $query->whereExists(function ($query) use ($dateRange, $isValidDateRange) {
                                    $query->from('appropriation_adjustments')->selectRaw('1')
                                        ->where('appropriation_adjustments.amount', '>', 0)
                                        ->whereRaw('`chart_of_accounts`.`id` = `appropriation_adjustments`.`chart_of_account_id`')
                                        ->whereRaw('`appropriation_adjustments`.`responsibility_center_id` = `responsibility_centers`.`id`')
                                        ->when($isValidDateRange, function ($query) use ($dateRange) {
                                            $query->whereBetween('date_of_entry', [$dateRange['startDate'], $dateRange['endDate']]);
                                        })->limit(1);
                                })->orWhereExists(function ($query) use ($dateRange, $isValidDateRange) {
                                    $query->from('allotment_release_order_items')->selectRaw('1')
                                        ->whereRaw('`chart_of_accounts`.`id` = `allotment_release_order_items`.`chart_of_account_id`')
                                        ->where('present_release', '>', 0)
                                        ->whereExists(function ($query) use ($dateRange, $isValidDateRange) {
                                            $query->from('allotment_release_orders')->selectRaw('1')
                                                ->whereRaw('`allotment_release_orders`.`id` = `allotment_release_order_items`.`allotment_release_order_id`')
                                                ->whereRaw('`allotment_release_orders`.`responsibility_center_id` = `responsibility_centers`.`id`')
                                                ->when($isValidDateRange, function ($query) use ($dateRange) {
                                                    $query->whereBetween('date_of_issue', [$dateRange['startDate'], $dateRange['endDate']]);
                                                })->limit(1);
                                        })->limit(1);
                                })->orWhereExists(function ($query) use ($dateRange, $isValidDateRange) {
                                    $query->from('card_items')->selectRaw('1')
                                        ->where('card_items.amount', '>', 0)
                                        ->whereRaw('`chart_of_accounts`.`id` = `card_items`.`chart_of_account_id`')
                                        ->whereExists(function ($query) use ($dateRange, $isValidDateRange) {
                                            $query->from('cards')->selectRaw('1')
                                                ->whereRaw('`cards`.`id` = `card_items`.`card_id`')
                                                ->whereIn('state', [CardState::INPROGRESS, CardState::APPROVED])
                                                ->whereRaw('`cards`.`responsibility_center_id` = `responsibility_centers`.`id`')
                                                ->when($isValidDateRange, function ($query) use ($dateRange) {
                                                    $query->whereDate('created_at', '>=', $dateRange['startDate'])
                                                        ->whereDate('created_at', '<=', $dateRange['endDate']);
                                                })->limit(1);
                                        })->limit(1);
                                });
                            })->limit(1);
                    })->pluck('responsibility_center_type_id')
            );
        return $responsibilityCenterTypes;
    }

    public function getResponsibilityCenterTypes(): Collection
    {
        $responsibilityCenterTypes = $this->getResponsibilityCenterTypeQuery()->get();
        $responsibilityCenterTypes->each(function ($responsibilityCenterType) {
            $responsibilityCenterType['responsibilityCenters'] = $responsibilityCenterType
                ->getResponsibilityCentersByFundAccount($this->fundAccountId, ['startDate' => $this->startDate, 'endDate' => $this->endDate]);
            $responsibilityCenterType['responsibilityCenters']->each(function ($responsibilityCenter) {
                $responsibilityCenter['allotmentClasses'] = $responsibilityCenter->getAllotmentClasses(
                    ['startDate' => $this->startDate, 'endDate' => $this->endDate]
                );
                $responsibilityCenter['responsibility_center_appropriation'] = $responsibilityCenter['allotmentClasses']->sum(function ($chartOfAccounts) {
                    return $chartOfAccounts->sum('appropriation');
                });
                $responsibilityCenter['responsibility_center_allotment'] = $responsibilityCenter['allotmentClasses']->sum(function ($chartOfAccounts) {
                    return $chartOfAccounts->sum('allotment');
                });
                $responsibilityCenter['responsibility_center_obligation'] = $responsibilityCenter['allotmentClasses']->sum(function ($chartOfAccounts) {
                    return $chartOfAccounts->sum('obligation');
                });
                $responsibilityCenter['responsibility_center_appropriation_balance'] = $responsibilityCenter['allotmentClasses']->sum(function ($chartOfAccounts) {
                    return $chartOfAccounts->sum('appropriation_balance');
                });
                $responsibilityCenter['responsibility_center_allotment_balance'] = $responsibilityCenter['allotmentClasses']->sum(function ($chartOfAccounts) {
                    return $chartOfAccounts->sum('allotment_balance');
                });
                return $responsibilityCenter;
            });
            $responsibilityCenterType['responsibility_center_type_appropriation'] = $responsibilityCenterType['responsibilityCenters']->sum('responsibility_center_appropriation');
            $responsibilityCenterType['responsibility_center_type_allotment'] = $responsibilityCenterType['responsibilityCenters']->sum('responsibility_center_allotment');
            $responsibilityCenterType['responsibility_center_type_obligation'] = $responsibilityCenterType['responsibilityCenters']->sum('responsibility_center_obligation');
            $responsibilityCenterType['responsibility_center_type_appropriation_balance'] = $responsibilityCenterType['responsibilityCenters']->sum('responsibility_center_appropriation_balance');
            $responsibilityCenterType['responsibility_center_type_allotment_balance'] = $responsibilityCenterType['responsibilityCenters']->sum('responsibility_center_allotment_balance');
            return $responsibilityCenterType;
        });
        return $responsibilityCenterTypes;
    }

    public function getPaginatedResponsibilityCenterTypes()
    {
        $responsibilityCenterTypes = $this->getResponsibilityCenterTypeQuery()->paginate(1);
        $responsibilityCenterTypes->each(function ($responsibilityCenterType) {
            $responsibilityCenterType['responsibilityCenters'] = $responsibilityCenterType
                ->getResponsibilityCentersByFundAccount($this->fundAccountId, ['startDate' => $this->startDate, 'endDate' => $this->endDate]);
            $responsibilityCenterType['responsibilityCenters']->each(function ($responsibilityCenter) {
                $responsibilityCenter['allotmentClasses'] = $responsibilityCenter->getAllotmentClasses(
                    ['startDate' => $this->startDate, 'endDate' => $this->endDate]
                );
                $responsibilityCenter['responsibility_center_appropriation'] = $responsibilityCenter['allotmentClasses']->sum(function ($chartOfAccounts) {
                    return $chartOfAccounts->sum('appropriation');
                });
                $responsibilityCenter['responsibility_center_allotment'] = $responsibilityCenter['allotmentClasses']->sum(function ($chartOfAccounts) {
                    return $chartOfAccounts->sum('allotment');
                });
                $responsibilityCenter['responsibility_center_obligation'] = $responsibilityCenter['allotmentClasses']->sum(function ($chartOfAccounts) {
                    return $chartOfAccounts->sum('obligation');
                });
                $responsibilityCenter['responsibility_center_appropriation_balance'] = $responsibilityCenter['allotmentClasses']->sum(function ($chartOfAccounts) {
                    return $chartOfAccounts->sum('appropriation_balance');
                });
                $responsibilityCenter['responsibility_center_allotment_balance'] = $responsibilityCenter['allotmentClasses']->sum(function ($chartOfAccounts) {
                    return $chartOfAccounts->sum('allotment_balance');
                });
                return $responsibilityCenter;
            });
            $responsibilityCenterType['responsibility_center_type_appropriation'] = $responsibilityCenterType['responsibilityCenters']->sum('responsibility_center_appropriation');
            $responsibilityCenterType['responsibility_center_type_allotment'] = $responsibilityCenterType['responsibilityCenters']->sum('responsibility_center_allotment');
            $responsibilityCenterType['responsibility_center_type_obligation'] = $responsibilityCenterType['responsibilityCenters']->sum('responsibility_center_obligation');
            $responsibilityCenterType['responsibility_center_type_obligation'] = $responsibilityCenterType['responsibilityCenters']->sum('responsibility_center_appropriation_balance');
            $responsibilityCenterType['responsibility_center_type_obligation'] = $responsibilityCenterType['responsibilityCenters']->sum('responsibility_center_allotment_balance');

            return $responsibilityCenterType;
        });
        return $responsibilityCenterTypes;
    }

    public function checkIfHasRecentlyCreatedDocument()
    {
        return DocumentHistory::where('document_type', DocumentHistoryType::SAAOB_LUMP_SUM)
            ->whereDate('created_at', Carbon::today())->exists();
    }

    public function getDocumentLatestBatch()
    {
        return DocumentHistory::where('document_type', DocumentHistoryType::SAAOB_LUMP_SUM)
            ->max('batch') ?? 0;
    }

    public function printReport()
    {
        try {
            if ($this->hasQueuedReport && $this->checkIfHasRecentlyCreatedDocument()) {
                $this->printErrorMessage();
            }

            $this->hasQueuedReport = true;
            $latestBatch = $this->getDocumentLatestBatch();
            $leftSignatory = Signatory::where('location', SignatoryLocation::LEFT)
                ->where('report', Report::SAAOB_LUMP_SUM_REPORT)
                ->first();
            $middleSignatory = Signatory::where('location', SignatoryLocation::MIDDLE)
                ->where('report', Report::SAAOB_LUMP_SUM_REPORT)
                ->first();
            $rightSignatory = Signatory::where('location', SignatoryLocation::RIGHT)
                ->where('report', Report::SAAOB_LUMP_SUM_REPORT)
                ->first();

            $responsibilityCenterTypes = $this->getResponsibilityCenterTypes();
            $batchHTML = removeSpacesInHTML(view('report.pdf.saaob-lump-sum.content', [
                'responsibilityCenterTypes' => $responsibilityCenterTypes,
            ])->render());

            $data = collect([
                'leftSignatory' => object_get($leftSignatory, 'id'),
                'middleSignatory' => object_get($middleSignatory, 'id'),
                'rightSignatory' => object_get($rightSignatory, 'id'),
            ]);

            $mergedDocumentHistory = new DocumentHistory();
            $mergedDocumentHistory->data = $data;
            $mergedDocumentHistory->html = $batchHTML;
            $mergedDocumentHistory->batch = $latestBatch + 1;
            $mergedDocumentHistory->document_type = DocumentHistoryType::SAAOB_LUMP_SUM;
            $mergedDocumentHistory->is_merge_file = true;
            $mergedDocumentHistory->save();
            $this->processDocumentPrintableReport([
                'total_appropriation' => $responsibilityCenterTypes->sum('responsibility_center_type_appropriation'),
                'total_allotment' => $responsibilityCenterTypes->sum('responsibility_center_type_allotment'),
                'total_obligation' => $responsibilityCenterTypes->sum('responsibility_center_type_obligation'),
                'total_appropriation_balance' => $responsibilityCenterTypes->sum('responsibility_center_type_appropriation_balance'),
                'total_allotment_balance' => $responsibilityCenterTypes->sum('responsibility_center_type_allotment_balance')
            ]);
        } catch (\Throwable $th) {
            dump($th);
            $this->printErrorMessage();
        }
    }

    public function processDocumentPrintableReport($totalAmounts = [])
    {
        $unprocessedDocument = DocumentHistory::where('document_type', DocumentHistoryType::SAAOB_LUMP_SUM)
            ->where('is_done', false)->latest()->first();

        if ($unprocessedDocument) {
            $documentData = json_decode($unprocessedDocument->data, true);
            $leftSignatory = Signatory::find($documentData['leftSignatory']);
            $middleSignatory = Signatory::find($documentData['middleSignatory']);
            $rightSignatory = Signatory::find($documentData['rightSignatory']);

            $selectedFundAccount = $this->getSelectedFundAccount();
            $totalAppropriation = Arr::get($totalAmounts, 'total_appropriation', 0);
            $totalAllotment = Arr::get($totalAmounts, 'total_allotment', 0);
            $totalObligation = Arr::get($totalAmounts, 'total_obligation', 0);
            $appropriationBalance = Arr::get($totalAmounts, 'total_appropriation_balance', 0);
            $allotmentBalance = Arr::get($totalAmounts, 'total_allotment_balance', 0);

            $html = '';
            $html .= view('report.pdf.saaob-lump-sum.header', ['dateOfIssue' => $this->dateOfIssue])->render();
            $html .= $unprocessedDocument->html;
            $html .= view('report.pdf.saaob-lump-sum.footer', compact(
                'leftSignatory',
                'middleSignatory',
                'rightSignatory',
                'selectedFundAccount',
                'totalAppropriation',
                'totalAllotment',
                'totalObligation',
                'appropriationBalance',
                'allotmentBalance'
            ))->render();
            $pdf = App::make('snappy.pdf.wrapper');
            $pdf->setTimeout(10000);
            $pdf->setOption('lowquality', true)
                ->setOption('footer-center', 'Page [page] of [toPage]')
                ->setOption('footer-font-size', 7);
            $pdf->loadHTML($html);
            $fileName = preg_replace('/\s+/', '_', DocumentHistoryType::SAAOB_LUMP_SUM) . '_Report-Batch-#' . $unprocessedDocument->batch . '.pdf';
            $unprocessedDocument->file_path = '/storage/pdf/' . $fileName;
            $unprocessedDocument->is_done = true;
            $unprocessedDocument->save();
            Storage::delete('public/pdf/' . $fileName);
            Storage::put('public/pdf/' . $fileName, $pdf->output());

            $unprocessedDocument->file_path = '/storage/pdf/' . $fileName;
            $unprocessedDocument->is_done = true;
            $unprocessedDocument->save();

            $this->createdDocumentId = $unprocessedDocument->id;
            $this->printSuccessMessage();
        }
    }

    public function printSuccessMessage()
    {
        return $this->alert('success', 'Print Request Status', [
            'confirmButtonText' => 'View Document',
            'onConfirmed' => 'viewDocument',
            'position' => 'center',
            'showConfirmButton' => true,
            'text' => 'The printable document requested is now ready.',
            'toast' => false,
            'timer' => null
        ]);
    }

    public function printErrorMessage()
    {
        return $this->alert('error', 'Print Request Status', [
            'position' => 'center',
            'text' => 'Cannot process the requested document. Please call the administrator to help you to fix the issue.',
            'position' => 'center',
            'showConfirmButton' => true,
            'toast' => false,
            'timer' => null
        ]);
    }

    public function viewDocument()
    {
        $previewDocumentURL = route('reports.print.previewDocument', $this->createdDocumentId);
        $this->dispatchBrowserEvent('show-created-document', ['documentURL' => $previewDocumentURL]);
    }

    public function mount()
    {
        $this->selectedYear = getSelectedYear();
        $this->startDate = checkIfValidDate(request()->startDate)
            ? request()->from : $this->selectedYear . '-01-01';
        $this->endDate = checkIfValidDate(request()->to)
            ? request()->to : $this->selectedYear . '-12-31';

        $this->reportType = DocumentHistoryType::SAAOB_LUMP_SUM;
        $selectedResponsibilityCenterType = $this->getSelectedResponsibilityCenterType();
        $this->responsibilityCenterTypeId = object_get($selectedResponsibilityCenterType, 'id', 'all');
        $this->responsibilityCenterTypeText = object_get($selectedResponsibilityCenterType, 'name', 'All');
        $selectedFundAccount = $this->getSelectedFundAccount();
        $this->fundAccountId = object_get($selectedFundAccount, 'id', 'all');
        $this->fundAccountText = object_get($selectedFundAccount, 'text', 'All');
        $this->dateOfIssue = Carbon::today()->format('Y-m-d');
    }

    public function render()
    {
        $responsibilityCenterTypes = $this->getPaginatedResponsibilityCenterTypes();
        $selectedResponsibilityCenterType = $this->getSelectedResponsibilityCenterType();
        $selectedFundAccount = $this->getSelectedFundAccount();
        return view('livewire.report.saaob.lump-sum', compact('responsibilityCenterTypes', 'selectedFundAccount', 'selectedResponsibilityCenterType'));
    }
}
