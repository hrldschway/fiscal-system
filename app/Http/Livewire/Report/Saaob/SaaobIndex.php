<?php

namespace App\Http\Livewire\Report\Saaob;

use App\Enums\AppropriateAdjustmentTransactionState;
use App\Enums\DocumentHistoryType;
use App\Enums\Report;
use App\Enums\SignatoryLocation;
use App\Models\AllotmentClass;
use App\Models\DocumentHistory;
use App\Models\ResponsibilityCenter;
use App\Models\ResponsibilityCenterType;
use App\Models\Signatory;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class SaaobIndex extends Component
{
    use LivewireAlert;
    use WithPagination;

    protected $queryString = [
        'responsibilityCenterTypeId' => ['except' => ''],
        'responsibilityCenterId' => ['except' => ''],
        'allotmentClassId' => ['except' => ''],
        'startDate' => ['except' => ''],
        'endDate' => ['except' => ''],
    ];

    public $responsibilityCenterIdsWithSaaob;
    public $responsibilityCenterTypeId;
    public $responsibilityCenterTypeText;
    public $responsibilityCenterId;
    public $responsibilityCenterText;
    public $allotmentClassId;
    public $allotmentClassText;

    public $dateRange;
    public $startDate;
    public $endDate;
    public $hasQueuedReport = false;
    public $latestBatchId;
    public $selectedYear;
    public $createdDocumentId;
    public $reportType;

    protected function getListeners()
    {
        return [
            'viewDocument',
            'preparePrintableReport',
            'printReport'
        ];
    }

    protected function getResponsibilityCenterTypes()
    {
        $responsibilityCenters = $this->getResponsibilityCenterQuery()->get();
        $responsibilityCenters->each(function ($responsibilityCenter, $responsibilityCenterKey) {
            $responsibilityCenter['allotmentClasses'] = $responsibilityCenter->getAllotmentClasses(
                ['startDate' => $this->startDate, 'endDate' => $this->endDate]
            );
            $allotmentClassTotal = $responsibilityCenter['allotmentClasses']->last();
            $responsibilityCenter['appropriation'] = $allotmentClassTotal->appropriation;
            $responsibilityCenter['allotment'] = $allotmentClassTotal->allotment;
            $responsibilityCenter['obligation'] = $allotmentClassTotal->obligation;
            $responsibilityCenter['appropriation_balance'] = $allotmentClassTotal->appropriation_balance;
            $responsibilityCenter['allotment_balance'] = $allotmentClassTotal->allotment_balance;
            return $responsibilityCenter;
        });

        $grandTotal = [
            'name' => 'GRAND TOTAL',
            'appropriation' => $responsibilityCenters->sum('appropriation'),
            'allotment' => $responsibilityCenters->sum('allotment'),
            'obligation' => $responsibilityCenters->sum('obligation'),
            'appropriation_balance' => $responsibilityCenters->sum('appropriation_balance'),
            'allotment_balance' => $responsibilityCenters->sum('allotment_balance')
        ];

        $responsibilityCenterTypes = $responsibilityCenters->groupBy('responsibility_center_type');
        $responsibilityCenterTypes->each(function ($responsibilityCenters, $responsibilityCenterType) {
            $responsibilityCenters->each(function ($responsibilityCenter) {
                $responsibilityCenter['allotmentClasses'] = $responsibilityCenter->getAllotmentClasses(
                    ['startDate' => $this->startDate, 'endDate' => $this->endDate]
                );
                return $responsibilityCenter;
            });
            $responsibilityCenters->push(
                json_decode(
                    json_encode([
                        'id' => 0,
                        'code' => null,
                        'name' => 'TOTAL ' . $responsibilityCenterType,
                        'appropriation' => $responsibilityCenters->sum('appropriation'),
                        'allotment' => $responsibilityCenters->sum('allotment'),
                        'obligation' => $responsibilityCenters->sum('obligation'),
                        'appropriation_balance' => $responsibilityCenters->sum('appropriation_balance'),
                        'allotment_balance' => $responsibilityCenters->sum('allotment_balance')
                    ])
                )
            );
            return $responsibilityCenters;
        });
        $responsibilityCenterTypes->push(json_decode(json_encode($grandTotal)));
        return $responsibilityCenterTypes;
    }

    public function updated()
    {
        $this->resetPage();
    }

    public function setDateRange($startDate, $endDate)
    {
        $this->startDate = Carbon::parse($startDate)->setTimezone('Asia/Manila')->format('Y-m-d');
        $this->endDate = Carbon::parse($endDate)->setTimezone('Asia/Manila')->format('Y-m-d');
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
        return ResponsibilityCenterType::select('id', 'name')
            ->find($this->responsibilityCenterTypeId);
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

        $responsibilityCenters = ResponsibilityCenter::from('responsibility_centers as rc')->distinct()
            ->select('rc.id', 'rc.responsibility_center_type_id', 'rc.code', 'rc.title')
            ->selectRaw('UPPER(rct.name) as responsibility_center_type')
            ->crossJoin('chart_of_accounts as coa')
            ->join('responsibility_center_types as rct', 'rct.id', 'rc.responsibility_center_type_id')
            ->whereExists(function ($query) {
                $query->from('appropriation_adjustments as aa')
                    ->selectRaw('SUM(IFNULL(aat.amount, 0)) as appropriation')
                    ->leftJoin('appropriation_adjustment_transactions as aat', function ($leftJoin) {
                        $leftJoin->on('aat.appropriation_adjustment_id', 'aa.id')
                            ->where('aat.state', AppropriateAdjustmentTransactionState::ADD);
                    })
                    ->whereRaw('`coa`.`id` = `aa`.`chart_of_account_id`')
                    ->whereRaw('aa.responsibility_center_id = rc.id')
                    ->whereBetween('aa.date_of_entry', [$this->startDate, $this->endDate])
                    ->having('appropriation', '>', 0);
            })
            ->when($selectedResponsibilityCenterType, function ($query) {
                $query->where('rc.responsibility_center_type_id', $this->responsibilityCenterTypeId);
            })
            ->when($selectedResponsibilityCenter, function ($query) {
                $query->where('rc.id', $this->responsibilityCenterId);
            })
            ->groupBy('rc.id', 'rc.responsibility_center_type_id', 'rc.code', 'rc.title', 'rct.name')
            ->orderBy('rc.responsibility_center_type_id')
            ->orderBy('rc.code');
        return $responsibilityCenters;
    }

    public function getPaginatedResponsibilityCenters()
    {
        $responsibilityCenters = $this->getResponsibilityCenterQuery()->paginate(5);
        $responsibilityCenters->each(function ($responsibilityCenter) {
            $responsibilityCenter['allotmentClasses'] = $responsibilityCenter
                ->getAllotmentClasses([$this->startDate, $this->endDate], $this->allotmentClassId);
            return $responsibilityCenter;
        });
        return $responsibilityCenters;
    }

    public function getDocumentLatestBatch()
    {
        return DocumentHistory::where('document_type', DocumentHistoryType::SAAOB)
            ->where('is_done')->max('batch') ?? 0;
    }

    public function getSelectedAllotmentClass()
    {
        $allotmentClass = AllotmentClass::find($this->allotmentClassId);
        $this->allotmentClassText = object_get($allotmentClass, 'class', 'All');
        return $allotmentClass;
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

    public function checkIfCanGeneratePrintableReport()
    {
        if ($this->getResponsibilityCenterQuery()->doesntExist()) {
            return $this->alert('warning', "Empty SAAOB Report", [
                'position' => 'center',
                'timer' => null,
                'toast' => false,
                'text' => 'Please select SAAOB Report to print.',
                'showConfirmButton' => true,
                'onConfirmed' => '',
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

        $hasRecentlyCreatedDocument = DocumentHistory::where('document_type', DocumentHistoryType::SAAOB)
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

            $leftSignatory = Signatory::where('location', SignatoryLocation::LEFT)
                ->where('report', Report::SAAOB_REPORT)->first();
            $middleSignatory = Signatory::where('location', SignatoryLocation::MIDDLE)
                ->where('report', Report::SAAOB_REPORT)->first();
            $rightSignatory = Signatory::where('location', SignatoryLocation::RIGHT)
                ->where('report', Report::SAAOB_REPORT)->first();

            $batchHTML = removeSpacesInHTML(view('report.pdf.saaob.content', [
                'responsibilityCenterTypes' => $this->getResponsibilityCenterTypes(),
            ])->render());

            $data = collect([
                'responsibilityCenterId' => $this->responsibilityCenterId,
                'startDate' => $this->startDate,
                'endDate' => $this->endDate,
                'leftSignatory' => object_get($leftSignatory, 'id'),
                'middleSignatory' => object_get($middleSignatory, 'id'),
                'rightSignatory' => object_get($rightSignatory, 'id'),
            ])->toJson();

            $mergedDocumentHistory = new DocumentHistory();
            $mergedDocumentHistory->data = $data;
            $mergedDocumentHistory->batch = $latestBatch + 1;
            $mergedDocumentHistory->document_type = DocumentHistoryType::SAAOB;
            $mergedDocumentHistory->is_merge_file = true;
            $mergedDocumentHistory->save();

            $this->processDocumentPrintableReport($batchHTML);
        } catch (\Throwable $th) {
            dump($th);
            $this->printErrorMessage();
        }
    }

    public function processDocumentPrintableReport($batchHTML)
    {
        $unprocessedBatch = DocumentHistory::where('is_done', false)
            ->where('document_type', DocumentHistoryType::SAAOB)->max('batch');

        $mergeDocumentHistory = DocumentHistory::where('document_type', DocumentHistoryType::SAAOB)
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
            $html .= view('report.pdf.saaob.header', compact('startDate', 'endDate'))->render();
            $html .= $batchHTML;
            $html .= view('report.pdf.saaob.footer', compact('leftSignatory', 'middleSignatory', 'rightSignatory'))->render();
            $pdf = App::make('snappy.pdf.wrapper');
            $pdf->setTimeout(10000);
            $pdf->setOption('lowquality', true)
                ->setOption('footer-center', 'Page [page] of [toPage]')
                ->setOption('footer-font-size', 7);
            $pdf->loadHTML($html);
            $fileName = DocumentHistoryType::SAAOB . '_Report-Batch-#' . $unprocessedBatch . '.pdf';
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
        $this->selectedYear = getSelectedYear();
        $this->startDate = $this->selectedYear . '-01-01';
        $this->endDate = $this->selectedYear . '-12-31';
        $this->responsibilityCenterTypeId = request()->responsibilityCenterTypeId ?? 'all';
        $this->responsibilityCenterId = request()->responsibilityCenterId ?? 'all';
        $this->allotmentClassId = request()->allotmentClassId ?? 'all';
        $this->hasQueuedReport = false;
        $this->reportType = DocumentHistoryType::SAAOB;
    }

    public function render()
    {
        $responsibilityCenterType = $this->getResponsibilityCenterType();
        $selectedResponsibilityCenter = $this->getSelectedResponsibilityCenter();
        $responsibilityCenters = $this->getPaginatedResponsibilityCenters();
        $selectedAllotmentClass = $this->getSelectedAllotmentClass();
        $this->getSelectedResponsibilityText();

        return view('livewire.report.saaob.saaob-index', compact(
            'selectedAllotmentClass',
            'selectedResponsibilityCenter',
            'responsibilityCenters',
            'responsibilityCenterType',
        ));
    }
}
