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
use App\Models\SaaobReport;
use App\Models\Signatory;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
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

    protected $queryString = [
        'page' => ['except' => ''],
        'responsibilityCenterTypeId' => ['except' => ''],
        'fundAccountId' => ['except' => '']
    ];

    protected function getListeners()
    {
        return [
            'viewDocument'
        ];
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

    public static function getAllotmentClasses(ResponsibilityCenter $responsibilityCenter)
    {
        DB::select('CALL prepareSaaobCoaSP(?, ?)', [$responsibilityCenter->id, getSelectedYear()]);
        $chartOfAccountIds = SaaobReport::pluck('chart_of_account_id');
        return ChartOfAccount::whereIn('id', $chartOfAccountIds)->get()->groupBy('allotment_class_id');
    }

    public function getAllotmentClassesWithChartOfAccounts(ResponsibilityCenter $responsibilityCenter)
    {
        $allotmentClasses = ChartOfAccount::withResponsibilityCenter(
            $responsibilityCenter->id,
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
        $responsibilityCenterTypes = ResponsibilityCenterType::query();
        if ($this->responsibilityCenterTypeId && $this->responsibilityCenterTypeId != 'all') {
            $responsibilityCenterTypes = $responsibilityCenterTypes->where('id', $this->responsibilityCenterTypeId);
        }
        if ($this->getSelectedFundAccount()) {
            $fundAccountResponsibilityCenterIds = $this->getFundAccountResponsibilityCenterIds();
            $responsibilityCenterTypeIds = ResponsibilityCenter::select('responsibility_center_type_id')
                ->whereIn('id', $fundAccountResponsibilityCenterIds)->pluck('responsibility_center_type_id');
            $responsibilityCenterTypes = $responsibilityCenterTypes->whereIn('id', $responsibilityCenterTypeIds);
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
                    'fundAccountResponsibilityCenterIds' => $fundAccountResponsibilityCenterIds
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

            $html = '';
            $html .= view('report.pdf.saaob-lump-sum.header')->render();
            $html .= $unprocessedDocument->html;
            $html .= view('report.pdf.saaob-lump-sum.footer', compact('leftSignatory', 'middleSignatory', 'rightSignatory'))->render();
            $pdf = App::make('snappy.pdf.wrapper');
            $pdf->setTimeout(10000);
            $pdf->setOption('lowquality', true);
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
        $selectedResponsibilityCenterType = $this->getResponsibilityCenterType();
        $this->reportType = DocumentHistoryType::SAAOB_LUMP_SUM;
        $this->responsibilityCenterTypeId = object_get($selectedResponsibilityCenterType, 'id', 'all');
        $this->responsibilityCenterTypeText = object_get($selectedResponsibilityCenterType, 'name', 'All');
        $this->fundAccountId = request()->fundAccountId ?? 'All';
        $this->fundAccountText = object_get($this->getSelectedFundAccount(), 'full_title', 'All');
    }

    public function render()
    {
        $responsibilityCenterTypes = $this->getPaginatedResponsibilityCenterTypes();
        $fundAccountResponsibilityCenterIds = $this->getFundAccountResponsibilityCenterIds();
        $selectedResponsibilityCenterType = $this->getResponsibilityCenterType();
        $selectedFundAccount = $this->getSelectedFundAccount();
        return view('livewire.report.saaob.lump-sum', compact(
            'responsibilityCenterTypes', 'fundAccountResponsibilityCenterIds',
            'selectedResponsibilityCenterType', 'selectedFundAccount'
        ));
    }
}
