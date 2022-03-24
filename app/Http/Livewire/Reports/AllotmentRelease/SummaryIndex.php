<?php

namespace App\Http\Livewire\Reports\AllotmentRelease;

use App\Enums\DocumentHistoryType;
use App\Enums\Report;
use App\Enums\SignatoryLocation;
use App\Models\AllotmentClass;
use App\Models\ChartOfAccount;
use App\Models\DocumentHistory;
use App\Models\ResponsibilityCenter;
use App\Models\Signatory;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Storage;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class SummaryIndex extends Component
{
    use LivewireAlert;
    use WithPagination;

    protected $queryString = [
        'selectedResponsibilityCenterId' => ['except' => ''],
        'allotmentClassId' => ['except' => ''],
        'startDate' => ['except' => ''],
        'endDate' => ['except' => '']
    ];

    public $selectedResponsibilityCenterId, $allotmentClassId, $responsibilityCenterText;
    public $dateRange, $startDate, $endDate, $selectedYear;
    public $hasQueuedReport = false, $createdDocumentId, $reportType;

    protected function getListeners()
    {
        return [
            'viewDocument'
        ];
    }

    protected function setDateRange()
    {
        $this->dispatchBrowserEvent('set-date-range');
    }

    protected function getDateRange()
    {
        $startDate = trim(strtok($this->dateRange, '-'));
        $this->startDate = date('Y-m-d', strtotime($startDate));
        $endDate = trim(substr(strrchr($this->dateRange, "-"), 1));
        $this->endDate = date('Y-m-d', strtotime($endDate));
    }

    protected function getSelectedResponsibilityCenter()
    {
        return ResponsibilityCenter::find($this->selectedResponsibilityCenterId);
    }

    protected function getSelectedResponsibilityCenterText()
    {
        $responsibilityCenter = $this->getSelectedResponsibilityCenter();
        $this->responsibilityCenterText = $responsibilityCenter ? $responsibilityCenter->code
            . ' - (' . $responsibilityCenter->title . ')' : 'All';
    }

    protected function getResponsibilityCenterQuery()
    {
        $selectedResponsibilityCenterId = $this->selectedResponsibilityCenterId != 'all'
            ? $this->selectedResponsibilityCenterId : null;

        $responsibilityCenters = ResponsibilityCenter::query();
        if ($selectedResponsibilityCenterId) {
            $responsibilityCenters = $responsibilityCenters->where('id', $selectedResponsibilityCenterId);
        }
        $responsibilityCenters = $responsibilityCenters->orderBy('responsibility_center_type_id');
        return $responsibilityCenters;
    }

    protected function getPaginatedResponsibilityCenters()
    {
        $responsibilityCenters = $this->getResponsibilityCenterQuery();
        $responsibilityCenters = $responsibilityCenters->paginate(1, ['*'], 'summaryPage');
        return $responsibilityCenters;
    }

    public function getResponsibilityCenterGroupByResponsibiltyCenterType()
    {
        $responsibilityCenters = $this->getResponsibilityCenterQuery();
        $responsibilityCenters = $responsibilityCenters->get()->groupBy('responsibility_center_type_id');
        return $responsibilityCenters;
    }

    protected function getSelectedAllotmentClass()
    {
        return AllotmentClass::find($this->allotmentClassId);
    }

    public function checkIfHasRecentlyCreatedDocument()
    {
        $hasRecentlyCreatedDocument = DocumentHistory::where('document_type', DocumentHistoryType::SAAOB_LUMP_SUM)
            ->whereDate('created_at', Carbon::today())->first();

        if ($hasRecentlyCreatedDocument) {
            $this->alert('info', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'showConfirmButton' => true,
                'onConfirmed' => '',
                'showCancelButton' => true,
                'onDismissed' => '',
                'showDenyButton' => true,
                'onDenied' => '',
            ]);
        }
        return;
    }

    public function checkIfHasQueuedReport()
    {
        if ($this->hasQueuedReport) {
            $this->alert('warning', "Can't Generate Report", [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'There is pending print request. Please wait for it to finish and try again.',
                'showConfirmButton' => true,
                'confirmButtonText' => 'Ok',
            ]);
        }
        return;
    }

    public function getDocumentLatestBatch()
    {
        return DocumentHistory::where('document_type', DocumentHistoryType::ALLOTMENT_RELEASE)
            ->max('batch') ?? 0;
    }

    public function printReport()
    {
        try {
            $this->checkIfHasRecentlyCreatedDocument();
            $this->checkIfHasQueuedReport();

            $this->hasQueuedReport = true;
            $latestBatch = $this->getDocumentLatestBatch();
            $responsibilityCenterTypes = $this->getResponsibilityCenterGroupByResponsibiltyCenterType();
            $leftSignatory = Signatory::where('location', SignatoryLocation::LEFT)
                ->where('report', Report::ALLOTMENT_RELEASE_REPORT)->first();
            $middleSignatory = Signatory::where('location', SignatoryLocation::MIDDLE)
                ->where('report', Report::ALLOTMENT_RELEASE_REPORT)->first();
            $rightSignatory = Signatory::where('location', SignatoryLocation::RIGHT)
                ->where('report', Report::ALLOTMENT_RELEASE_REPORT)->first();
            $allotmentClassId = AllotmentClass::find($this->allotmentClassId) ? $this->allotmentClassId : null;

            $batchHTML = '';
            foreach ($responsibilityCenterTypes as $responsibilityCenters) {
                foreach ($responsibilityCenters as $key => $responsibilityCenter) {
                    $dateRange = ['startDate' => $this->startDate, 'endDate' => $this->endDate];

                    $allotmentClasses = ChartOfAccount::withResponsibilityCenter(
                        $responsibilityCenter->id,
                        $allotmentClassId,
                        $dateRange
                    )->whereHas('allotmentReleaseOrderItems')->get()->groupBy('allotment_class_id');

                    $html = view('report.pdf.allotment-release.content', [
                        'responsibilityCenter' => $responsibilityCenter,
                        'allotmentClasses' => $allotmentClasses,
                        'startDate' => $this->startDate,
                        'endDate' => $this->endDate
                    ])->render();

                    $batchHTML .= removeSpacesInHTML($html);
                }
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
            $mergedDocumentHistory->document_type = DocumentHistoryType::ALLOTMENT_RELEASE;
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
        $unprocessedBatch = DocumentHistory::where('document_type', DocumentHistoryType::ALLOTMENT_RELEASE)
            ->where('is_done', false)->max('batch');

        $mergeDocumentHistory = DocumentHistory::where('document_type', DocumentHistoryType::ALLOTMENT_RELEASE)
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
            $html .= view('report.pdf.allotment-release.header', compact('startDate', 'endDate'))->render();
            $html .= $mergeDocumentHistory->html;
            $html .= view('report.pdf.allotment-release.footer', compact('leftSignatory', 'middleSignatory', 'rightSignatory'))->render();
            $pdf = App::make('snappy.pdf.wrapper');
            $pdf->setTimeout(10000);
            $pdf->setOption('lowquality', true);
            $pdf->loadHTML($html);
            $fileName = preg_replace('/\s+/', '_', DocumentHistoryType::ALLOTMENT_RELEASE) . '_Report-Batch-#' . $unprocessedBatch . '.pdf';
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
        $this->alert('success', 'Printable Document Ready', [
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
        $this->reportType = DocumentHistoryType::ALLOTMENT_RELEASE;
        $this->selectedResponsibilityCenterId = request()->selectedResponsibilityCenterId ?? 'all';
        $this->allotmentClassId = request()->allotmentClassId ?? 'all';
        $this->selectedYear = Cookie::has('selected-year') ? (string) Cookie::get('selected-year') : date('Y');
        $this->startDate = $this->selectedYear . '-01-01';
        $this->endDate = $this->selectedYear . '-12-31';
    }

    public function render()
    {
        $selectedResponsibilityCenter = $this->getSelectedResponsibilityCenter();
        $responsibilityCenters = $this->getPaginatedResponsibilityCenters();
        $this->getSelectedResponsibilityCenterText();
        $selectedAllotmentClass = $this->getSelectedAllotmentClass();
        return view('livewire.reports.allotment-release.summary-index', compact('selectedAllotmentClass', 'selectedResponsibilityCenter', 'responsibilityCenters'));
    }
}
