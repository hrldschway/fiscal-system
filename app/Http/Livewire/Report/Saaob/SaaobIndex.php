<?php

namespace App\Http\Livewire\Report\Saaob;

use App\Enums\CardState;
use App\Enums\DocumentHistoryType;
use App\Enums\Report;
use App\Enums\SignatoryLocation;
use App\Models\AllotmentClass;
use App\Models\ChartOfAccount;
use App\Models\DocumentHistory;
use App\Models\ResponsibilityCenter;
use App\Models\ResponsibilityCenterType;
use App\Models\Signatory;
use Illuminate\Support\Arr;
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

    protected function getResponsibilityCenterIdsWithSaaob()
    {
        return ResponsibilityCenter::select('id')->whereExists(function ($query) {
            $dateRange = ['startDate' => $this->startDate, 'endDate' => $this->endDate];
            $isValidDateRange = checkIfValidDate(Arr::get($dateRange, 'startDate')) && checkIfValidDate(Arr::get($dateRange, 'endDate'));

            $query->from('chart_of_accounts')->selectRaw('1')
                ->when(AllotmentClass::where('id', $this->allotmentClassId)->exists(), function ($query) {
                    $query->where('chart_of_accounts.allotment_class_id', $this->allotmentClassId);
                })->where(function ($query) use ($dateRange, $isValidDateRange) {
                    $query->whereExists(function ($query) use ($dateRange, $isValidDateRange) {
                        $query->from('appropriation_adjustments')->selectRaw('1')
                            ->where('appropriation_adjustments.amount', '>', 0)
                            ->whereRaw('`chart_of_accounts`.`id` = `appropriation_adjustments`.`chart_of_account_id`')
                            ->whereRaw('`appropriation_adjustments`.`responsibility_center_id` = `responsibility_centers`.`id`')
                            ->when($isValidDateRange, function ($query) use ($dateRange) {
                                $query->whereBetween('date_of_entry', [$dateRange['startDate'], $dateRange['endDate']]);
                            })->limit(1);
                    })->orWhereExists(function ($query) use ($dateRange, $isValidDateRange) {
                        $query->from('allotment_release_order_items')->selectRaw('1')
                            ->whereRaw('`chart_of_accounts`.`id` = `allotment_release_order_items`.`chart_of_account_id`')
                            ->where('present_release', '>', 0)
                            ->whereExists(function ($query) use ($dateRange, $isValidDateRange) {
                                $query->from('allotment_release_orders')->selectRaw('1')
                                    ->whereRaw('`allotment_release_orders`.`id` = `allotment_release_order_items`.`allotment_release_order_id`')
                                    ->whereRaw('`allotment_release_orders`.`responsibility_center_id` = `responsibility_centers`.`id`')
                                    ->when($isValidDateRange, function ($query) use ($dateRange) {
                                        $query->whereBetween('date_of_issue', [$dateRange['startDate'], $dateRange['endDate']]);
                                    })->limit(1);
                            })->limit(1);
                    })->orWhereExists(function ($query) use ($dateRange, $isValidDateRange) {
                        $query->from('card_items')->selectRaw('1')
                            ->where('card_items.amount', '>', 0)
                            ->whereRaw('`chart_of_accounts`.`id` = `card_items`.`chart_of_account_id`')
                            ->whereExists(function ($query) use ($dateRange, $isValidDateRange) {
                                $query->from('cards')->selectRaw('1')
                                    ->whereRaw('`cards`.`id` = `card_items`.`card_id`')
                                    ->whereIn('state', [CardState::INPROGRESS, CardState::APPROVED])
                                    ->whereRaw('`cards`.`responsibility_center_id` = `responsibility_centers`.`id`')
                                    ->when($isValidDateRange, function ($query) use ($dateRange) {
                                        $query->whereDate('created_at', '>=', $dateRange['startDate'])
                                            ->whereDate('created_at', '<=', $dateRange['endDate']);
                                    })->limit(1);
                            })->limit(1);
                    });
                })->limit(1);
        })->pluck('id');
    }

    protected function getResponsibilityCenterTypes()
    {
        $responsibilityCenterTypes = $this->getResponsibilityCenterQuery()
            ->orderBy('responsibility_centers.code')->get()->groupBy('responsibility_center_type');
        $responsibilityCenterTypes->each(function ($responsibilityCenters, $responsibilityCenterType) {
            $responsibilityCenters->each(function ($responsibilityCenter) {
                $responsibilityCenter['allotmentClasses'] = $responsibilityCenter->getAllotmentClasses(
                    ['startDate' => $this->startDate, 'endDate' => $this->endDate]
                );
                $responsibilityCenter['responsibility_center_appropriation'] = $responsibilityCenter['allotmentClasses']->sum(function ($chartOfAccounts) {
                    return $chartOfAccounts->sum('appropriation');
                });
                $responsibilityCenter['responsibility_center_allotment'] = $responsibilityCenter['allotmentClasses']->sum(function ($chartOfAccounts) {
                    return $chartOfAccounts->sum('allotment');
                });
                $responsibilityCenter['responsibility_center_obligation'] = $responsibilityCenter['allotmentClasses']->sum(function ($chartOfAccounts) {
                    return $chartOfAccounts->sum('obligation');
                });
                $responsibilityCenter['responsibility_center_appropriation_balance'] = $responsibilityCenter['allotmentClasses']->sum(function ($chartOfAccounts) {
                    return $chartOfAccounts->sum('appropriation_balance');
                });
                $responsibilityCenter['responsibility_center_allotment_balance'] = $responsibilityCenter['allotmentClasses']->sum(function ($chartOfAccounts) {
                    return $chartOfAccounts->sum('allotment_balance');
                });
                return $responsibilityCenter;
            });
            $responsibilityCenters->push(
                json_decode(
                    json_encode([
                        'id' => 0,
                        'code' => null,
                        'name' => 'TOTAL ' . $responsibilityCenterType,
                        'appropriation' => $responsibilityCenters->sum('responsibility_center_appropriation'),
                        'allotment' => $responsibilityCenters->sum('responsibility_center_allotment'),
                        'obligation' => $responsibilityCenters->sum('responsibility_center_obligation'),
                        'appropriation_balance' => $responsibilityCenters->sum('responsibility_center_appropriation_balance'),
                        'allotment_balance' => $responsibilityCenters->sum('responsibility_center_allotment_balance')
                    ])
                )
            );
            return $responsibilityCenters;
        });
        return $responsibilityCenterTypes;
    }

    public function updated()
    {
        $this->resetPage();
    }

    public function updatedAllotmentClassId()
    {
        $this->responsibilityCenterIdsWithSaaob = $this->getResponsibilityCenterIdsWithSaaob();
    }

    public function setDateRange($startDate, $endDate)
    {
        $this->startDate = Carbon::parse($startDate)->setTimezone('Asia/Manila')->format('Y-m-d');
        $this->endDate = Carbon::parse($endDate)->setTimezone('Asia/Manila')->format('Y-m-d');
        $this->responsibilityCenterIdsWithSaaob = $this->getResponsibilityCenterIdsWithSaaob();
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
        $responsibilityCenters = ResponsibilityCenter::select('responsibility_centers.id', 'responsibility_centers.code', 'responsibility_centers.title')
            ->selectRaw('responsibility_center_types.id as responsibility_center_type_id')
            ->selectRaw('UPPER(responsibility_center_types.name) as responsibility_center_type')
            ->join('responsibility_center_types', 'responsibility_centers.responsibility_center_type_id', 'responsibility_center_types.id');
        if ($selectedResponsibilityCenterType) {
            $responsibilityCenters = $responsibilityCenters->where('responsibility_centers.responsibility_center_type_id', $selectedResponsibilityCenterType->id);
        }
        if ($selectedResponsibilityCenter) {
            $responsibilityCenters = $responsibilityCenters->where('responsibility_centers.id', $selectedResponsibilityCenter->id);
        }
        return $responsibilityCenters->whereIn('responsibility_centers.id', $this->responsibilityCenterIdsWithSaaob)
            ->orderBy('responsibility_centers.responsibility_center_type_id')->orderBy('responsibility_centers.code');
    }

    public function getPaginatedResponsibilityCenters()
    {
        $responsibilityCenters = $this->getResponsibilityCenterQuery()
            ->orderBy('responsibility_center_type_id')
            ->orderBy('responsibility_centers.code')->paginate(5);
        collect($responsibilityCenters->items())->each(function ($responsibilityCenter) {
            $responsibilityCenter['allotmentClasses'] = $responsibilityCenter->getAllotmentClasses(
                ['startDate' => $this->startDate, 'endDate' => $this->endDate]
            );
            $responsibilityCenter['responsibility_center_appropriation'] = $responsibilityCenter['allotmentClasses']->sum(function ($chartOfAccounts) {
                return $chartOfAccounts->sum('appropriation');
            });
            $responsibilityCenter['responsibility_center_allotment'] = $responsibilityCenter['allotmentClasses']->sum(function ($chartOfAccounts) {
                return $chartOfAccounts->sum('allotment');
            });
            $responsibilityCenter['responsibility_center_obligation'] = $responsibilityCenter['allotmentClasses']->sum(function ($chartOfAccounts) {
                return $chartOfAccounts->sum('obligation');
            });
            $responsibilityCenter['responsibility_center_appropriation_balance'] = $responsibilityCenter['allotmentClasses']->sum(function ($chartOfAccounts) {
                return $chartOfAccounts->sum('appropriation_balance');
            });
            $responsibilityCenter['responsibility_center_allotment_balance'] = $responsibilityCenter['allotmentClasses']->sum(function ($chartOfAccounts) {
                return $chartOfAccounts->sum('allotment_balance');
            });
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
            $mergedDocumentHistory->html = $batchHTML;
            $mergedDocumentHistory->batch = $latestBatch + 1;
            $mergedDocumentHistory->document_type = DocumentHistoryType::SAAOB;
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
            $html .= $mergeDocumentHistory->html;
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
        $this->responsibilityCenterIdsWithSaaob = $this->getResponsibilityCenterIdsWithSaaob();
    }

    public function render()
    {
        $responsibilityCenterType = $this->getResponsibilityCenterType();
        $selectedResponsibilityCenter = $this->getSelectedResponsibilityCenter();
        $responsibilityCenters = $this->getPaginatedResponsibilityCenters();
        $selectedAllotmentClass = $this->getSelectedAllotmentClass();
        $this->getSelectedResponsibilityText();

        return view('livewire.report.saaob.saaob-index',
            compact(
                'selectedAllotmentClass',
                'selectedResponsibilityCenter',
                'responsibilityCenters',
                'responsibilityCenterType',
            )
        );
    }
}
