<?php

namespace App\Http\Livewire\Augmentation;

use App\Enums\AllotmentReleaseOrderItemTransactionState;
use App\Enums\AppropriateAdjustmentTransactionState;
use App\Models\AllotmentReleaseOrderItem;
use App\Models\AllotmentReleaseOrderItemTransaction;
use App\Models\AppropriationAdjustment;
use App\Models\AppropriationAdjustmentTransaction;
use App\Models\Augmentation;
use App\Models\ChartOfAccount;
use App\Services\AppropriationAdjustmentService;
use Livewire\Component;

class AllotmentAugmentationForm extends Component
{
    public Augmentation $augmentation;

    public $sourceResponsibilityCenterId;

    public $sourceFunctionProgramProjectId;

    public $sourceChartOfAccountId;

    public $destinationResponsibilityCenterId;

    public $destinationFunctionProgramProjectId;

    public $destinationChartOfAccountId;

    public $allowedAmount = 0;

    public $isInvalid = false;

    public $appropriationDetails, $destinationAppropriationDetails;

    protected function rules()
    {
        return [
            'augmentation.source_responsibility_center_id' => ['required', 'exists:responsibility_centers,id'],
            'augmentation.source_chart_of_account_id' => ['required', 'exists:chart_of_accounts,id'],
            'augmentation.destination_responsibility_center_id' => ['required', 'exists:responsibility_centers,id'],
            'augmentation.destination_chart_of_account_id' => ['required', 'exists:chart_of_accounts,id'],
            'augmentation.appropriation_source_id' => ['required', 'exists:appropriation_sources,id'],
            'augmentation.allotment_release_order_item_id' => ['required', 'exists:allotment_release_order_items,id'],
            'augmentation.amount' => ['required', 'numeric', 'gt:0', 'lte:' . $this->allowedAmount],
            'augmentation.date_entry' => ['required', 'date'],
            'augmentation.reference_number' => ['required']
        ];
    }

    public function updated($attribute)
    {
        $this->validateOnly($attribute);
    }

    public function getChartOfAccount($chartOfAccountId)
    {
        return ChartOfAccount::find($chartOfAccountId);
    }

    public function updatedAugmentationSourceResponsibilityCenterId()
    {
        $this->reset(['appropriationDetails', 'allowedAmount']);
        $this->calculateAllowedAmount();
    }

    public function updatedAugmentationSourceChartOfAccountId()
    {
        $this->calculateAllowedAmount();
        $this->dispatchBrowserEvent('reset-allotment-release-order-item');

        $chartOfAccount = $this->getChartOfAccount($this->augmentation->source_chart_of_account_id);

        if ($chartOfAccount->appropriationAdjustments->isNotEmpty()) {
            $appropriationAdjustment = $chartOfAccount->appropriationAdjustments()->first();
            $this->appropriationDetails = (new AppropriationAdjustmentService())->status($appropriationAdjustment->id, $chartOfAccount->id, $appropriationAdjustment->responsibilityCenter);
        } else {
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
    }

    public function updatedAugmentationDestinationResponsibilityCenterId()
    {
        $this->reset('destinationAppropriationDetails');
    }

    public function updatedAugmentationDestinationChartOfAccountId()
    {
        $chartOfAccount = $this->getChartOfAccount($this->augmentation->destination_chart_of_account_id);

        if ($chartOfAccount->appropriationAdjustments->isNotEmpty()) {
            $appropriationAdjustment = $chartOfAccount->appropriationAdjustments()->first();

            $this->destinationAppropriationDetails = (new AppropriationAdjustmentService())->status($appropriationAdjustment->id, $chartOfAccount->id, $appropriationAdjustment->responsibilityCenter);
        } else {
            $this->destinationAppropriationDetails = [
                'total_appropriation' => 0,
                'reserved' => 0,
                'net_program' => 0,
                'prior_release' => 0,
                'present_release' => 0,
                'total_release' => 0,
                'balance_appropriation' => 0,
            ];
        }
    }

    public function updatedAugmentationAllotmentReleaseOrderItemId()
    {
        $this->allowedAmount = 0;
        $this->calculateAllowedAmount();
    }

    public function calculateAllowedAmount()
    {
        $this->allowedAmount = 0;
        $allotmentReleaseOrderItem = AllotmentReleaseOrderItem::find($this->augmentation->allotment_release_order_item_id);
        if ($allotmentReleaseOrderItem) {
            $addedTransaction = AllotmentReleaseOrderItemTransaction::where('allotment_release_order_item_id', $allotmentReleaseOrderItem->id)
                ->where('state', AllotmentReleaseOrderItemTransactionState::ADD)->sum('amount');
            $deductedTransaction = AllotmentReleaseOrderItemTransaction::where('allotment_release_order_item_id', $allotmentReleaseOrderItem->id)
                ->where('state', AllotmentReleaseOrderItemTransactionState::SUBTRACT)->sum('amount');
            $this->allowedAmount = $addedTransaction - $deductedTransaction;
        }
    }

    public function save()
    {
        $isResponsibilityCenterNotEmpty = ($this->augmentation->source_responsibility_center_id && $this->augmentation->destination_responsibility_center_id);
        $isChartOfAccountNotEmpty = ($this->augmentation->source_chart_of_account_id && $this->augmentation->destination_chart_of_account_id);
        $isResponsibilityCenterEqual = ($this->augmentation->source_responsibility_center_id === $this->augmentation->destination_responsibility_center_id);
        $isChartOfAccountEqual = ($this->augmentation->source_chart_of_account_id === $this->augmentation->destination_chart_of_account_id);

        $this->validate();

        if (($isResponsibilityCenterNotEmpty && $isResponsibilityCenterEqual) && ($isChartOfAccountNotEmpty && $isChartOfAccountEqual)) {
            $this->isInvalid = true;
        } else {
            $message = 'The augmentation was created.';
            if ($this->augmentation->id) {
                $message = 'The augmentation was updated.';
            }
            $this->augmentation->year = now()->year;
            $this->augmentation->save();

            session()->flash('status', $message);
            return redirect()->route('augmentations.index');
        }
    }

    public function mount($augmentationId = null)
    {
        $this->augmentation = Augmentation::firstOrNew(['id' => $augmentationId]);
        $this->augmentation->date_entry = $this->augmentation->date_entry ? $this->augmentation->date_entry : date('Y-m-d');
    }

    public function render()
    {
        return view('livewire.augmentation.allotment-augmentation-form');
    }
}
