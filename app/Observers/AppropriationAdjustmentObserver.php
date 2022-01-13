<?php

namespace App\Observers;

use App\Enums\AppropriateAdjustmentTransactionState;
use App\Models\AppropriationAdjustment;
use App\Models\AppropriationAdjustmentTransaction;
use Illuminate\Support\Facades\Auth;

class AppropriationAdjustmentObserver
{
    /**
     * Handle the AppropriationAdjustment "created" event.
     *
     * @param  \App\Models\AppropriationAdjustment  $appropriationAdjustment
     * @return void
     */
    public function created(AppropriationAdjustment $appropriationAdjustment)
    {
        $appropriationAdjustmentTransaction = new AppropriationAdjustmentTransaction();
        $appropriationAdjustmentTransaction->user_id = Auth::user()->id;
        $appropriationAdjustmentTransaction->appropriation_adjustment_id = $appropriationAdjustment->id;
        $appropriationAdjustmentTransaction->date_of_entry = $appropriationAdjustment->date_of_entry;
        $appropriationAdjustmentTransaction->amount = $appropriationAdjustment->amount;
        $appropriationAdjustmentTransaction->state = AppropriateAdjustmentTransactionState::ADD();
        $appropriationAdjustmentTransaction->reference = $appropriationAdjustment->reference;
        $appropriationAdjustmentTransaction->save();
    }

    /**
     * Handle the AppropriationAdjustment "updated" event.
     *
     * @param  \App\Models\AppropriationAdjustment  $appropriationAdjustment
     * @return void
     */
    public function updated(AppropriationAdjustment $appropriationAdjustment)
    {
        $appropriationAdjustmentTransaction = new AppropriationAdjustmentTransaction();
        $appropriationAdjustmentTransaction->user_id = Auth::user()->id;
        $appropriationAdjustmentTransaction->appropriation_adjustment_id = $appropriationAdjustment->id;
        $appropriationAdjustmentTransaction->date_of_entry = $appropriationAdjustment->date_of_entry;

        $amount = $appropriationAdjustment->appropriationAdjustmentTransactions()
            ->where('state', AppropriateAdjustmentTransactionState::ADD)
            ->sum('amount');

        $appropriationAdjustmentTransaction->amount = $appropriationAdjustment->amount - $amount;

        $appropriationAdjustmentTransaction->state = AppropriateAdjustmentTransactionState::ADD();
        $appropriationAdjustmentTransaction->reference = $appropriationAdjustment->reference;

        if ($appropriationAdjustmentTransaction->amount != 0) {
            $appropriationAdjustmentTransaction->save();
        }
    }
}
