<?php

namespace App\Http\Livewire\AppropriationAdjustment;

use App\Models\AppropriationAdjustmentTransaction;
use Livewire\Component;
use Livewire\WithPagination;

class Transactions extends Component
{
    use WithPagination;

    public $appropriationAdjustmentId;

    public $search;

    public function mount($appropriationAdjustmentId)
    {
        $this->appropriationAdjustmentId;
    }

    public function render()
    {
        $appropriationAdjustmentTransactions = AppropriationAdjustmentTransaction::where('appropriation_adjustment_id', $this->appropriationAdjustmentId)
            ->latest()->paginate();

        return view('livewire.appropriation-adjustment.transactions', compact('appropriationAdjustmentTransactions'));
    }
}
