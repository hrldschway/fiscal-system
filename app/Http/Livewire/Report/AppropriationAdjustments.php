<?php

namespace App\Http\Livewire\Report;

use App\Enums\DocumentHistoryType;
use App\Enums\Report;
use App\Enums\SignatoryLocation;
use App\Models\AllotmentClass;
use App\Models\AppropriationAdjustment;
use App\Models\ChartOfAccount;
use App\Models\DocumentHistory;
use App\Models\ResponsibilityCenter;
use App\Models\Signatory;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class AppropriationAdjustments extends Component
{
    use LivewireAlert;
    use WithPagination;

    public $responsibilityCenterId, $responsibilityCenterText;
    public $allotmentClassId, $allotmentClassText;
    public $chartOfAccountId, $chartOfAccountText;
    public $dateRange, $startDate, $endDate, $selectedYear;
    public $search, $reportType, $hasAppropriationAdjustment;
    public $hasQueuedReport;

    protected $queryString = [
        'search' => ['except' => ''],
        'responsibilityCenterId' => ['except' => ''],
        'allotmentClassId' => ['except' => ''],
        'chartOfAccountId' => ['except' => ''],
    ];

    protected function getListeners()
    {
        return [
            'viewDocument',
            'forceGenerateReport'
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

    public function getSelectedResponsibilityCenter()
    {
        $responsibilityCenter = ResponsibilityCenter::find($this->responsibilityCenterId);
        $this->responsibilityCenterId = object_get($responsibilityCenter, 'id', 'all');
        $this->responsibilityCenterText = object_get($responsibilityCenter, 'full_title', 'All');
    }

    public function getSelectedAllotmentClass()
    {
        $allotmentClass = AllotmentClass::find($this->allotmentClassId);
        $this->allotmentClassId = object_get($allotmentClass, 'id', 'all');
        $this->allotmentClassText = object_get($allotmentClass, 'full_title', 'All');
    }

    public function getSelectedChartOfAccount()
    {
        $chartOfAccount = ChartOfAccount::find($this->chartOfAccountId);
        $this->chartOfAccountId = object_get($chartOfAccount, 'id', 'all');
        $this->chartOfAccountText = object_get($chartOfAccount, 'full_title', 'All');
    }

    public function getResponsibilityCenters()
    {
        $responsibilityCenterId = ResponsibilityCenter::where('id', $this->responsibilityCenterId)->exists()
            ? $this->responsibilityCenterId : null;
        $responsibilityCenters = ResponsibilityCenter::query()
            ->whereHas('appropriationAdjustments');
        if ($responsibilityCenterId) {
            $responsibilityCenters->where('id', $responsibilityCenterId);
        }
        return $responsibilityCenters->with('responsibilityCenterType')->get();
    }

    public function getAppropriationAdjustmentQuery()
    {
        $selectedResponsibilityCenter = ResponsibilityCenter::where('id', $this->responsibilityCenterId)->exists();
        $selectedChartOfAccount = ChartOfAccount::where('id', $this->chartOfAccountId)->exists();
        $selectedAllotmentClass = AllotmentClass::where('id', $this->allotmentClassId)->exists();

        $appropriationAdjustments = AppropriationAdjustment::query();
        if ($selectedResponsibilityCenter) {
            $appropriationAdjustments->where('responsibility_center_id', $this->responsibilityCenterId);
        }
        if ($selectedAllotmentClass) {
            $appropriationAdjustments->whereHas('chartOfAccount', function ($appropriationAdjustments) {
                $appropriationAdjustments->where('allotment_class_id', $this->allotmentClassId);
            });
        }
        if ($selectedChartOfAccount) {
            $appropriationAdjustments->where('chart_of_account_id', $this->chartOfAccountId);
        }
        if ((checkIfValidDate($this->startDate) && checkIfValidDate($this->endDate))) {
            $appropriationAdjustments = $appropriationAdjustments->whereBetween('date_of_entry', [$this->startDate, $this->endDate]);
        }
        return $appropriationAdjustments->orderByDesc('date_of_entry');
    }

    public function checkIfHasAppropriationAdjustment()
    {
        $this->hasAppropriationAdjustment = $this->getAppropriationAdjustmentQuery()->exists();
    }

    public function getAppropriationAdjustments()
    {
        $appropriationAdjustments = $this->getAppropriationAdjustmentQuery();
        return $appropriationAdjustments->paginate();
    }

    public function getAppropriationAdjustmentByResponsibilityCenter($responsibilityCenterId, $chartOfAccountId, $allotmentClassId, $startDate, $endDate)
    {
        $selectedResponsibilityCenter = ResponsibilityCenter::where('id', $responsibilityCenterId)->exists();
        $selectedChartOfAccount = ChartOfAccount::where('id', $chartOfAccountId)->exists();
        $selectedAllotmentClass = AllotmentClass::where('id', $allotmentClassId)->exists();

        $appropriationAdjustments = AppropriationAdjustment::query();
        if ($selectedResponsibilityCenter) {
            $appropriationAdjustments->where('responsibility_center_id', $responsibilityCenterId);
        }
        if ($selectedAllotmentClass) {
            $appropriationAdjustments->whereHas('chartOfAccount', function ($appropriationAdjustments) use ($allotmentClassId) {
                $appropriationAdjustments->where('allotment_class_id', $allotmentClassId);
            });
        }
        if ($selectedChartOfAccount) {
            $appropriationAdjustments->where('chart_of_account_id', $chartOfAccountId);
        }
        if ((checkIfValidDate($startDate) && checkIfValidDate($endDate))) {
            $appropriationAdjustments = $appropriationAdjustments->whereBetween('date_of_entry', [$startDate, $endDate]);
        }
        return $appropriationAdjustments->orderByDesc('date_of_entry')->get();
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedResponsibilityCenterId()
    {
        $this->allotmentClassId = 'all';
        $this->chartOfAccountId = 'all';
    }

    public function updatedAllotmentClassId()
    {
        $this->chartOfAccountId = 'all';
    }

    public function getDocumentLatestBatch()
    {
        return DocumentHistory::where('document_type', DocumentHistoryType::APPROPRIATION_ADJUSTMENT)
            ->max('batch') ?? 0;
    }

    public function forceGenerateReport()
    {
        $this->printReport(true);
    }

    public function printReport($forceGenerate = false)
    {
        try {
            if (!$forceGenerate) {
                $hasRecentlyCreatedDocument = DocumentHistory::where('document_type', DocumentHistoryType::APPROPRIATION_ADJUSTMENT)
                    ->where('is_done', true)->whereDate('created_at', Carbon::today())->exists();

                if ($hasRecentlyCreatedDocument) {
                    return $this->alert('info', 'Recent Document Exist', [
                        'text' => 'There is a recently created printable report. Do you still want to generate a new one?',
                        'position' => 'center',
                        'timer' => null,
                        'toast' => false,
                        'showConfirmButton' => true,
                        'onConfirmed' => 'forceGenerateReport',
                        'confirmButtonText' => 'Yes',
                        'showDenyButton' => true,
                        'onDenied' => '',
                    ]);
                }

                if ($this->hasQueuedReport) {
                    return $this->alert('warning', "Can't Generate Report", [
                        'position' => 'center',
                        'timer' => null,
                        'toast' => false,
                        'text' => 'There is pending print request. Please wait for it to finish and try again.',
                        'showConfirmButton' => true,
                        'onConfirmed' => '',
                    ]);
                }
            }

            $this->hasQueuedReport = true;
            $latestBatch = $this->getDocumentLatestBatch();
            $leftSignatory = Signatory::where('location', SignatoryLocation::LEFT)
                ->where('report', Report::APPROPRIATION_ADJUSTMENT_REPORT)->first();
            $middleSignatory = Signatory::where('location', SignatoryLocation::MIDDLE)
                ->where('report', Report::APPROPRIATION_ADJUSTMENT_REPORT)->first();
            $rightSignatory = Signatory::where('location', SignatoryLocation::RIGHT)
                ->where('report', Report::APPROPRIATION_ADJUSTMENT_REPORT)->first();
            $responsibilityCenters = $this->getResponsibilityCenters();

            $batchHTML = '';
            foreach($responsibilityCenters as $responsibilityCenter) {
                $html = view('report.pdf.appropriation-adjustment.content', [
                    'responsibilityCenter' => $responsibilityCenter,
                    'allotmentClassId' => $this->allotmentClassId,
                    'chartOfAccountId' => $this->chartOfAccountId,
                    'startDate' => $this->startDate, 'endDate' => $this->endDate
                ])->render();
                $batchHTML .= removeSpacesInHTML($html);
            }

            $data = collect([
                'startDate' => $this->startDate,
                'endDate' => $this->endDate,
                'leftSignatory' => object_get($leftSignatory, 'id'),
                'middleSignatory' => object_get($middleSignatory, 'id'),
                'rightSignatory' => object_get($rightSignatory, 'id'),
            ])->toJson();

            $mergedDocumentHistory = new DocumentHistory();
            $mergedDocumentHistory->data = $data;
            $mergedDocumentHistory->html = $batchHTML;
            $mergedDocumentHistory->batch = $latestBatch + 1;
            $mergedDocumentHistory->document_type = DocumentHistoryType::APPROPRIATION_ADJUSTMENT;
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
        $unprocessedBatch = DocumentHistory::where('document_type', DocumentHistoryType::APPROPRIATION_ADJUSTMENT)
            ->where('is_done', false)->max('batch');

        $mergeDocumentHistory = DocumentHistory::where('document_type', DocumentHistoryType::APPROPRIATION_ADJUSTMENT)
            ->where('is_done', false)->where('is_merge_file', true)
            ->where('batch', $unprocessedBatch)->first();

        if ($mergeDocumentHistory) {
            $reportData = json_decode($mergeDocumentHistory->data, true);

            $startDate = $reportData['startDate'];
            $endDate = $reportData['endDate'];
            $leftSignatory = Signatory::find($reportData['leftSignatory']);
            $middleSignatory = Signatory::find($reportData['middleSignatory']);
            $rightSignatory = Signatory::find($reportData['rightSignatory']);

            $html = '';
            $html .= view('report.pdf.appropriation-adjustment.header', compact('startDate', 'endDate'))->render();
            $html .= $mergeDocumentHistory->html;
            $html .= view('report.pdf.appropriation-adjustment.footer', compact('leftSignatory', 'middleSignatory', 'rightSignatory'))->render();
            $pdf = App::make('snappy.pdf.wrapper');
            $pdf->setTimeout(1000);
            $pdf->setOption('lowquality', true);
            $pdf->loadHTML($html);
            $fileName = preg_replace('/\s+/', '_', DocumentHistoryType::APPROPRIATION_ADJUSTMENT) . '_Report-Batch-#' . $unprocessedBatch . '.pdf';
            Storage::put('public/pdf/' . $fileName, $pdf->output());

            $mergeDocumentHistory->file_path = '/storage/pdf/' . $fileName;
            $mergeDocumentHistory->is_done = true;
            $mergeDocumentHistory->save();

            $this->createdDocumentId = $mergeDocumentHistory->id;
            $this->printSuccessMessage();
        }
    }

    public function printSuccessMessage()
    {
        return $this->alert('success', 'Printable Document Ready', [
            'confirmButtonText' => 'View Document',
            'onConfirmed' => 'viewDocument',
            'position' => 'center',
            'showConfirmButton' => true,
            'text' => 'The printable document has been created.',
            'toast' => false,
            'timer' => null,
        ]);
    }

    public function printErrorMessage()
    {
        return $this->alert('error', 'Cannot Process Document', [
            'position' => 'center',
            'text' => 'Cannot process requested document. Please contact the administrator to help you fix the issue.',
            'showConfirmationButton' => true,
            'toast' => false,
            'timer' => null,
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
        $this->responsibilityCenterId = request()->responsibilityCenterId;
        $this->allotmentClassId = request()->allotmentClassId;
        $this->chartOfAccountId = request()->chartOfAccountId;
        $this->reportType = DocumentHistoryType::APPROPRIATION_ADJUSTMENT;
        $this->hasQueuedReport = false;
        $this->getSelectedResponsibilityCenter();
        $this->getSelectedAllotmentClass();
        $this->getSelectedChartOfAccount();
    }

    public function render()
    {
        $this->checkIfHasAppropriationAdjustment();
        $allotmentClasses = AllotmentClass::whereHas('chartOfAccounts')->get();
        $chartOfAccounts = ChartOfAccount::whereHas('appropriationAdjustments')->get();
        $appropriationAdjustments = $this->getAppropriationAdjustments();

        return view('livewire.report.appropriation-adjustments', compact(
            'allotmentClasses',
            'chartOfAccounts',
            'appropriationAdjustments'
        ));
    }
}
