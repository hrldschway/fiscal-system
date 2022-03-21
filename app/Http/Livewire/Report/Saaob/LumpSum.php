<?php

namespace App\Http\Livewire\Report\Saaob;

use App\Enums\DocumentHistoryType;
use App\Enums\Report;
use App\Enums\SignatoryLocation;
use App\Models\ChartOfAccount;
use App\Models\DocumentHistory;
use App\Models\ResponsibilityCenter;
use App\Models\ResponsibilityCenterType;
use App\Models\SaaobReport;
use App\Models\Signatory;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithPagination;

class LumpSum extends Component
{
    use WithPagination;

    public $responsibilityCenterTypeId;
    public $responsibilityCenterTypeText;
    public $latestBatchId;
    public $hasQueuedReport = false;

    protected $queryString = [
        'responsibilityCenterTypeId' => ['except' => '']
    ];

    public static function getAllotmentClasses(ResponsibilityCenter $responsibilityCenter)
    {
        DB::select('CALL prepareSaaobCoaSP(?, ?)', [$responsibilityCenter->id, getSelectedYear()]);
        $chartOfAccountIds = SaaobReport::pluck('chart_of_account_id');
        return ChartOfAccount::whereIn('id', $chartOfAccountIds)->get()->groupBy('allotment_class_id');
    }

    public function getResponsibilityCenterType()
    {
        return ResponsibilityCenterType::find($this->responsibilityCenterTypeId);
    }

    public function getResponsibilityCenterTypeQuery()
    {
        $responsibilityCenterTypes = ResponsibilityCenterType::query();
        if ($this->responsibilityCenterTypeId && $this->responsibilityCenterTypeId != 'all') {
            $responsibilityCenterTypes = $responsibilityCenterTypes->where('id', $this->responsibilityCenterTypeId);
        }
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

    public function checkIfHasRecentlyCreatedDocument()
    {
        return DocumentHistory::where('document_type', DocumentHistoryType::SAAOB_LUMP_SUM)
            ->whereDate('created_at', Carbon::today())->exists();
    }

    public function getPrintedReportLatestBatch()
    {
        return DocumentHistory::where('document_type', DocumentHistoryType::SAAOB_LUMP_SUM)
            ->where('is_done', true)->max('batch') ?? 0;
    }

    public function printReport()
    {
        try {
            if ($this->hasQueuedReport && $this->checkIfHasRecentlyCreatedDocument()) {
                $this->printErrorMessage();
            }

            $this->hasQueuedReport = true;
            $this->getPrintedReportLatestBatch();
            $latestBatch = $this->latestBatchId;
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

            $batchHTML = '';
            foreach ($responsibilityCenterTypes as $responsibilityCenterType) {
                $html = view('report.pdf.saaob-lump-sum.content', [
                    'responsibilityCenterType' => $responsibilityCenterType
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
            // $this->printErrorMessage();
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

            $html = '';
            $html .= view('report.pdf.saaob-lump-sum.header')->render();
            $html .= $unprocessedDocument->html;
            $html .= view('report.pdf.saaob-lump-sum.footer', compact('leftSignatory', 'middleSignatory', 'rightSignatory'))->render();
            $pdf = App::make('snappy.pdf.wrapper');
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

    public function mount()
    {
        $selectedResponsibilityCenterType = $this->getResponsibilityCenterType();
        $this->responsibilityCenterTypeId = object_get($selectedResponsibilityCenterType, 'id', 'all');
        $this->responsibilityCenterTypeText = object_get($selectedResponsibilityCenterType, 'name', 'All');
    }

    public function render()
    {
        $responsibilityCenterTypes = $this->getPaginatedResponsibilityCenterTypes();
        return view('livewire.report.saaob.lump-sum', compact('responsibilityCenterTypes'));
    }
}
