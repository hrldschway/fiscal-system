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
        $responsibilityCenters = $this->getResponsibilityCenters();

        $leftSignatory = Signatory::where('location', SignatoryLocation::LEFT)
            ->where('report', Report::SAAOB_REPORT)
            ->first();

        $middleSignatory = Signatory::where('location', SignatoryLocation::MIDDLE)
            ->where('report', Report::SAAOB_REPORT)
            ->first();

        $rightSignatory = Signatory::where('location', SignatoryLocation::RIGHT)
            ->where('report', Report::SAAOB_REPORT)
            ->first();

        $latestBatch = DocumentHistory::max('batch') ?? 0;

        foreach ($responsibilityCenters as $responsibilityCenter) {
            $data = collect([
                'responsibilityCenterId' => $responsibilityCenter->id,
                'startDate' => $this->startDate,
                'endDate' => $this->endDate,
                'leftSignatory' => object_get($leftSignatory, 'id'),
                'middleSignatory' => object_get($middleSignatory, 'id'),
                'rightSignatory' => object_get($rightSignatory, 'id', null),
            ])->toJson();

            $documentHistory = new DocumentHistory([
                'batch' => $latestBatch + 1,
                'data' => $data,
                'document_type' => DocumentHistoryType::SAAOB,
            ]);
            $documentHistory->save();
        }
        $this->hasQueuedReport = true;
    }

    public function processPrintableReport()
    {
        if (!$this->checkIfHasQueuedReport()) {
            $this->hasQueuedReport = false;
            return;
        }
        $reportToProcess = DocumentHistory::where('document_type', DocumentHistoryType::SAAOB)
            ->where('is_done', false)->first();

        $reportData = json_decode($reportToProcess->data, true);

        $responsibilityCenters = ResponsibilityCenter::where('id', $reportData['responsibilityCenterId'])->get();
        $startDate = $reportData['startDate'];
        $endDate = $reportData['endDate'];
        $leftSignatory = Signatory::find($reportData['leftSignatory']);
        $middleSignatory = Signatory::find($reportData['middleSignatory']);
        $rightSignatory = Signatory::find($reportData['rightSignatory']);

        $pdf = PDF::loadView('report.pdf.saaob', compact(
            'responsibilityCenters',
            'startDate',
            'endDate',
            'leftSignatory',
            'middleSignatory',
            'rightSignatory',
        ));

        $fileName = 'saaob-for-' . $startDate . '-to-' . $endDate . '.pdf';
        $fileName = DocumentHistoryType::SAAOB . '_Report_#' . $reportToProcess->batch . '_for_dates';
        $fileName .= object_get($responsibilityCenters->first(), 'code', null) . '_dating_from_';
        $fileName .= $startDate . '_to_' . $endDate . '.pdf';
        Storage::put('public/pdf/' . $fileName, $pdf->output());
        $pdf->download($fileName);

        $reportToProcess->file_path = '/storage/pdf/' . $fileName;
        $reportToProcess->is_done = true;
        $reportToProcess->save();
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
        $this->getPrintedReportLatestBatch();
        return view('livewire.report.saaob.saaob-index',
            compact(
                'selectedAllotmentClass',
                'allotmentClasses',
                'selectedResponsibilityCenter',
                'responsibilityCenters',
                'responsibilityCenterType'
            )
        );
    }

    public function mergeDocuments() {
        $documentHistories = DocumentHistory::where('is_done', true)
            ->limit(5)->get();

        $oMerger = PDFMerger::init();

        foreach($documentHistories as $documentHistory) {
            $oMerger->addPDF(public_path() . $documentHistory->file_path, 'all');
        }

        $oMerger->merge();
        Storage::put('public/pdf/' . DocumentHistoryType::SAAOB . '-complete-' . $this->latestBatchId++, $oMerger->output());
    }
}
