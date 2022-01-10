<?php

namespace App\Http\Livewire\AppropriationAdjustment\Add;

use App\Enums\AppropriateAdjustmentTransactionState;
use App\Models\AppropriationAdjustment;
use App\Models\ChartOfAccount;
use App\Models\ResponsibilityCenter;
use App\Services\AppropriationAdjustmentService;
use Livewire\Component;

class Fund extends Component
{
    public $appropriationAdjustmentId;
    public $appropriationSourceId, $responsibilityCenterId, $chartOfAccountId;
    public $appropriationDetails, $totalAppropriation;
    public $dateOfEntry, $amount, $reference;
    public $isButtonEnabled = true;

    protected $rules = [
        'dateOfEntry' => ['required', 'date'],
        'amount' => ['required', 'numeric', 'gt:0'],
        'reference' => ['nullable'],
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function getAppropriationDetails()
    {
        $chartOfAccount = ChartOfAccount::find($this->chartOfAccountId);
        
        $appropriationAdjustment = $chartOfAccount->appropriationAdjustments()->first();

        $responsibilityCenter = ResponsibilityCenter::find($this->responsibilityCenterId);

        $this->appropriationDetails = (new AppropriationAdjustmentService())->status($appropriationAdjustment->id, $chartOfAccount->id, $responsibilityCenter);
    }

    public function getTotalAppropriation()
    {
        $appropriation = AppropriationAdjustment::where('appropriation_source_id', $this->appropriationSourceId)
            ->where('responsibility_center_id', $this->responsibilityCenterId)
            ->where('chart_of_account_id', $this->chartOfAccountId)
            ->first();
        
        return $appropriation->amount ?? 0;
    }

    public function fillForm(AppropriationAdjustment $appropriationAdjustment)
    {
        $this->appropriationSourceId = $appropriationAdjustment->appropriationSource->id;
        $this->responsibilityCenterId = $appropriationAdjustment->responsibilityCenter->id;
        $this->chartOfAccountId = $appropriationAdjustment->chartOfAccount->id;
    }

    public function getAppropriationAdjustment()
    {
        return AppropriationAdjustment::find($this->appropriationAdjustmentId);
    }
    
    public function addFund()
    {
        $validatedData = $this->validate();
        
        if ($this->isButtonEnabled) {
            $appropriationAdjustment = AppropriationAdjustment::firstOrNew(
                [
                    'appropriation_source_id' => $this->appropriationSourceId,
                    'responsibility_center_id' => $this->responsibilityCenterId,
                    'chart_of_account_id' => $this->chartOfAccountId,
                ],
            );
    
            $appropriationAdjustment->date_of_entry = $validatedData['dateOfEntry'];
            $appropriationAdjustment->year = now()->year;
            $appropriationAdjustment->reference = $validatedData['reference'];
    
            $amount = $appropriationAdjustment->appropriationAdjustmentTransactions()
                ->where('state', AppropriateAdjustmentTransactionState::ADD)
            ->sum('amount') + $validatedData['amount'];
                
            $appropriationAdjustment->amount = $amount;
            $appropriationAdjustment->save();
            
            $this->isButtonEnabled = false;
        }

        session()->flash('status', 'Fund was added!');
        return redirect()->route('appropriationAdjustments.show', $appropriationAdjustment->id);
    }

    public function mount($appropriationAdjustmentId = null)
    {
        $this->appropriationAdjustmentId = $appropriationAdjustmentId;
    }

    public function render()
    {
        $appropriationAdjustment = $this->getAppropriationAdjustment();
        $this->fillForm($appropriationAdjustment);
        $this->totalAppropriation = $this->getTotalAppropriation();
        $this->getAppropriationDetails();

        return view('livewire.appropriation-adjustment.add.fund', compact('appropriationAdjustment'));
    }
}
