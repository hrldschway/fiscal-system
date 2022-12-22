<?php

namespace App\Http\Livewire\Report\Saaob;

use App\Enums\DocumentHistoryType;
use App\Enums\Report;
use App\Enums\SignatoryLocation;
use App\Models\ChartOfAccount;
use App\Models\DocumentHistory;
use App\Models\FundAccount;
use App\Models\ResponsibilityCenter;
use App\Models\ResponsibilityCenterType;
use App\Models\Signatory;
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

    public $reportType;
    public $responsibilityCenterTypeId, $responsibilityCenterTypeText;
    public $fundAccountId, $fundAccountText;
    public $hasQueuedReport = false;
    public $createdDocumentId;
    public $totalAppropriation = 0;
    public $totalAllotment = 0;
    public $totalObligation = 0;
    public $appropriationBalance = 0;
    public $allotmentBalance = 0;
    public $dateOfIssue;

    public $dateRange;
    public $startDate;
    public $endDate;
    public $selectedYear;

    protected $queryString = [
        'responsibilityCenterTypeId' => ['except' => ''],
        'fundAccountId' => ['except' => '']
    ];

    protected function getListeners()
    {
        return [
            'viewDocument'
        ];
    }

    public function setDateRange()
    {
        $this->dispatchBrowserEvent('set-date-range');
    }

    public function getDateRange()
    {
        $startDate = trim(strtok($this->dateRange, '-'));
        $this->startDate = date('Y-m-d', strtotime($startDate));
        $endDate = trim(substr(strrchr($this->dateRange, "-"), 1));
        $this->endDate = date('Y-m-d', strtotime($endDate));
    }

    public function updatedResponsibilityCenterTypeId()
    {
        $this->resetPage();
    }

    public function updatedFundAccountId()
    {
        $this->fundAccountText = object_get($this->getSelectedFundAccount(), 'full_title', 'All');
        $this->resetPage();
    }

    public function getResponsibilityCenterChartOfAccounts(ResponsibilityCenter $responsibilityCenter, $dateRange = [])
    {
        $chartOfAccounts = ChartOfAccount::select('id', 'allotment_class_id', 'name', 'code')
            ->withResponsibilityCenter($responsibilityCenter->id, null, $dateRange)->get();

        return $chartOfAccounts->each(function ($chartOfAccount) use ($responsibilityCenter, $dateRange) {
            $chartOfAccount['total_appropriation'] = $chartOfAccount->getResponsibilityCenterTotalAppropriationAmount($responsibilityCenter->id, $dateRange);
            $chartOfAccount['total_allotment'] = $chartOfAccount->getResponsibilityCenterTotalAllotmentAmount($responsibilityCenter->id, $dateRange);
            $chartOfAccount['total_obligation'] = $chartOfAccount->getResponsibilityCenterTotalObligationAmount($responsibilityCenter->id, $dateRange);
            $chartOfAccount['balance_appropriation'] = $chartOfAccount->getResponsibilityCenterBalanceAppropriationAmount($responsibilityCenter->id, $dateRange);
            $chartOfAccount['balance_allotment'] = $chartOfAccount->getResponsibilityCenterBalanceAllotmentAmount($responsibilityCenter->id, $dateRange);
            return $chartOfAccount;
        });
    }

    public static function getAllotmentClasses(ResponsibilityCenter $responsibilityCenter, $dateRange = [])
    {
        return LumpSum::getResponsibilityCenterChartOfAccounts($responsibilityCenter, $dateRange)
            ->groupBy('allotment_class_id');
    }

    public function getAllotmentClassesWithChartOfAccounts(ResponsibilityCenter $responsibilityCenter)
    {
        $allotmentClassId = $this->allotmentClassId != 'all' ? $this->allotmentClassId : null;

        $dateRange = $this->startDate && $this->endDate
            ? ['startDate' => $this->startDate, 'endDate' => $this->endDate] : [];

        $allotmentClasses = ChartOfAccount::withResponsibilityCenter(
            $responsibilityCenter->id,
            $allotmentClassId,
            $dateRange
        )->get()->groupBy('allotment_class_id');

        return $allotmentClasses;
    }

    public function getResponsibilityCenterType()
    {
        return ResponsibilityCenterType::find($this->responsibilityCenterTypeId);
    }

    public function getSelectedFundAccount()
    {
        return FundAccount::find($this->fundAccountId);
    }

    public function getFundAccountResponsibilityCenterIds()
    {
        if ($this->getSelectedFundAccount()) {
            return $this->getSelectedFundAccount()->fundAccountItems()
                ->pluck('responsibility_center_id');
        }
        return false;
    }

    public function getResponsibilityCenterTypeQuery()
    {
        $fundAccountResponsibilityCenterIds = $this->getFundAccountResponsibilityCenterIds();
        $responsibilityCenterTypes = ResponsibilityCenterType::select('id', 'name');
        if (ResponsibilityCenterType::where('id', $this->responsibilityCenterTypeId)->exists()) {
            $responsibilityCenterTypes = $responsibilityCenterTypes->where('id', $this->responsibilityCenterTypeId);
        }
        if (FundAccount::where('id', $this->fundAccountId)->exists()) {
            $responsibilityCenterTypeIds = ResponsibilityCenter::select('responsibility_center_type_id')
                ->whereIn('id', $fundAccountResponsibilityCenterIds)->pluck('responsibility_center_type_id');
            $responsibilityCenterTypes = $responsibilityCenterTypes->whereIn('id', $responsibilityCenterTypeIds);
        }
        $responsibilityCenterTypes = $responsibilityCenterTypes->with(['responsibilityCenters' => function ($query) use ($fundAccountResponsibilityCenterIds) {
            $query->select('id', 'responsibility_center_type_id', 'code', 'title');
            if ($fundAccountResponsibilityCenterIds) {
                $query = $query->whereIn('id', $fundAccountResponsibilityCenterIds);
            }
            return $query;
        }]);
        return $responsibilityCenterTypes;
    }

    public function getPaginatedResponsibilityCenterTypes()
    {
        $responsibilityCenterTypes = $this->getResponsibilityCenterTypeQuery();
        $responsibilityCenterTypes = $responsibilityCenterTypes->paginate(1);
        return $responsibilityCenterTypes;
    }

    public function getResponsibilityCenterTypes()
    {
        $responsibilityCenterTypes = $this->getResponsibilityCenterTypeQuery();
        $responsibilityCenterTypes = $responsibilityCenterTypes->get();
        return $responsibilityCenterTypes;
    }

    public function getFundAccountAmount()
    {
        $fundAccountResponsibilityCenterIds = $this->getFundAccountResponsibilityCenterIds();
        $totalAppropriation = 0;
        $totalAllotment = 0;
        $totalObligation = 0;
        $appropriationBalance = 0;
        $allotmentBalance = 0;

        $dateRange = $this->startDate && $this->endDate
            ? ['startDate' => $this->startDate, 'endDate' => $this->endDate] : [];

        foreach ($this->getResponsibilityCenterTypeQuery()->cursor() as $responsibilityCenterType) {
            $responsibilityCenterTypeTotalAppropriation = 0;
            $responsibilityCenterTypeTotalAllotment = 0;
            $responsibilityCenterTypeTotalObligation = 0;
            $responsibilityCenterTypeBalanceAppropriation = 0;
            $responsibilityCenterTypeBalanceAllotment = 0;

            $responsibilityCenters = $responsibilityCenterType
                ->responsibilityCenters()
                ->select('id', 'responsibility_center_type_id', 'code', 'title')
                ->when($fundAccountResponsibilityCenterIds !== false, function ($query) use ($fundAccountResponsibilityCenterIds) {
                    $query->select('id', 'responsibility_center_type_id', 'code', 'title');
                    if ($fundAccountResponsibilityCenterIds) {
                        $query = $query->whereIn('id', $fundAccountResponsibilityCenterIds);
                    }
                    return $query;
                })
                ->cursor();

            foreach ($responsibilityCenters as $responsibilityCenter) {
                $chartOfAccounts = $this->getResponsibilityCenterChartOfAccounts($responsibilityCenter, $dateRange);
                $responsibilityCenterTypeTotalAppropriation += $chartOfAccounts->sum('total_appropriation');
                $responsibilityCenterTypeTotalAllotment += $chartOfAccounts->sum('total_allotment');
                $responsibilityCenterTypeTotalObligation += $chartOfAccounts->sum('total_obligation');
                $responsibilityCenterTypeBalanceAppropriation += $chartOfAccounts->sum('balance_appropriation');
                $responsibilityCenterTypeBalanceAllotment += $chartOfAccounts->sum('balance_allotment');
            }
            $totalAppropriation += $responsibilityCenterTypeTotalAppropriation;
            $totalAllotment += $responsibilityCenterTypeTotalAllotment;
            $totalObligation += $responsibilityCenterTypeTotalObligation;
            $appropriationBalance += $responsibilityCenterTypeBalanceAppropriation;
            $allotmentBalance += $responsibilityCenterTypeBalanceAllotment;
        }
        $this->totalAppropriation = $totalAppropriation;
        $this->totalAllotment = $totalAllotment;
        $this->totalObligation = $totalObligation;
        $this->appropriationBalance = $appropriationBalance;
        $this->allotmentBalance = $allotmentBalance;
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
            $responsibilityCenterTypes = $this->getResponsibilityCenterTypes();
            $leftSignatory = Signatory::where('location', SignatoryLocation::LEFT)
                ->where('report', Report::SAAOB_LUMP_SUM_REPORT)
                ->first();
            $middleSignatory = Signatory::where('location', SignatoryLocation::MIDDLE)
                ->where('report', Report::SAAOB_LUMP_SUM_REPORT)
                ->first();
            $rightSignatory = Signatory::where('location', SignatoryLocation::RIGHT)
                ->where('report', Report::SAAOB_LUMP_SUM_REPORT)
                ->first();

            $fundAccountResponsibilityCenterIds = $this->getFundAccountResponsibilityCenterIds();

            $batchHTML = '';
            foreach ($responsibilityCenterTypes as $responsibilityCenterType) {
                $html = view('report.pdf.saaob-lump-sum.content', [
                    'responsibilityCenterType' => $responsibilityCenterType,
                    'fundAccountResponsibilityCenterIds' => $fundAccountResponsibilityCenterIds,
                    'startDate' => $this->startDate,
                    'endDate' => $this->endDate
                ])->render();

                $batchHTML .= removeSpacesInHTML($html);
            }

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

            $this->processDocumentPrintableReport();
        } catch (\Throwable $th) {
            dump($th);
            $this->printErrorMessage();
        }
    }

    public function processDocumentPrintableReport()
    {
        $unprocessedDocument = DocumentHistory::where('document_type', DocumentHistoryType::SAAOB_LUMP_SUM)
            ->where('is_done', false)->first();

        if ($unprocessedDocument) {
            $documentData = json_decode($unprocessedDocument->data, true);
            $leftSignatory = Signatory::find($documentData['leftSignatory']);
            $middleSignatory = Signatory::find($documentData['middleSignatory']);
            $rightSignatory = Signatory::find($documentData['rightSignatory']);

            $selectedFundAccount = $this->getSelectedFundAccount();
            $this->getFundAccountAmount();
            $totalAppropriation = $this->totalAppropriation;
            $totalAllotment = $this->totalAllotment;
            $totalObligation = $this->totalObligation;
            $appropriationBalance = $this->appropriationBalance;
            $allotmentBalance = $this->allotmentBalance;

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
        $this->startDate = $this->selectedYear . '-01-01';
        $this->endDate = $this->selectedYear . '-12-31';

        $selectedResponsibilityCenterType = $this->getResponsibilityCenterType();
        $this->reportType = DocumentHistoryType::SAAOB_LUMP_SUM;
        $this->responsibilityCenterTypeId = object_get($selectedResponsibilityCenterType, 'id', 'all');
        $this->responsibilityCenterTypeText = object_get($selectedResponsibilityCenterType, 'name', 'All');
        $this->fundAccountId = request()->fundAccountId ?? 'All';
        $this->fundAccountText = object_get($this->getSelectedFundAccount(), 'full_title', 'All');
        $this->dateOfIssue = date('Y-m-d');
    }

    public function render()
    {
        $responsibilityCenterTypes = $this->getPaginatedResponsibilityCenterTypes();
        $fundAccountResponsibilityCenterIds = $this->getFundAccountResponsibilityCenterIds();
        $selectedResponsibilityCenterType = $this->getResponsibilityCenterType();
        $selectedFundAccount = $this->getSelectedFundAccount();
        $this->getFundAccountAmount();
        return view('livewire.report.saaob.lump-sum', compact(
            'responsibilityCenterTypes',
            'fundAccountResponsibilityCenterIds',
            'selectedResponsibilityCenterType',
            'selectedFundAccount'
        ));
    }
}
