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
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithPagination;
use Webklex\PDFMerger\Facades\PDFMergerFacade as PDFMerger;
use PDF;

class SaaobIndex extends Component
{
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
    public $printReportErrorMessage;
    public $printReportSuccessMessage;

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

    public function getMergeDocument()
    {
        return DocumentHistory::find($this->mergedDocumentHistoryId);
    }

    public function checkIfHasQueuedReport()
    {
        return DocumentHistory::where('document_type', DocumentHistoryType::SAAOB)
            ->where('is_done', false)->exists();
    }

    public function getPrintedReportLatestBatch()
    {
        $this->latestBatchId = DocumentHistory::where('document_type', DocumentHistoryType::SAAOB)
            ->where('is_done', true)->max('batch');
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

    public function printReport()
    {
        if($this->checkIfHasQueuedReport()) {
            $this->printReportErrorMessage = 'Another batch of printable report is being process. Please try again later.';
            return;
        }
        $this->hasQueuedReport = true;
        $responsibilityCenters = $this->getResponsibilityCenters();
        $latestBatch = DocumentHistory::max('batch') ?? 0;
        $responsibilityCenterTypes = $this->getResponsibilityCenterGroupByResponsibilityCenterType();
        $leftSignatory = Signatory::where('location', SignatoryLocation::LEFT)
            ->where('report', Report::SAAOB_REPORT)->first();
        $middleSignatory = Signatory::where('location', SignatoryLocation::MIDDLE)
            ->where('report', Report::SAAOB_REPORT)->first();
        $rightSignatory = Signatory::where('location', SignatoryLocation::RIGHT)
            ->where('report', Report::SAAOB_REPORT)->first();

        $batchHTML = '';
        foreach($responsibilityCenterTypes as $responsibilityCenters) {
            foreach($responsibilityCenters as $key => $responsibilityCenter) {
                $showResponsibilityCenterType = false;
                if($key === array_key_first($responsibilityCenters->toArray())) {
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

                $batchHTML = removeSpacesInHTML($html);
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
    }

    public function processDocumentPrintableReport()
    {
        if (!$this->checkIfHasQueuedReport()) {
            $this->hasQueuedReport = false;
            return;
        }

        $latestBatch = DocumentHistory::where('is_done', false)->max('batch');

        $mergeDocumentHistory = DocumentHistory::where('document_type', DocumentHistoryType::SAAOB)
            ->where('is_done', false)->where('is_merge_file', true)
            ->where('batch', $latestBatch)
            ->first();

        if ($mergeDocumentHistory) {
            $reportData = json_decode($mergeDocumentHistory->data, true);

            $responsibilityCenters = ResponsibilityCenter::where('id', $reportData['responsibilityCenterId'])->get();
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
            $pdf->loadHTML($html);
            $fileName = DocumentHistoryType::SAAOB . '_Report-Batch-#' . $latestBatch . '.pdf';
            Storage::put('public/pdf/' . $fileName, $pdf->output());

            $mergeDocumentHistory->file_path = '/storage/pdf/' . $fileName;
            $mergeDocumentHistory->is_done = true;
            $mergeDocumentHistory->save();

            $this->hasQueuedReport = false;
            $this->printReportSuccessMessage = 'The printable report for batch #' . $latestBatch . ' has been created.';
            return;
        }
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
        $this->getLatestMergedDocumentHistoryId();
    }

    public function render()
    {
        $responsibilityCenterType = $this->getResponsibilityCenterType();
        $selectedResponsibilityCenter = $this->getSelectedResponsibilityCenter();
        $this->getSelectedResponsibilityText();
        $responsibilityCenters = $this->getPaginatedResponsibilityCenters();
        $selectedAllotmentClass = $this->getSelectedAllotmentClass();
        $allotmentClasses = $selectedResponsibilityCenter
            ? $this->getAllotmentWithChartOfAccounts($selectedResponsibilityCenter)
            : collect();
        $mergedDocumentHistory = $this->getMergeDocument();
        $this->getPrintedReportLatestBatch();

        return view('livewire.report.saaob.saaob-index',
            compact(
                'selectedAllotmentClass',
                'allotmentClasses',
                'selectedResponsibilityCenter',
                'responsibilityCenters',
                'responsibilityCenterType',
                'mergedDocumentHistory'
            )
        );
    }
}
