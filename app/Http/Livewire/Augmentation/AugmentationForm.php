<?php

namespace App\Http\Livewire\Augmentation;

use App\Enums\AppropriateAdjustmentTransactionState;
use App\Models\AllotmentReleaseOrder;
use App\Models\AllotmentReleaseOrderItem;
use App\Models\AppropriationAdjustment;
use App\Models\AppropriationAdjustmentTransaction;
use App\Models\AppropriationSource;
use App\Models\Augmentation;
use App\Models\ChartOfAccount;
use App\Models\ResponsibilityCenter;
use App\Services\AppropriationAdjustmentService;
use Livewire\Component;

class AugmentationForm extends Component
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
            'augmentation.amount' => ['required', 'numeric', 'gt:0', 'lte:' . $this->allowedAmount],
            'augmentation.date_entry' => ['required', 'date'],
            'augmentation.reference_number' => ['required']
        ];
    }

    public function updated($attribute)
    {
        $this->validateOnly($attribute);
    }

    public function updatedAugmentationSourceResponsibilityCenterId()
    {
        $this->calculateAllowedAmount();
    }

    public function updatedAugmentationSourceChartOfAccountId()
    {
        $this->calculateAllowedAmount();

        $chartOfAccount = ChartOfAccount::find($this->augmentation->source_chart_of_account_id);

        $aroItem = AllotmentReleaseOrderItem::where('chart_of_account_id', $chartOfAccount->id)
            ->whereHas('allotmentReleaseOrder', function ($query) {
                $query->where('responsibility_center_id', $this->augmentation->source_responsibility_center_id);
            })
            ->first();

        $appropriationAdjusment = $aroItem->chartOfAccount->appropriationAdjustments()
            ->where('amount', $aroItem->total_appropriation)->first();

        $this->appropriationDetails = (new AppropriationAdjustmentService())->status($appropriationAdjusment->id, $chartOfAccount->id);
    }

    public function updatedAugmentationDestinationChartOfAccountId()
    {
        $chartOfAccount = ChartOfAccount::find($this->augmentation->destination_chart_of_account_id);

        $aroItem = AllotmentReleaseOrderItem::where('chart_of_account_id', $chartOfAccount->id)
            ->whereHas('allotmentReleaseOrder', function ($query) {
                $query->where('responsibility_center_id', $this->augmentation->destination_responsibility_center_id);
            })
            ->first();

        $appropriationAdjusment = $aroItem->chartOfAccount->appropriationAdjustments()
            ->where('amount', $aroItem->total_appropriation)->first();

        $this->destinationAppropriationDetails = (new AppropriationAdjustmentService())->status($appropriationAdjusment->id, $chartOfAccount->id);
    }

    public function updatedAugmentationAppropriationSourceId()
    {
        $this->calculateAllowedAmount();
    }

    public function calculateAllowedAmount()
    {
        $appropriationAdjusment = AppropriationAdjustment::where('appropriation_source_id', $this->augmentation->appropriation_source_id)
            ->where('chart_of_account_id', $this->augmentation->source_chart_of_account_id)
            ->where('responsibility_center_id', $this->augmentation->source_responsibility_center_id)
            ->first();

        if ($appropriationAdjusment) {
            $addedAmount = AppropriationAdjustmentTransaction::where('state', AppropriateAdjustmentTransactionState::ADD)
                ->where('appropriation_adjustment_id', $appropriationAdjusment->id)->sum('amount');
            $subtractedAmount = AppropriationAdjustmentTransaction::where('state', AppropriateAdjustmentTransactionState::SUBTRACT)
                ->where('appropriation_adjustment_id', $appropriationAdjusment->id)->sum('amount');
            $this->allowedAmount = $addedAmount - $subtractedAmount;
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
            $message = 'The message was created.';
            if ($this->augmentation->id) {
                $message = 'The augmentation was updated.';
            }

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
        return view('livewire.augmentation.augmentation-form');
    }
}
