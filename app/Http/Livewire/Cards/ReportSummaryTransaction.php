<?php

namespace App\Http\Livewire\Cards;

use App\Enums\CardState;
use App\Enums\DocumentHistoryType;
use App\Enums\Report;
use App\Enums\SignatoryLocation;
use App\Models\Card;
use App\Models\Creditor;
use App\Models\DocumentHistory;
use App\Models\Employee;
use App\Models\Signatory;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class ReportSummaryTransaction extends Component
{
    use LivewireAlert;
    use WithPagination;

    protected $queryString = [
        'search' => ['except' => ''],
        'paymentStatus' => ['except' => '']
    ];

    public $dateRange, $selectedYear, $startDate, $endDate;
    public $reportType, $search, $paymentStatus, $isPrintable;
    public $hasQueuedReport;

    protected function getListeners()
    {
        return [
            'viewDocument',
            'preparePrintableReport',
            'printReport'
        ];
    }

    protected function setPaymentStatus()
    {
        return request()->paymentStatus == 'unpaid' || request()->paymentStatus == 'paid'
            ? request()->paymentStatus : 'all';
    }

    protected function getCardQuery()
    {
        $cards = Card::whereBetween('created_at', [$this->startDate, $this->endDate]);

        switch ($this->paymentStatus) {
            case 'all':
                $cards = $cards->whereIn('cards.state', [CardState::APPROVED, CardState::INPROGRESS]);
                break;
            case 'paid':
                $cards = $cards->whereHas('modeOfPayment')
                    ->whereIn('cards.state', [CardState::APPROVED, CardState::INPROGRESS]);
                break;
            case 'unpaid':
                $cards = $cards->whereDoesntHave('modeOfPayment')
                    ->whereIn('cards.state', [CardState::APPROVED, CardState::INPROGRESS]);
                break;
            case CardState::CANCELED:
                $cards = $cards->where('cards.state', CardState::CANCELED);
        }

        if ($this->search) {
            $cards = $cards->where(function ($query) {
                $query->whereHasMorph('payeeable', [Creditor::class, Employee::class], function ($query, $type) {
                    if ($type == Creditor::class) {
                        $query->where('name', 'LIKE', '%' . $this->search . '%');
                    }
                    if ($type == Employee::class) {
                        $query->where('first_name', 'LIKE', '%' . $this->search . '%')
                            ->orWhere('middle_name', 'LIKE', '%' . $this->search . '%')
                            ->orWhere('last_name', 'LIKE', '%' . $this->search . '%');
                    }
                })->orWhere('obligation_number', 'LIKE', '%' . $this->search . '%')
                    ->orWhere('remarks', 'LIKE', '%' . $this->search . '%')
                    ->orWhere('amount', 'LIKE', '%' . $this->search . '%')
                    ->orWhereHas('voucher', function ($query) {
                        $query->where('reference_number', 'LIKE', '%' . $this->search . '%');
                    });
            });
        }

        return $cards;
    }

    protected function checkIfHasCard()
    {
        return $this->getCardQuery()->exists();
    }

    protected function getCards()
    {
        return $this->getCardQuery()->get();
    }

    protected function getPaginatedCards()
    {
        return $this->getCardQuery()->paginate();
    }

    protected function getTotalAmount()
    {
        return Card::selectRaw('SUM(amount) as amount')
            ->whereDate('created_at', '>=', $this->startDate)
            ->whereDate('created_at', '<=', $this->endDate)
            ->whereIn('cards.state', [CardState::APPROVED, CardState::INPROGRESS])
            ->sum('amount');
    }

    protected function getTotalPaid()
    {
        return Card::selectRaw('SUM(amount) as amount')
            ->whereHas('modeOfPayment')
            ->whereDate('created_at', '>=', $this->startDate)
            ->whereDate('created_at', '<=', $this->endDate)
            ->whereIn('cards.state', [CardState::APPROVED, CardState::INPROGRESS])
            ->sum('amount');
    }

    protected function getTotalUnpaid()
    {
        return Card::selectRaw('SUM(amount) as amount')
            ->whereDoesntHave('modeOfPayment')
            ->whereDate('created_at', '>=', $this->startDate)
            ->whereDate('created_at', '<=', $this->endDate)
            ->whereIn('cards.state', [CardState::APPROVED, CardState::INPROGRESS])
            ->sum('amount');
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

    public function getDocumentLatestBatch()
    {
        return DocumentHistory::where('document_type', DocumentHistoryType::TRANSACTION)
            ->max('batch') ?? 0;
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

        $hasRecentlyCreatedDocument = DocumentHistory::where('document_type', DocumentHistoryType::TRANSACTION)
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

    public function printReport()
    {
        try {
            $this->hasQueuedReport = true;
            $latestBatch = $this->getDocumentLatestBatch();
            $cards = $this->getCards();
            $startDate = $this->startDate;
            $endDate = $this->endDate;
            $leftSignatory = Signatory::where('location', SignatoryLocation::LEFT)
                ->where('report', Report::SUMMARY_OF_TRANSACTIONS_REPORT)->first();
            $middleSignatory = Signatory::where('location', SignatoryLocation::MIDDLE)
                ->where('report', Report::SUMMARY_OF_TRANSACTIONS_REPORT)->first();
            $rightSignatory = Signatory::where('location', SignatoryLocation::RIGHT)
                ->where('report', Report::SUMMARY_OF_TRANSACTIONS_REPORT)->first();


            $html = view('report.pdf.summary-transaction', compact(
                'cards',
                'startDate',
                'endDate',
                'leftSignatory',
                'middleSignatory',
                'rightSignatory',
            ))->render();
            $batchHTML = removeSpacesInHTML($html);
            $data = collect([
                'startDate' => $this->startDate,
                'endDate' => $this->endDate,
                'leftSignatory' => object_get($leftSignatory, 'id'),
                'middleSignatory' => object_get($middleSignatory, 'id'),
                'rightSignatory' => object_get($rightSignatory, 'id'),
            ]);

            $mergedDocumentHistory = new DocumentHistory();
            $mergedDocumentHistory->data = $data;
            $mergedDocumentHistory->html = $batchHTML;
            $mergedDocumentHistory->batch = $latestBatch + 1;
            $mergedDocumentHistory->document_type = DocumentHistoryType::TRANSACTION;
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
        $mergeDocumentHistory = DocumentHistory::where('document_type', DocumentHistoryType::TRANSACTION)
            ->where('is_done', false)->where('is_merge_file', true)
            ->where('batch', $unprocessedBatch)
            ->first();

        if ($mergeDocumentHistory) {
            $pdf = App::make('snappy.pdf.wrapper');
            $pdf->setTimeout(10000);
            $pdf->setOption('lowquality', true);
            $pdf->loadHTML($mergeDocumentHistory->html);
            $fileName = DocumentHistoryType::TRANSACTION . '_Report-Batch-#' . $unprocessedBatch . '.pdf';
            Storage::put('public/pdf/' . $fileName, $pdf->output());

            $mergeDocumentHistory->file_path = '/storage/pdf/' . $fileName;
            $mergeDocumentHistory->is_done = true;
            $mergeDocumentHistory->save();

            $this->createdDocumentId = $mergeDocumentHistory->id;
            $this->hasQueuedReport = false;
            $this->printSuccessMessage();
        }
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
        $this->paymentStatus = $this->setPaymentStatus();
        $this->reportType = DocumentHistoryType::TRANSACTION;
        $this->isPrintable = false;
        $this->hasQueuedReport = false;
    }

    public function render()
    {
        $cards = $this->getPaginatedCards();
        $totalAmount = $this->getTotalAmount();
        $totalPaid = $this->getTotalPaid();
        $totalUnpaid = $this->getTotalUnpaid();
        $this->isPrintable = $this->checkIfHasCard();

        return view('livewire.cards.report-summary-transaction', compact('cards', 'totalPaid', 'totalUnpaid', 'totalAmount'));
    }
}
