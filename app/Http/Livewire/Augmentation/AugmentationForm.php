<?php

namespace App\Http\Livewire\Augmentation;

use App\Enums\AppropriateAdjustmentTransactionState;
use App\Models\AllotmentReleaseOrderItem;
use App\Models\AppropriationAdjustment;
use App\Models\AppropriationAdjustmentTransaction;
use App\Models\Augmentation;
use App\Models\ChartOfAccount;
use App\Scopes\YearRecordScope;
use App\Services\AppropriationAdjustmentService;
use App\Traits\AllotmentReleaseOrders\AllotmentReleaseOrderItemable;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class AugmentationForm extends Component
{
    use AllotmentReleaseOrderItemable;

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

    public function getChartOfAccount($chartOfAccountId)
    {
        return ChartOfAccount::find($chartOfAccountId);
    }

    public function getEmptyAppropriationDetails()
    {
        return [
            'total_appropriation' => 0,
            'reserved' => 0,
            'net_program' => 0,
            'prior_release' => 0,
            'present_release' => 0,
            'total_release' => 0,
            'balance_appropriation' => 0,
        ];
    }

    public function updatedAugmentationSourceResponsibilityCenterId()
    {
        $this->reset(['appropriationDetails', 'allowedAmount']);

        $this->calculateAllowedAmount();
    }

    public function updatedAugmentationSourceChartOfAccountId()
    {
        $this->calculateAllowedAmount();
        $this->appropriationDetails = $this->getEmptyAppropriationDetails();

        $chartOfAccount = $this->getChartOfAccount($this->augmentation->source_chart_of_account_id);

        if ($chartOfAccount->appropriationAdjustments->isNotEmpty() && $this->augmentation->sourceResponsibilityCenter) {
            $appropriationAdjustment = $chartOfAccount->appropriationAdjustments()->first();

            $this->appropriationDetails = (new AppropriationAdjustmentService())->status($appropriationAdjustment->id, $chartOfAccount->id, $this->augmentation->sourceResponsibilityCenter);
        }
    }

    public function updatedAugmentationDestinationResponsibilityCenterId()
    {
        $this->reset('destinationAppropriationDetails');
    }

    public function updatedAugmentationDestinationChartOfAccountId()
    {
        $this->destinationAppropriationDetails = $this->getEmptyAppropriationDetails();

        $chartOfAccount = $this->getChartOfAccount($this->augmentation->destination_chart_of_account_id);

        if ($chartOfAccount->appropriationAdjustments->isNotEmpty() && $this->augmentation->destinationResponsibilityCenter) {
            $appropriationAdjustment = $chartOfAccount->appropriationAdjustments()->first();

            $this->destinationAppropriationDetails = (new AppropriationAdjustmentService())->status($appropriationAdjustment->id, $chartOfAccount->id, $this->augmentation->destinationResponsibilityCenter);
        }
    }

    public function updatedAugmentationAppropriationSourceId()
    {
        $this->reset('allowedAmount');

        $this->calculateAllowedAmount();
    }

    public function calculateAllowedAmount()
    {
        if ($appropriationAdjusment = AppropriationAdjustment::where('appropriation_source_id', $this->augmentation->appropriation_source_id)
            ->where('chart_of_account_id', $this->augmentation->source_chart_of_account_id)
            ->where('responsibility_center_id', $this->augmentation->source_responsibility_center_id)
            ->first()
        ) {
            $this->allowedAmount = (float) AppropriationAdjustmentTransaction::selectRaw(
                'SUM(CASE WHEN state = ? THEN amount ELSE -amount END) AS difference',
                [AppropriateAdjustmentTransactionState::ADD]
            )
                ->whereIn('state', [AppropriateAdjustmentTransactionState::ADD, AppropriateAdjustmentTransactionState::SUBTRACT])
                ->where('appropriation_adjustment_id', $appropriationAdjusment->id)
                ->pluck('difference')
                ->first();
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

            try {
                DB::beginTransaction();
                $this->augmentation->year = now()->year;
                $this->augmentation->save();
                if ($allotmentReleaseOrderItem = AllotmentReleaseOrderItem::withoutGlobalScope(YearRecordScope::class)
                    ->join('allotment_release_orders', 'allotment_release_orders.id', 'allotment_release_order_items.allotment_release_order_id')
                    ->where('allotment_release_orders.year', $this->augmentation->year)
                    ->where('allotment_release_orders.responsibility_center_id', $this->augmentation->source_responsibility_center_id)
                    ->where('allotment_release_order_items.chart_of_account_id', $this->augmentation->source_chart_of_account_id)
                    ->orderByDesc('allotment_release_orders.created_at')
                    ->first()
                ) {
                    $this->updateAroItemAmounts($allotmentReleaseOrderItem);
                }
                DB::commit();
            } catch (\Exception $e) {
                DB::rollBack();
            } catch (\Throwable $th) {
                DB::rollBack();
            }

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
