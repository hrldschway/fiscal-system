<?php

namespace App\Http\Livewire\Cards;

use App\Enums\CardState;
use App\Enums\DocumentHistoryType;
use App\Models\AllotmentClass;
use App\Models\Card;
use App\Models\CardItem;
use App\Models\ChartOfAccount;
use App\Models\Creditor;
use App\Models\DocumentHistory;
use App\Models\Employee;
use App\Models\ResponsibilityCenter;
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
        'selectedCardState' => ['except' => ''],
        'responsibilityCenter' => ['except' => ''],
        'allotmentClass' => ['except' => ''],
        'chartOfAccount' => ['except' => ''],
        'sort'
    ];

    public $hasPrintableResponsibilityCenter = false;

    public $search;

    public $selectedCardState = 'all';

    public $sort = null;

    public $responsibilityCenter, $responsibilityCenterText;
    public $allotmentClass = 'all';

    public $chartOfAccount = 'all';

    public $reportType, $hasQueuedReport, $dateRange, $startDate, $endDate, $selectedYear;

    protected function getListeners()
    {
        return [
            'viewDocument',
            'preparePrintableReport',
            'printReport'
        ];
    }

    protected function checkIfPrintable()
    {
        $this->hasPrintableResponsibilityCenter = $this->getCardQuery()->exists();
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

    public function updated()
    {
        $this->resetPage();
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedResponsibilityCenter($value)
    {
        $responsibilityCenter = ResponsibilityCenter::find($value);
        $this->responsibilityCenterText = object_get($responsibilityCenter, 'full_title', 'All');
    }

    public function updateCardState($cardState)
    {
        $this->selectedCardState = $cardState;
        $this->resetPage();
    }

    public function updateSort($sort)
    {
        $this->sort = $sort;
        $this->resetPage();
    }

    protected function getResponsibilityCenterWithCards()
    {
        return ResponsibilityCenter::whereHas('cards')
            ->when(ResponsibilityCenter::where('id', $this->responsibilityCenter)->exists(), function ($query) {
                $query->where('id', $this->responsibilityCenter);
            })->get();
    }

    protected function getCardQuery()
    {
        $dateRange = checkIfValidDate($this->startDate) && checkIfValidDate($this->endDate)
            ? ['startDate' => $this->startDate, 'endDate' => $this->endDate] : [];

        $cards = Card::query();

        if ($this->search) {
            $cards = $cards->whereHasMorph('payeeable', [Creditor::class, Employee::class], function ($query, $type) {
                if ($type == Creditor::class) {
                    $query->where('name', 'LIKE', '%' . $this->search . '%')
                        ->orWhere('obligation_number', 'LIKE', '%' . $this->search . '%');
                }

                if ($type == Employee::class) {
                    $query->where('first_name', 'LIKE', '%' . $this->search . '%')
                        ->orWhere('last_name', 'LIKE', '%' . $this->search . '%')
                        ->orWhere('middle_name', 'LIKE', '%' . $this->search . '%')
                        ->orWhere('obligation_number', 'LIKE', '%' . $this->search . '%');
                }
            });
        }

        if (ResponsibilityCenter::where('id', $this->responsibilityCenter)->exists()) {
            $cards = $cards->where('responsibility_center_id', $this->responsibilityCenter);
        }

        if (AllotmentClass::where('id', $this->allotmentClass)->exists()) {
            $cards = $cards->whereHas('cardItems', function ($query) {
                $query->whereHas('chartOfAccount', function ($query) {
                    $query->where('allotment_class_id', $this->allotmentClass);
                });
            });
        }

        if (ChartOfAccount::where('id', $this->chartOfAccount)->exists()) {
            $cards = $cards->whereHas('cardItems', function ($query) {
                $query->whereHas('chartOfAccount', function ($query) {
                    $query->where('chart_of_account_id', $this->chartOfAccount);
                });
            });
        }

        if (in_array($this->selectedCardState, CardState::getValues())) {
            $cards = $cards->where('state', $this->selectedCardState);
        }

        if (in_array($this->sort, ['desc', 'asc'])) {
            $cards = $cards->orderBy('created_at', $this->sort);
        }

        if (!empty($dateRange) && $dateRange['startDate'] && $dateRange['endDate']) {
            $cards = $cards->whereDate('created_at', '>=', $dateRange['startDate'])
                ->whereDate('created_at', '<=', $dateRange['endDate']);
        }

        return $cards;
    }

    protected function getPaginatedCards()
    {
        $cards = $this->getCardQuery()->paginate();
        $cards->each(function ($card) {
            $card['chart_of_accounts'] = CardItem::select('chart_of_accounts.name', 'card_items.amount')->where('card_id', $card->id)
                ->join('chart_of_accounts', 'chart_of_accounts.id', 'card_items.chart_of_account_id')->get();
            return $card;
        });
        return $cards;
    }

    protected function getCardTotalAmount()
    {
        $cards = $this->getCardQuery();
        return $cards->selectRaw('sum(amount) as amount')->sum('amount');
    }

    protected function getInProgressCardTotalAmount()
    {
        $cards = $this->getCardQuery();
        return $cards->selectRaw('sum(amount) as amount')
            ->where('state', CardState::INPROGRESS)->sum('amount');
    }

    protected function getSuspendedCardTotalAmount()
    {
        $cards = $this->getCardQuery();
        return $cards->selectRaw('sum(amount) as amount')
            ->where('state', CardState::SUSPENDED)->sum('amount');
    }

    protected function getApprovedTotalAmount()
    {
        $cards = $this->getCardQuery();
        return $cards->selectRaw('sum(amount) as amount')
            ->where('state', CardState::APPROVED)->sum('amount');
    }

    public function getCardAmount(Card $card)
    {
        $cardItems = $card->cardItems()->selectRaw('SUM(amount) as amount');
        if (AllotmentClass::find($this->allotmentClass)) {
            $cardItems = $cardItems->whereHas('chartOfAccount', function ($query) {
                $query->select('id', 'allotment_class_id')
                    ->where('allotment_class_id', $this->allotmentClass);
            });
        }

        if (ChartOfAccount::find($this->chartOfAccount)) {
            $cardItems = $cardItems->whereHas('chartOfAccount', function ($query) {
                $query->select('id')->where('chart_of_account_id', $this->chartOfAccount);
            });
        }
        return $cardItems->sum('amount');
    }

    public function getDocumentLatestBatch()
    {
        return DocumentHistory::where('document_type', DocumentHistoryType::OBLIGATION)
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

        $hasRecentlyCreatedDocument = DocumentHistory::where('document_type', DocumentHistoryType::OBLIGATION)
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

    public function printReport()
    {
        try {
            $this->hasQueuedReport = true;
            $latestBatch = $this->getDocumentLatestBatch();

            $data = collect([
                'startDate' => $this->startDate,
                'endDate' => $this->endDate,
            ])->toJson();

            $batchHTML = '';
            foreach ($this->getResponsibilityCenterWithCards() as $key => $responsibilityCenter) {
                $showDivider = true;
                if ($key === array_key_first($this->getResponsibilityCenterWithCards()->toArray())) {
                    $showDivider = false;
                }
                $cardItems = CardItem::select('chart_of_account_id')
                    ->whereHas('card', function ($query) use ($responsibilityCenter) {
                        $query->where('responsibility_center_id', $responsibilityCenter->id);
                    })->distinct()->pluck('chart_of_account_id');
                $allotmentClasses = ChartOfAccount::whereIn('id', $cardItems)
                    ->when(AllotmentClass::where('id', $this->allotmentClass)->exists(), function ($query) {
                        $query->where('allotment_class_id', $this->allotmentClass);
                    })
                    ->when(ChartOfAccount::where('id', $this->chartOfAccount)->exists(), function ($query) {
                        $query->where('id', $this->chartOfAccount);
                    })
                    ->get()->groupBy('allotment_class_id');

                $html = view('report.pdf.obligation.content', [
                    'startDate' => $this->startDate,
                    'endDate' => $this->endDate,
                    'allotmentClasses' => $allotmentClasses,
                    'responsibilityCenter' => $responsibilityCenter,
                    'showDivider' => $showDivider
                ])->render();
                $batchHTML .= removeSpacesInHTML($html);
            }

            $mergedDocumentHistory = new DocumentHistory();
            $mergedDocumentHistory->data = $data;
            $mergedDocumentHistory->html = $batchHTML;
            $mergedDocumentHistory->batch = $latestBatch + 1;
            $mergedDocumentHistory->document_type = DocumentHistoryType::OBLIGATION;
            $mergedDocumentHistory->is_merge_file = true;
            $mergedDocumentHistory->save();

            $this->processDocumentPrintableReport();
        } catch (\Throwable $th) {
            $this->printErrorMessage();
        }
    }

    public function processDocumentPrintableReport()
    {
        $unprocessedBatch = DocumentHistory::where('is_done', false)
            ->where('document_type', DocumentHistoryType::OBLIGATION)->max('batch');

        $mergeDocumentHistory = DocumentHistory::where('document_type', DocumentHistoryType::OBLIGATION)
            ->where('is_done', false)->where('is_merge_file', true)
            ->where('batch', $unprocessedBatch)
            ->first();

        if ($mergeDocumentHistory) {
            $reportData = json_decode($mergeDocumentHistory->data, true);

            $startDate = $reportData['startDate'];
            $endDate = $reportData['endDate'];

            $html = '';
            $html .= view('report.pdf.obligation.header', compact('startDate', 'endDate'))->render();
            $html .= $mergeDocumentHistory->html;
            $html .= view('report.pdf.obligation.footer')->render();
            $pdf = App::make('snappy.pdf.wrapper');
            $pdf->setTimeout(10000);
            $pdf->setOption('lowquality', true);
            $pdf->loadHTML($html);
            $fileName = DocumentHistoryType::OBLIGATION . '_Report-Batch-#' . $unprocessedBatch . '.pdf';
            Storage::put('public/pdf/' . $fileName, $pdf->output());

            $mergeDocumentHistory->file_path = '/storage/pdf/' . $fileName;
            $mergeDocumentHistory->is_done = true;
            $mergeDocumentHistory->save();

            $this->createdDocumentId = $mergeDocumentHistory->id;
            $this->hasQueuedReport = false;
            $this->printSuccessMessage();
        }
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

    public function mount($selectedCardState = 'all')
    {
        $this->selectedYear = getSelectedYear();
        $this->startDate = $this->selectedYear . '-01-01';
        $this->endDate = $this->selectedYear . '-12-31';
        $this->selectedCardState = $selectedCardState;

        $responsibilityCenter = ResponsibilityCenter::find(request()->responsibilityCenter);
        $this->responsibilityCenter = object_get($responsibilityCenter, 'id', 'all');
        $this->responsibilityCenterText = object_get($responsibilityCenter, 'full_title', 'All');
        $this->hasQueuedReport = false;
        $this->reportType = DocumentHistoryType::OBLIGATION;
    }

    public function render()
    {
        $cards = $this->getPaginatedCards();
        $totalAmount = $this->getCardTotalAmount();
        $inProgressTotalAmount = $this->getInProgressCardTotalAmount();
        $suspendedTotalAmount = $this->getSuspendedCardTotalAmount();
        $approvedTotalAmount = $this->getApprovedTotalAmount();
        $cardStates = CardState::getValues();
        $allotmentClasses = AllotmentClass::whereHas('chartOfAccounts')->get();
        $this->checkIfPrintable();

        return view('livewire.cards.index', compact(
            'cards',
            'totalAmount',
            'inProgressTotalAmount',
            'suspendedTotalAmount',
            'approvedTotalAmount',
            'allotmentClasses'
        ));
    }
}
