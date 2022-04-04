<?php

namespace App\Http\Livewire\Report\Saaob;

use App\Enums\DocumentHistoryType;
use App\Enums\Report;
use App\Enums\SignatoryLocation;
use App\Models\AllotmentClass;
use App\Models\ChartOfAccount;
use App\Models\DocumentHistory;
use App\Models\ResponsibilityCenter;
use App\Models\ResponsibilityCenterType;
use App\Models\Signatory;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class SaaobIndex extends Component
{
    use LivewireAlert;
    use WithPagination;

    protected $queryString = [
        'responsibilityCenterTypeId' => ['except' => ''],
        'responsibilityCenterId' => ['except' => ''],
        'allotmentClassId' => ['except' => ''],
        'startDate' => ['except' => ''],
        'endDate' => ['except' => ''],
    ];

    public $responsibilityCenterTypeId;
    public $responsibilityCenterId;
    public $responsibilityCenterText;
    public $allotmentClassId;

    public $dateRange;
    public $startDate;
    public $endDate;
    public $hasQueuedReport = false;
    public $latestBatchId;
    public $selectedYear;
    public $createdDocumentId;
    public $reportType;

    protected function getListeners()
    {
        return [
            'viewDocument',
            'preparePrintableReport',
            'printReport'
        ];
    }

    public function updated()
    {
        $this->resetPage();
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

    public function getResponsibilityCenterType()
    {
        return ResponsibilityCenterType::find($this->responsibilityCenterTypeId);
    }

    public function getSelectedResponsibilityCenter()
    {
        $responsibilityCenter = ResponsibilityCenter::find($this->responsibilityCenterId);
        if ($responsibilityCenter) $responsibilityCenter->responsibilityCenterType;
        return $responsibilityCenter;
    }

    public function getSelectedResponsibilityText()
    {
        $responsibilityCenter = $this->getSelectedResponsibilityCenter();
        $this->responsibilityCenterText = $responsibilityCenter
            ? $responsibilityCenter->code . '- (' . $responsibilityCenter->title . ')' : 'All';
    }

    public function getResponsibilityCenterQuery()
    {
        $selectedResponsibilityCenter = $this->getSelectedResponsibilityCenter();
        $selectedResponsibilityCenterType = $this->getResponsibilityCenterType();
        $responsibilityCenters = ResponsibilityCenter::query();
        if ($selectedResponsibilityCenterType) {
            $responsibilityCenters = $responsibilityCenters->where('responsibility_center_type_id', $selectedResponsibilityCenterType->id);
        }
        if ($selectedResponsibilityCenter) {
            $responsibilityCenters = $responsibilityCenters->where('id', $selectedResponsibilityCenter->id);
        }
        $responsibilityCenters = $responsibilityCenters->orderBy('code');
        return $responsibilityCenters;
    }

    public function getPaginatedResponsibilityCenters()
    {
        $responsibilityCenters = $this->getResponsibilityCenterQuery();
        $responsibilityCenters = $responsibilityCenters->paginate(5);
        return $responsibilityCenters;
    }

    public function getResponsibilityCenters()
    {
        $responsibilityCenters = $this->getResponsibilityCenterQuery();
        $responsibilityCenters = $responsibilityCenters->get();
        return $responsibilityCenters;
    }

    public function getResponsibilityCenterGroupByResponsibilityCenterType()
    {
        $responsibilityCenters = $this->getResponsibilityCenterQuery();
        $responsibilityCenters = $responsibilityCenters->get()->groupBy('responsibility_center_type_id');
        return $responsibilityCenters;
    }

    public function getAllotmentWithChartOfAccounts(ResponsibilityCenter $responsibilityCenter)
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

    public function getLatestMergedDocumentHistoryId()
    {
        $documentHistory = DocumentHistory::where('document_type', DocumentHistoryType::SAAOB)
            ->where('is_done', true)->where('is_merge_file', true)->latest()->first();
        $this->mergedDocumentHistoryId = object_get($documentHistory, 'id', null);
    }

    public function getCreatedDocument()
    {
        return DocumentHistory::find($this->createdDocumentId);
    }

    public function checkIfHasQueuedReport()
    {
        return DocumentHistory::where('document_type', DocumentHistoryType::SAAOB)
            ->where('is_done', false)->exists();
    }

    public function checkIfHasRecentlyCreatedDocument()
    {
        return DocumentHistory::where('document_type', DocumentHistoryType::SAAOB)
            ->whereDate('created_at', Carbon::today())->exists();
    }

    public function getDocumentLatestBatch()
    {
        return DocumentHistory::where('document_type', DocumentHistoryType::SAAOB)->max('batch') ?? 0;
    }

    public function getSelectedAllotmentClass()
    {
        return AllotmentClass::find($this->allotmentClassId);
    }

    public function getAllotmentClasses()
    {
        return AllotmentClass::with('chartOfAccounts')->get();
    }

    public function updatedResponsibilityCenterTypeId()
    {
        $responsibilityCenterType = $this->getResponsibilityCenterType();
        if ($responsibilityCenterType) {
            if ($responsibilityCenterType->responsibilityCenters()
                ->where('id', $this->responsibilityCenterId)->doesntExist()
            ) {
                $this->responsibilityCenterId = 'all';
            }
        }
        $this->allotmentClassId = 'all';
        $this->dispatchBrowserEvent('reset-select-options');
    }

    public function checkIfCanGeneratePrintableReport()
    {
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

        $hasRecentlyCreatedDocument = DocumentHistory::where('document_type', DocumentHistoryType::SAAOB)
            ->where('is_done', true)->whereDate('created_at', Carbon::today())->exists();

        if ($hasRecentlyCreatedDocument) {
            return $this->alert('info', 'Recent Document Exist', [
                'text' => 'There is a recently created printable report. Do you still want to generate a new one?',
                'position' => 'center',
                'timer' => null,
                'toast' => false,
                'showConfirmButton' => true,
                'onConfirmed' => 'preparePrintableReport',
                'confirmButtonText' => 'Yes',
                'showDenyButton' => true,
                'onDenied' => '',
            ]);
        }

        $this->emitSelf('preparePrintableReport');
    }

    public function printReport()
    {
        try {
            $this->hasQueuedReport = true;
            $latestBatch = $this->getDocumentLatestBatch();
            $responsibilityCenterTypes = $this->getResponsibilityCenterGroupByResponsibilityCenterType();
            $leftSignatory = Signatory::where('location', SignatoryLocation::LEFT)
                ->where('report', Report::SAAOB_REPORT)->first();
            $middleSignatory = Signatory::where('location', SignatoryLocation::MIDDLE)
                ->where('report', Report::SAAOB_REPORT)->first();
            $rightSignatory = Signatory::where('location', SignatoryLocation::RIGHT)
                ->where('report', Report::SAAOB_REPORT)->first();

            $batchHTML = '';
            foreach ($responsibilityCenterTypes as $responsibilityCenters) {
                foreach ($responsibilityCenters as $key => $responsibilityCenter) {
                    $showResponsibilityCenterType = false;
                    if ($key === array_key_first($responsibilityCenters->toArray())) {
                        $showResponsibilityCenterType = true;
                    }

                    $allotmentClasses = $this->getAllotmentWithChartOfAccounts($responsibilityCenter);

                    $html = view('report.pdf.saaob.content', [
                        'showResponsibilityCenterType' => $showResponsibilityCenterType,
                        'responsibilityCenter' => $responsibilityCenter,
                        'allotmentClasses' => $allotmentClasses,
                        'startDate' => $this->startDate,
                        'endDate' => $this->endDate
                    ])->render();

                    $batchHTML .= removeSpacesInHTML($html);
                }
            }

            $data = collect([
                'responsibilityCenterId' => $responsibilityCenter->id,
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
            $mergedDocumentHistory->document_type = DocumentHistoryType::SAAOB;
            $mergedDocumentHistory->is_merge_file = true;
            $mergedDocumentHistory->save();

            $this->processDocumentPrintableReport();
        } catch (\Throwable $th) {
            $this->printErrorMessage();
        }
    }

    public function processDocumentPrintableReport()
    {
        $unprocessedBatch = DocumentHistory::where('is_done', false)->max('batch');

        $mergeDocumentHistory = DocumentHistory::where('document_type', DocumentHistoryType::SAAOB)
            ->where('is_done', false)->where('is_merge_file', true)
            ->where('batch', $unprocessedBatch)
            ->first();

        if ($mergeDocumentHistory) {
            $reportData = json_decode($mergeDocumentHistory->data, true);

            $startDate = $reportData['startDate'];
            $endDate = $reportData['endDate'];
            $leftSignatory = Signatory::find($reportData['leftSignatory']);
            $middleSignatory = Signatory::find($reportData['middleSignatory']);
            $rightSignatory = Signatory::find($reportData['rightSignatory']);

            $html = '';
            $html .= view('report.pdf.saaob.header', compact('startDate', 'endDate'))->render();
            $html .= $mergeDocumentHistory->html;
            $html .= view('report.pdf.saaob.footer', compact('leftSignatory', 'middleSignatory', 'rightSignatory'))->render();
            $pdf = App::make('snappy.pdf.wrapper');
            $pdf->setTimeout(10000);
            $pdf->setOption('lowquality', true);
            $pdf->loadHTML($html);
            $fileName = DocumentHistoryType::SAAOB . '_Report-Batch-#' . $unprocessedBatch . '.pdf';
            Storage::put('public/pdf/' . $fileName, $pdf->output());

            $mergeDocumentHistory->file_path = '/storage/pdf/' . $fileName;
            $mergeDocumentHistory->is_done = true;
            $mergeDocumentHistory->save();

            $this->createdDocumentId = $mergeDocumentHistory->id;
            $this->hasQueuedReport = false;
            $this->printSuccessMessage();
        }
    }

    public function preparePrintableReport()
    {
        return $this->alert('info', 'Preparing Printable Report', [
            'text' => 'Please don\'t close the tab while the printable report is being processed.',
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'showConfirmButton' => true,
            'onConfirmed' => 'printReport',
            'confirmButtonText' => 'Okay',
            'allowOutsideClick' => false,
        ]);
    }

    public function printSuccessMessage()
    {
        return $this->alert('success', 'Printable Document Status', [
            'confirmButtonText' => 'View Document',
            'onConfirmed' => 'viewDocument',
            'position' => 'center',
            'showConfirmButton' => true,
            'text' => 'The printable document has been created.',
            'toast' => false,
            'timer' => null
        ]);
    }

    public function printErrorMessage()
    {
        return $this->alert('error', 'Cannot Process Document', [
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
        $this->responsibilityCenterTypeId = request()->responsibilityCenterTypeId ?? 'all';
        $this->responsibilityCenterId = request()->responsibilityCenterId ?? 'all';
        $this->allotmentClassId = request()->allotmentClassId ?? 'all';
        $this->hasQueuedReport = $this->checkIfHasQueuedReport();
        $this->reportType = DocumentHistoryType::SAAOB;
    }

    public function render()
    {
        $responsibilityCenterType = $this->getResponsibilityCenterType();
        $selectedResponsibilityCenter = $this->getSelectedResponsibilityCenter();
        $responsibilityCenters = $this->getPaginatedResponsibilityCenters();
        $selectedAllotmentClass = $this->getSelectedAllotmentClass();
        $allotmentClasses = $selectedResponsibilityCenter
            ? $this->getAllotmentWithChartOfAccounts($selectedResponsibilityCenter)
            : collect();
        $createdDocument = $this->getCreatedDocument();
        $this->getSelectedResponsibilityText();

        return view('livewire.report.saaob.saaob-index',
            compact(
                'allotmentClasses',
                'createdDocument',
                'selectedAllotmentClass',
                'selectedResponsibilityCenter',
                'responsibilityCenters',
                'responsibilityCenterType',
            )
        );
    }
}
