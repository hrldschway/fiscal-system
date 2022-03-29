<?php

namespace App\Http\Livewire\Report;

use App\Enums\DocumentHistoryType;
use App\Enums\Report;
use App\Enums\SignatoryLocation;
use App\Models\AppropriationSource;
use App\Models\DocumentHistory;
use App\Models\Signatory;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class AppropriationSources extends Component
{
    use LivewireAlert;
    use WithPagination;

    public $dateRange, $startDate, $endDate, $selectedYear;
    public $appropriationSourceId, $appropriationSourceTitle, $hasAppropriationSource;
    public $search, $hasQueuedReport, $createdDocumentId;

    protected $queryString = [
        'search' => ['except' => ''],
        'appropriationSourceId' => ['except' => ''],
        'startDate' => ['except' => ''],
        'endDate' => ['except' => ''],
    ];

    protected function getListeners()
    {
        return [
            'viewDocument',
            'forceGenerateReport'
        ];
    }

    protected function updatedAppropriationSourceId($value)
    {
        $appropriationSource = AppropriationSource::find($value);
        $this->appropriationSourceTitle = object_get($appropriationSource, 'title', 'All');
    }

    protected function setDateRange()
    {
        $this->dispatchBrowserEvent('set-date-range');
    }

    protected function getAppropriationSourcesQuery()
    {
        $appropriationSources = AppropriationSource::query();
        if ($this->search) {
            $appropriationSources = $appropriationSources->where('title', 'LIKE', '%' . $this->search . '%');
        }
        if ((checkIfValidDate($this->startDate) && checkIfValidDate($this->endDate))) {
            $appropriationSources = $appropriationSources->whereHas('appropriationAdjustments', function ($query) {
                $query->whereBetween('date_of_entry', [$this->startDate, $this->endDate]);
            });
        }
        if(AppropriationSource::find($this->appropriationSourceId)) {
            $appropriationSources = $appropriationSources->where('id', $this->appropriationSourceId);
        }
        $appropriationSources = $appropriationSources->latest();
        return $appropriationSources;
    }

    protected function checkIfHasAppropriationSource()
    {
        $this->hasAppropriationSource = $this->getAppropriationSourcesQuery()->exists();
    }

    protected function getPaginatedAppropriationSources()
    {
        $appropriationSources = $this->getAppropriationSourcesQuery();
        return $appropriationSources->paginate();
    }

    protected function getAppropriationSources()
    {
        return $this->getAppropriationSourcesQuery()->get();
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

    public function getDocumentLatestBatch()
    {
        return DocumentHistory::where('document_type', DocumentHistoryType::APPROPRIATION_SOURCE)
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
                $hasRecentlyCreatedDocument = DocumentHistory::where('document_type', DocumentHistoryType::APPROPRIATION_SOURCE)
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
            $appropriationSources = $this->getAppropriationSources();
            $leftSignatory = Signatory::where('location', SignatoryLocation::LEFT)
                ->where('report', Report::APPROPRIATION_SOURCE_REPORT)->first();
            $middleSignatory = Signatory::where('location', SignatoryLocation::MIDDLE)
                ->where('report', Report::APPROPRIATION_SOURCE_REPORT)->first();
            $rightSignatory = Signatory::where('location', SignatoryLocation::RIGHT)
                ->where('report', Report::APPROPRIATION_SOURCE_REPORT)->first();
            $startDate = $this->startDate;
            $endDate = $this->endDate;

            $html = view('report.pdf.appropriation-source', compact(
                'appropriationSources',
                'startDate',
                'endDate',
                'leftSignatory',
                'middleSignatory',
                'rightSignatory'
            ))->render();
            $batchHTML = removeSpacesInHTML($html);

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
            $mergedDocumentHistory->document_type = DocumentHistoryType::APPROPRIATION_SOURCE;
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
        $unprocessedBatch = DocumentHistory::where('document_type', DocumentHistoryType::APPROPRIATION_SOURCE)
            ->where('is_done', false)->max('batch');

        $mergeDocumentHistory = DocumentHistory::where('document_type', DocumentHistoryType::APPROPRIATION_SOURCE)
            ->where('is_done', false)->where('is_merge_file', true)
            ->where('batch', $unprocessedBatch)->first();

        if ($mergeDocumentHistory) {
            $pdf = App::make('snappy.pdf.wrapper');
            $pdf->setTimeout(1000);
            $pdf->setOption('lowquality', true);
            $pdf->loadHTML($mergeDocumentHistory->html);
            $fileName = preg_replace('/\s+/', '_', DocumentHistoryType::APPROPRIATION_SOURCE) . '_Report-Batch-#' . $unprocessedBatch . '.pdf';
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
        $appropriationSource = AppropriationSource::find(request()->appropriationSourceId);
        $this->appropriationSourceId = object_get($appropriationSource, 'id', 'all');
        $this->appropriationSourceTitle = object_get($appropriationSource, 'title', 'All');
        $this->selectedYear = getSelectedYear();
        $this->startDate = $this->selectedYear . '-01-01';
        $this->endDate = $this->selectedYear . '-12-31';
        $this->reportType = DocumentHistoryType::APPROPRIATION_SOURCE;
    }

    public function render()
    {
        $this->checkIfHasAppropriationSource();
        $appropriationSources = $this->getPaginatedAppropriationSources();
        return view('livewire.report.appropriation-sources', compact('appropriationSources'));
    }
}
