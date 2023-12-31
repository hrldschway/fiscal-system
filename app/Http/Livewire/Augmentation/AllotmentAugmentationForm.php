<?php

namespace App\Http\Livewire\Augmentation;

use App\Enums\AroState;
use App\Enums\CardState;
use App\Models\AllotmentReleaseOrderItem;
use App\Models\Augmentation;
use App\Models\CardItem;
use App\Models\ChartOfAccount;
use App\Services\AppropriationAdjustmentService;
use Illuminate\Support\Facades\DB;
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
    }

    public function updatedAugmentationSourceChartOfAccountId()
    {
        $this->appropriationDetails = $this->getEmptyAppropriationDetails();
        $this->dispatchBrowserEvent('reset-allotment-release-order-item');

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

    public function calculateAllowedAmount()
    {
        $totalReleaseAmount = (float) AllotmentReleaseOrderItem::selectRaw('SUM(allotment_release_order_items.present_release) AS total_present_release')
            ->join('allotment_release_orders', 'allotment_release_orders.id', 'allotment_release_order_items.allotment_release_order_id')
            ->where('allotment_release_orders.year', getSelectedYear())
            ->where('allotment_release_orders.responsibility_center_id', $this->augmentation->source_responsibility_center_id)
            ->where('allotment_release_order_items.chart_of_account_id', $this->augmentation->source_chart_of_account_id)
            ->where('allotment_release_order_items.state', AroState::APPROVED)
            ->where('allotment_release_order_items.present_release', '>', 0)
            ->pluck('total_present_release')
            ->first();

        $totalObligationAmount = (float) CardItem::selectRaw('COALESCE(SUM(card_items.amount), 0) as total_obligation')
            ->where('card_items.chart_of_account_id', $this->augmentation->source_chart_of_account_id)
            ->whereExists(function ($query) {
                $query->from('cards')
                    ->whereIn('state', [CardState::INPROGRESS, CardState::APPROVED])
                    ->whereRaw('`cards`.`id` = `card_items`.`card_id`')
                    ->where('cards.responsibility_center_id', $this->id)
                    ->where('cards.year', getSelectedYear());
            })
            ->pluck('total_obligation')
            ->first();

        $this->allowedAmount = bcsub($totalReleaseAmount, $totalObligationAmount, 2);
    }

    public function allocateAugmentationAmountToAro()
    {
        $augmentationAmount = (float) $this->augmentation->amount;
        $allotmentReleaseOrderItems = AllotmentReleaseOrderItem::select('allotment_release_order_items.*')
            ->join('allotment_release_orders', 'allotment_release_orders.id', 'allotment_release_order_items.allotment_release_order_id')
            ->where('allotment_release_orders.year', getSelectedYear())
            ->where('allotment_release_orders.responsibility_center_id', $this->augmentation->source_responsibility_center_id)
            ->where('allotment_release_order_items.chart_of_account_id', $this->augmentation->source_chart_of_account_id)
            ->where('allotment_release_order_items.state', AroState::APPROVED)
            ->where('allotment_release_order_items.present_release', '>', 0)
            ->get();

        foreach ($allotmentReleaseOrderItems as $allotmentReleaseOrderItem) {
            if ($allotmentReleaseOrderItem->present_release >= $augmentationAmount) {
                $updatedAllotmentReleaseOrderItemAmount = $allotmentReleaseOrderItem->present_release - $augmentationAmount;
                $allocatedAugmentationAmount = $augmentationAmount;
                $augmentationAmount = 0;
            } else {
                $updatedAllotmentReleaseOrderItemAmount = 0;
                $allocatedAugmentationAmount = $allotmentReleaseOrderItem->present_release;
                $augmentationAmount -= $allotmentReleaseOrderItem->present_release;
            }

            if ($allocatedAugmentationAmount) {
                $this->augmentation->allotmentReleaseOrderItems()->attach($allotmentReleaseOrderItem->id, ['amount' => $allocatedAugmentationAmount]);
            }

            $allotmentReleaseOrderItem->prior_release = (float) AllotmentReleaseOrderItem::selectRaw('SUM(allotment_release_order_items.present_release) AS prior_release')
                ->join('allotment_release_orders as aro', 'aro.id', 'allotment_release_order_items.allotment_release_order_id')
                ->where(
                    'aro.responsibility_center_id',
                    $allotmentReleaseOrderItem->allotmentReleaseOrder()
                        ->select('responsibility_center_id')
                        ->pluck('responsibility_center_id')->first()
                )
                ->where('aro.year', getSelectedYear())
                ->where('allotment_release_order_items.chart_of_account_id', $allotmentReleaseOrderItem->chart_of_account_id)
                ->where('allotment_release_order_items.state', AroState::APPROVED)
                ->where('allotment_release_order_items.id', '<', $allotmentReleaseOrderItem->id)
                ->pluck('prior_release')
                ->first();
            $allotmentReleaseOrderItem->present_release = $updatedAllotmentReleaseOrderItemAmount;
            $allotmentReleaseOrderItem->total_release = bcadd($allotmentReleaseOrderItem->prior_release, $allotmentReleaseOrderItem->present_release, 2);
            $allotmentReleaseOrderItem->balance_appropriation = bcsub(
                bcadd($allotmentReleaseOrderItem->total_appropriation, $allotmentReleaseOrderItem->reserved, 2),
                $allotmentReleaseOrderItem->total_release,
                2
            );

            $allotmentReleaseOrderItem->save();

            if ($augmentationAmount === 0) {
                continue;
            }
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
            try {
                DB::beginTransaction();
                $message = 'The augmentation was created.';
                if ($this->augmentation->id) {
                    $message = 'The augmentation was updated.';
                }
                $this->augmentation->year = now()->year;
                $this->augmentation->save();

                $this->allocateAugmentationAmountToAro();

                DB::commit();
                session()->flash('status', $message);
                return redirect()->route('augmentations.index');
            } catch (\Throwable $th) {
                DB::rollBack();
                throw ($th);
            }
        }
    }

    public function mount($augmentationId = null)
    {
        $this->augmentation = Augmentation::firstOrNew(['id' => $augmentationId]);
        $this->augmentation->date_entry = $this->augmentation->date_entry ? $this->augmentation->date_entry : date('Y-m-d');
    }

    public function render()
    {
        $this->calculateAllowedAmount();
        return view('livewire.augmentation.allotment-augmentation-form');
    }
}
