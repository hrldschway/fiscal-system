<?php

namespace App\Http\Livewire\Report;

use App\Enums\DocumentHistoryType;
use App\Enums\Report;
use App\Enums\SignatoryLocation;
use App\Models\AllotmentClass;
use App\Models\Augmentation;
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

class Augmentations extends Component
{
    use LivewireAlert;
    use WithPagination;

    protected $queryString = [
        'search' => ['except' => ''],
        'responsibilityCenterId' => ['except' => ''],
        'allotmentClassId' => ['except' => ''],
        'startDate' => ['except' => ''],
        'endDate' => ['except' => '']
    ];

    protected function getListeners()
    {
        return [
            'viewDocument'
        ];
    }

    public $search;

    public $responsibilityCenterId;

    public $responsibilityCenterText;

    public $allotmentClassId;

    public $dateRange;

    public $startDate;

    public $endDate;

    public $selectedYear;

    public $reportType;

    public $isPrintable = false;

    public $hasQueuedReport = false;

    public $createdDocumentId;

    protected function setId($value)
    {
        return $value && is_int(abs($value)) ? $value : 'all';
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

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedResponsibilityCenterId()
    {
        $this->resetPage();
    }

    public function updatedAllotmentClassId()
    {
        $this->resetPage();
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

    public function getAllotmentClass()
    {
        return AllotmentClass::find($this->allotmentClassId);
    }

    public function checkIfPrintable()
    {
        return Augmentation::searchAugmentations($this->search)
            ->when($this->responsibilityCenterId != 'all', function ($query) {
                $query->where('source_responsibility_center_id', $this->responsibilityCenterId);
            })->when($this->allotmentClassId != 'all', function ($query) {
                $query->whereHas('sourceChartOfAccount', function ($query) {
                    $query->where('allotment_class_id', $this->allotmentClassId);
                });
            })->whereBetween('date_entry', [$this->startDate, $this->endDate])
            ->latest()->exists();
    }

    public function getResponsibilityCenters()
    {
        $selectedResponsibilityCenterId = $this->responsibilityCenterId != 'all'
            ? $this->responsibilityCenterId : null;

        $responsibilityCenters = ResponsibilityCenter::query()
            ->whereHas('augmentations');
        if ($selectedResponsibilityCenterId) {
            $responsibilityCenters = $responsibilityCenters
                ->where('id', $selectedResponsibilityCenterId);
        }
        $responsibilityCenters = $responsibilityCenters->get();
        return $responsibilityCenters;
    }

    public function getAugmentationQuery($selectedResponsibilityCenterId = null)
    {
        $allotmentClassId = Augmentation::find($this->allotmentClassId) ? $this->allotmentClassId : null;
        $augmentations = Augmentation::query();
        $augmentations = $augmentations->searchAugmentations($this->search);
        $augmentations = $augmentations->whereHas('sourceChartOfAccount', function ($query) use ($allotmentClassId) {
            $query->orderBy('allotment_class_id');
            if ($allotmentClassId) {
                $query->where('allotment_class_id', $allotmentClassId);
            }
        });
        if ($selectedResponsibilityCenterId) {
            $augmentations = $augmentations->where('source_responsibility_center_id', $selectedResponsibilityCenterId);
        } else {
            $responsibilityCenterIds = $this->getResponsibilityCenters()->pluck('id');
            $augmentations = $augmentations->whereIn('source_responsibility_center_id', $responsibilityCenterIds);
        }
        $augmentations = $augmentations->whereBetween('date_entry', [$this->startDate, $this->endDate])
            ->orderBy('source_responsibility_center_id')->latest();

        return $augmentations;
    }

    public function getPaginatedAugmentations()
    {
        $augmentations = $this->getAugmentationQuery();
        $augmentations = $augmentations->paginate();
        return $augmentations;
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
        return DocumentHistory::where('document_type', DocumentHistoryType::AUGMENTATION)
            ->max('batch') ?? 0;
    }

    public function printReport()
    {
        try {
            $this->checkIfHasRecentlyCreatedDocument();
            $this->checkIfHasQueuedReport();

            $this->hasQueuedReport = true;
            $latestBatch = $this->getDocumentLatestBatch();
            $responsibilityCenters = $this->getResponsibilityCenters();
            $leftSignatory = Signatory::where('location', SignatoryLocation::LEFT)
                ->where('report', Report::ALLOTMENT_RELEASE_REPORT)->first();
            $middleSignatory = Signatory::where('location', SignatoryLocation::MIDDLE)
                ->where('report', Report::ALLOTMENT_RELEASE_REPORT)->first();
            $rightSignatory = Signatory::where('location', SignatoryLocation::RIGHT)
                ->where('report', Report::ALLOTMENT_RELEASE_REPORT)->first();

            $batchHTML = '';
            foreach ($responsibilityCenters as $responsibilityCenter) {
                $chartOfAccountIds = Augmentation::select('source_chart_of_account_id')->distinct()
                    ->where('source_responsibility_center_id', $responsibilityCenter->id)
                    ->pluck('source_chart_of_account_id');

                $allotmentClassIds = ChartOfAccount::select('allotment_class_id')->distinct()
                    ->whereIn('id', $chartOfAccountIds)->get();

                $allotmentClasses = AllotmentClass::whereIn('id', $allotmentClassIds)->get();

                $html = view('report.pdf.augmentation.content', [
                    'responsibilityCenter' => $responsibilityCenter,
                    'allotmentClasses' => $allotmentClasses,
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
            $mergedDocumentHistory->document_type = DocumentHistoryType::AUGMENTATION;
            $mergedDocumentHistory->is_merge_file = true;
            $mergedDocumentHistory->save();

            $this->processDocumentPrintableReport();
        } catch (\Throwable $th) {
            dump($th);
        }
    }

    public function processDocumentPrintableReport()
    {
        $unprocessedBatch = DocumentHistory::where('document_type', DocumentHistoryType::AUGMENTATION)
            ->where('is_done', false)->max('batch');

        $mergeDocumentHistory = DocumentHistory::where('document_type', DocumentHistoryType::AUGMENTATION)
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
            $html .= view('report.pdf.augmentation.header', compact('startDate', 'endDate'))->render();
            $html .= $mergeDocumentHistory->html;
            $html .= view('report.pdf.augmentation.footer', compact('leftSignatory', 'middleSignatory', 'rightSignatory'))->render();
            $pdf = App::make('snappy.pdf.wrapper');
            $pdf->setTimeout(1000);
            $pdf->setOption('lowquality', true);
            $pdf->loadHTML($html);
            $fileName = preg_replace('/\s+/', '_', DocumentHistoryType::AUGMENTATION) . '_Report-Batch-#' . $unprocessedBatch . '.pdf';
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
        $this->selectedYear = Cookie::has('selected-year')
            ? (string) Cookie::get('selected-year') : date('Y');
        $this->startDate = $this->selectedYear . '-01-01';
        $this->endDate = $this->selectedYear . '-12-31';
        $this->responsibilityCenterId = $this->setId(request()->setResponsibilityCenterId);
        $this->allotmentClassId = $this->setId(request()->allotmentClassId);
        $this->reportType = DocumentHistoryType::AUGMENTATION;
    }

    public function render()
    {
        $selectedResponsibilityCenter = $this->getSelectedResponsibilityCenter();
        $selectedAllotmentClass = $this->getAllotmentClass();
        $augmentations = $this->getPaginatedAugmentations();

        $this->isPrintable = $this->checkIfPrintable();
        $this->getSelectedResponsibilityText();

        return view('livewire.report.augmentations', compact(
            'selectedResponsibilityCenter',
            'selectedAllotmentClass',
            'augmentations'
        ));
    }
}
