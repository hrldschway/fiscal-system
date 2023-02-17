<?php

namespace App\Http\Livewire\AppropriationAdjustment;

use App\Enums\AppropriateAdjustmentTransactionState;
use App\Models\AppropriationAdjustment;
use App\Models\ChartOfAccount;
use App\Models\FundAccountItem;
use App\Services\AppropriationAdjustmentService;
use Livewire\Component;

class Form extends Component
{
    public AppropriationAdjustment $appropriationAdjustment;
    public $appropriationAdjustmentId;
    public $appropriationDetails, $totalAppropriation, $totalAppropriationAdjustment;
    public $isButtonEnabled = true;

    public function rules()
    {
        return [
            'appropriationAdjustment.appropriation_source_id' => ['required', 'exists:appropriation_sources,id'],
            'appropriationAdjustment.date_of_entry' => ['required', 'date'],
            'appropriationAdjustment.responsibility_center_id' => ['required', 'exists:responsibility_centers,id', function ($attr, $value, $fail) {
                if (FundAccountItem::where('responsibility_center_id', $value)->doesntExist()) {
                    $fail('Unable to use this responsibility center because is not attached to any fund account.');
                }
            }],
            'appropriationAdjustment.chart_of_account_id' => ['required', 'exists:chart_of_accounts,id'],
            'appropriationAdjustment.amount' => ['required', 'numeric', 'gt:0'],
            'appropriationAdjustment.reference' => ['nullable'],
        ];
    }

    protected $validationAttributes = [
        'appropriationAdjustment.appropriation_source_id' => 'appropriation',
        'appropriationAdjustment.responsibility_center_id' => 'responsibility center',
        'appropriationAdjustment.chart_of_account_id' => 'chart of account',
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function cleanForm()
    {
        $this->reset(['appropriationDetails', 'totalAppropriation']);
    }

    public function getTotalAppropriation()
    {
        $appropriation = AppropriationAdjustment::where('appropriation_source_id', $this->appropriationAdjustment->appropriation_source_id)
            ->where('responsibility_center_id', $this->appropriationAdjustment->responsibility_center_id)
            ->where('chart_of_account_id', $this->appropriationAdjustment->chart_of_account_id)
            ->first();

        return $appropriation->amount ?? 0;
    }

    public function getEmptyAppropriationDetails()
    {
        $this->appropriationDetails = [
            'total_appropriation' => 0,
            'reserved' => 0,
            'net_program' => 0,
            'prior_release' => 0,
            'present_release' => 0,
            'total_release' => 0,
            'balance_appropriation' => 0,
        ];
    }

    public function getAppropriationDetails()
    {
        $chartOfAccount = ChartOfAccount::find($this->appropriationAdjustment->chartOfAccount->id);

        if ($chartOfAccount->appropriationAdjustments->isNotEmpty()) {
            $appropriationAdjustment = $chartOfAccount->appropriationAdjustments()->first();

            $this->appropriationDetails = (new AppropriationAdjustmentService())->status($appropriationAdjustment->id, $chartOfAccount->id, $appropriationAdjustment->responsibilityCenter);
        } else {
            $this->getEmptyAppropriationDetails();
        }
    }

    public function getTotalAppropriationAjustment()
    {
        $this->totalAppropriationAdjustment = AppropriationAdjustment::where('responsibility_center_id', $this->appropriationAdjustment->responsibility_center_id)->sum('amount');
    }

    public function updatedAppropriationAdjustmentAppropriationSourceId()
    {
        $this->cleanForm();
        $this->totalAppropriation = $this->getTotalAppropriation();
    }

    public function updatedAppropriationAdjustmentResponsibilityCenterId()
    {
        $this->cleanForm();
        $this->totalAppropriation = $this->getTotalAppropriation();
        $this->getTotalAppropriationAjustment();
    }

    public function updatedAppropriationAdjustmentChartOfAccountId()
    {
        $this->cleanForm();
        $this->getAppropriationDetails();

        if ($this->appropriationAdjustment->responsibilityCenter->allotmentReleaseOrders->isEmpty()) {
            $this->getEmptyAppropriationDetails();
        }

        $this->totalAppropriation = $this->getTotalAppropriation();
    }

    public function saveAppropriationAdjustment()
    {
        $appropriationAdjustment = AppropriationAdjustment::firstOrNew(
            [
                'appropriation_source_id' => $this->appropriationAdjustment->appropriation_source_id,
                'responsibility_center_id' => $this->appropriationAdjustment->responsibility_center_id,
                'chart_of_account_id' => $this->appropriationAdjustment->chart_of_account_id,
            ],
        );

        $appropriationAdjustment->reference = $this->appropriationAdjustment->reference;
        $appropriationAdjustment->date_of_entry = $this->appropriationAdjustment->date_of_entry;
        $appropriationAdjustment->year = now()->year;

        $amount = $appropriationAdjustment->appropriationAdjustmentTransactions()
            ->where('state', AppropriateAdjustmentTransactionState::ADD)
            ->sum('amount') + $this->appropriationAdjustment->amount;

        $appropriationAdjustment->amount = $amount;
        $appropriationAdjustment->save();
    }

    public function addMore()
    {
        $this->validate();
        if ($this->isButtonEnabled) {
            $this->saveAppropriationAdjustment();
            $this->isButtonEnabled = false;
        }

        session()->flash('status', 'Fund was created!');
        return redirect()->route('appropriationAdjustments.create', [
            'appropriationSourceId' => $this->appropriationAdjustment->appropriation_source_id,
            'responsibilityCenterId' => $this->appropriationAdjustment->responsibility_center_id,
            'chartOfAccountId' => $this->appropriationAdjustment->chart_of_account_id,
        ]);
    }

    public function save()
    {
        $this->validate();
        if ($this->appropriationAdjustmentId) {
            $this->appropriationAdjustment->save();

            session()->flash('status', 'Fund was addded!');
            return redirect()->route('appropriationAdjustments.show', $this->appropriationAdjustment->id);
        }

        if ($this->isButtonEnabled) {
            $this->saveAppropriationAdjustment();
            $this->isButtonEnabled = false;
        }

        session()->flash('status', 'Fund was created!');
        return redirect()->route('appropriationAdjustments.index');
    }

    public function initializeAppropriationAdjustment($appropriationAdjustmentId = null)
    {
        $appropriationAdjustment = AppropriationAdjustment::firstOrNew(['id' => $appropriationAdjustmentId]);
        $appropriationAdjustment->date_of_entry = object_get($appropriationAdjustment, 'date_of_entry', date('Y-m-d'));
        return $appropriationAdjustment;
    }

    public function mount($appropriationAdjustmentId = null)
    {
        $this->appropriationAdjustment = $this->initializeAppropriationAdjustment($appropriationAdjustmentId);
        $this->appropriationAdjustmentId = $appropriationAdjustmentId;

        if ($appropriationAdjustmentId) {
            $this->getAppropriationDetails();
            $this->totalAppropriation = $this->getTotalAppropriation();
        }
        if (request()->appropriationSourceId && request()->responsibilityCenterId && request()->chartOfAccountId) {
            $this->appropriationAdjustment->appropriation_source_id = request()->appropriationSourceId;
            $this->appropriationAdjustment->responsibility_center_id = request()->responsibilityCenterId;
            $this->appropriationAdjustment->chart_of_account_id = request()->chartOfAccountId;

            $this->getAppropriationDetails();
            $this->totalAppropriation = $this->getTotalAppropriation();
            $this->getTotalAppropriationAjustment();
        }
    }

    public function render()
    {
        return view('livewire.appropriation-adjustment.form');
    }
}
