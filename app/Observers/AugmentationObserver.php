<?php

namespace App\Observers;

use App\Enums\AllotmentReleaseOrderItemTransactionState;
use App\Enums\AppropriateAdjustmentTransactionState;
use App\Models\AllotmentReleaseOrderItem;
use App\Models\AllotmentReleaseOrderItemTransaction;
use App\Models\AppropriationAdjustment;
use App\Models\AppropriationAdjustmentTransaction;
use App\Models\Augmentation;

class AugmentationObserver
{
    /**
     * Handle the Augmentation "created" event.
     *
     * @param  \App\Models\Augmentation  $augmentation
     * @return void
     */
    public function created(Augmentation $augmentation)
    {
        if ($augmentation->appropriation_source_id && $augmentation->allotment_release_order_item_id) {
            $allotmentReleaseOrderItem = AllotmentReleaseOrderItem::find($augmentation->allotment_release_order_item_id);
            $allotmentReleaseOrderItem->present_release -= $augmentation->amount;
            $allotmentReleaseOrderItem->saveQuietly();

            $allotmentReleaseOrderItemTransaction = new AllotmentReleaseOrderItemTransaction([
                'allotment_release_order_item_id' => $allotmentReleaseOrderItem->id,
                'user_id' => auth()->user()->id,
                'amount' => $augmentation->amount,
                'state' => AllotmentReleaseOrderItemTransactionState::SUBTRACT,
            ]);

            $allotmentReleaseOrderItemTransaction->save();
        } else {
            $sourceAppropriationAdjustment = AppropriationAdjustment::where('appropriation_source_id', $augmentation->appropriation_source_id)
                ->where('chart_of_account_id', $augmentation->source_chart_of_account_id)
                ->where('responsibility_center_id', $augmentation->source_responsibility_center_id)
                ->first();
            $sourceAppropriationAdjustment->amount -= $augmentation->amount;
            $sourceAppropriationAdjustment->saveQuietly();

            $sourceAppropriationAdjustmentTransaction = new AppropriationAdjustmentTransaction([
                'user_id' => auth()->user()->id,
                'appropriation_adjustment_id' => $sourceAppropriationAdjustment->id,
                'augmentation_id' => $augmentation->id,
                'date_of_entry' => $augmentation->date_entry,
                'amount' => $augmentation->amount,
                'state' => AppropriateAdjustmentTransactionState::SUBTRACT
            ]);
            $sourceAppropriationAdjustmentTransaction->save();
        }

        $destinationAppropriationAdjustment = AppropriationAdjustment::firstOrNew([
            'appropriation_source_id' => $augmentation->appropriation_source_id,
            'chart_of_account_id' => $augmentation->destination_chart_of_account_id,
            'responsibility_center_id' => $augmentation->destination_responsibility_center_id,
            'year' => date('Y', strtotime($augmentation->date_entry))
        ]);
        $destinationAppropriationAdjustment->date_of_entry = $destinationAppropriationAdjustment->date_of_entry ?? $augmentation->date_entry;
        $destinationAppropriationAdjustment->amount += $augmentation->amount;
        $destinationAppropriationAdjustment->saveQuietly();

        $destinationAppropriationAdjustmentTransaction = new AppropriationAdjustmentTransaction([
            'user_id' => auth()->user()->id,
            'appropriation_adjustment_id' => $destinationAppropriationAdjustment->id,
            'augmentation_id' => $augmentation->id,
            'date_of_entry' => $destinationAppropriationAdjustment->date_of_entry,
            'amount' => $augmentation->amount,
            'state' => AppropriateAdjustmentTransactionState::ADD
        ]);
        $destinationAppropriationAdjustmentTransaction->save();
    }

    /**
     * Handle the Augmentation "updated" event.
     *
     * @param  \App\Models\Augmentation  $augmentation
     * @return void
     */
    public function updated(Augmentation $augmentation)
    {
        //
    }

    /**
     * Handle the Augmentation "deleted" event.
     *
     * @param  \App\Models\Augmentation  $augmentation
     * @return void
     */
    public function deleted(Augmentation $augmentation)
    {
        //
    }

    /**
     * Handle the Augmentation "restored" event.
     *
     * @param  \App\Models\Augmentation  $augmentation
     * @return void
     */
    public function restored(Augmentation $augmentation)
    {
        //
    }

    /**
     * Handle the Augmentation "force deleted" event.
     *
     * @param  \App\Models\Augmentation  $augmentation
     * @return void
     */
    public function forceDeleted(Augmentation $augmentation)
    {
        //
    }
}
