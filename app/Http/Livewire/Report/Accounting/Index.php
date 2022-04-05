<?php

namespace App\Http\Livewire\Report\Accounting;

use App\Enums\AroState;
use App\Enums\CardState;
use App\Enums\Department;
use App\Enums\DocumentHistoryType;
use App\Enums\Report;
use App\Enums\SignatoryLocation;
use App\Models\Card;
use App\Models\DocumentHistory;
use App\Models\FundAccount;
use App\Models\Signatory;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use LivewireAlert;
    use WithPagination;

    protected $queryString = [
        'search' => ['except' => ''],
        'selectedFundAccount' => ['except' => ''],
        'selectedState' => [''],
        'startDate' => ['except' => ''],
        'endDate' => ['except' => '']
    ];

    public $dateRange, $startDate, $endDate, $selectedYear;

    public $search, $selectedFundAccount, $selectedState, $isPrintable;

    public $hasQueuedReport, $reportType, $fundAccountText, $cardStates;

    protected function getListeners()
    {
        return [
            'viewDocument',
            'preparePrintableReport',
            'printReport'
        ];
    }

    protected function getCardQuery()
    {
        $cards = Card::whereHas('boards', function ($query) {
            $query->where('department', Department::ACCOUNTING);
        })->whereNotNull('accounting_received_date');

        if ($this->search) {
            $cards = $cards->where(function ($query) {
                $query->where('obligation_number', 'LIKE', '%' . $this->search . '%')
                    ->orWhereHas('voucher', function ($query) {
                        $query->where('reference_number', 'LIKE', '%' . $this->search . '%');
                    });
            });
        }

        if (checkIfValidDate($this->startDate) && checkIfValidDate($this->endDate)) {
            $cards = $cards->whereBetween('created_at', [$this->startDate, $this->endDate]);
        }

        if (FundAccount::where('id', $this->selectedFundAccount)->exists()) {
            $cards = $cards->whereHas('cardItems', function ($query) {
                $query->whereHas('chartOfAccount', function ($query) {
                    $query->whereHas('allotmentReleaseOrderItems', function ($query) {
                        $query->where('state', AroState::APPROVED)
                            ->whereHas('allotmentReleaseOrder', function ($query) {
                                $query->where('fund_account_id', $this->selectedFundAccount);
                            });
                    });
                });
            });
        }

        $selectedState = $this->selectedState != 'all' ? $this->selectedState : null;
        if ($selectedState) {
            $cards = $cards->where('state', $this->selectedState);
        }
        return $cards;
    }

    protected function getPaginatedCards()
    {
        return $this->getCardQuery()->paginate();
    }

    protected function checkIfIsPrintable()
    {
        $this->isPrintable = $this->getCardQuery()->exists();
    }

    protected function getFundAccountText()
    {
        $fundAccount = FundAccount::find($this->selectedFundAccount);
        $this->fundAccountText = $fundAccount
            ? $fundAccount->code . ' (' . $fundAccount->name . ')' : 'All';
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

    public function updatedSelectedState()
    {
        $this->resetPage();
    }

    public function updatedSelectedFundAccount()
    {
        $this->resetPage();
        $this->getFundAccountText();
    }

    public function getDocumentLatestBatch()
    {
        return DocumentHistory::where('document_type', DocumentHistoryType::ACCOUNTING)
            ->where('is_done', true)->max('batch') ?? 0;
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

        $hasRecentlyCreatedDocument = DocumentHistory::where('document_type', DocumentHistoryType::ACCOUNTING)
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
            $cards = $this->getCardQuery()->get();
            $startDate = $this->startDate;
            $endDate = $this->endDate;
            $leftSignatory = Signatory::where('location', SignatoryLocation::LEFT)
                ->where('report', Report::ACCOUNTING_REPORT)->first();
            $middleSignatory = Signatory::where('location', SignatoryLocation::MIDDLE)
                ->where('report', Report::ACCOUNTING_REPORT)->first();
            $rightSignatory = Signatory::where('location', SignatoryLocation::RIGHT)
                ->where('report', Report::ACCOUNTING_REPORT)->first();

            if (checkIfValidDate($startDate) && checkIfValidDate($endDate)) {
                $batchHTML = view('report.pdf.accounting-report', compact(
                    'cards',
                    'startDate',
                    'endDate',
                    'leftSignatory',
                    'middleSignatory',
                    'rightSignatory',
                ));

                $data = collect([
                    'startDate' => $startDate,
                    'endDate' => $endDate,
                    'leftSignatory' => object_get($leftSignatory, 'id'),
                    'middleSignatory' => object_get($middleSignatory, 'id'),
                    'rightSignatory' => object_get($rightSignatory, 'id'),
                ])->toJson();

                $mergedDocumentHistory = new DocumentHistory();
                $mergedDocumentHistory->data = $data;
                $mergedDocumentHistory->html = $batchHTML;
                $mergedDocumentHistory->batch = $latestBatch + 1;
                $mergedDocumentHistory->document_type = DocumentHistoryType::ACCOUNTING;
                $mergedDocumentHistory->is_merge_file = true;
                $mergedDocumentHistory->save();

                $this->processDocumentPrintableReport();
            }
        } catch (\Throwable $th) {
            dump($th);
            $this->printErrorMessage();
        }
    }

    public function processDocumentPrintableReport()
    {
        $unprocessedBatch = DocumentHistory::where('is_done', false)
            ->where('document_type', DocumentHistoryType::ACCOUNTING)->max('batch');

        $mergeDocumentHistory = DocumentHistory::where('document_type', DocumentHistoryType::ACCOUNTING)
            ->where('is_done', false)->where('is_merge_file', true)
            ->where('batch', $unprocessedBatch)
            ->first();

        if ($mergeDocumentHistory) {
            $pdf = App::make('snappy.pdf.wrapper');
            $pdf->setTimeout(10000);
            $pdf->setOption('lowquality', true);
            $pdf->loadHTML($mergeDocumentHistory->html);
            $fileName = DocumentHistoryType::ACCOUNTING . '_Report-Batch-#' . $unprocessedBatch . '.pdf';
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
        $this->cardStates = CardState::getValues();
        $this->selectedYear = getSelectedYear();
        $this->startDate = $this->selectedYear . '-01-01';
        $this->endDate = $this->selectedYear . '-12-31';
        $this->reportType = DocumentHistoryType::ACCOUNTING;
        $this->selectedState = request()->selectedState ?? 'all';
        $this->selectedFundAccount = request()->selectedState ?? 'all';
        $this->hasQueuedReport = false;
        $this->getFundAccountText();
    }

    public function render()
    {
        $cards = $this->getPaginatedCards();
        $this->checkIfIsPrintable();
        return view('livewire.report.accounting.index', compact('cards'));
    }
}
