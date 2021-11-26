<?php

namespace App\Http\Livewire\AppropriationAdjustment;

use App\Models\AllotmentClass;
use App\Models\AppropriationAdjustment;
use App\Models\ChartOfAccount;
use App\Models\ResponsibilityCenter;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $queryString = [
        'search' => ['except' => ''],
        'responsibilityCenter' => ['except' => 'All'],
        'allotmentClass' => ['except' => 'All'],
        'chartOfAccount' => ['except' => 'All'],
    ];

    public $search;

    public $responsibilityCenter = 'All';

    public $allotmentClass = 'All';

    public $chartOfAccount = 'All';

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $responsibilityCenters = ResponsibilityCenter::whereHas('appropriationAdjustments')->get();
        $allotmentClasses = AllotmentClass::whereHas('chartOfAccounts')->get();
        $chartOfAccounts = ChartOfAccount::whereHas('appropriationAdjustments')->get();

        $appropriationAdjustments = AppropriationAdjustment::searchAppropriationAdjustments($this->search)
                ->when($this->responsibilityCenter != 'All', function($query) {
                    $query->where('responsibility_center_id', $this->responsibilityCenter);
                })->when($this->chartOfAccount != 'All', function($query) {
                    $query->where('chart_of_account_id', $this->chartOfAccount);
                })->when($this->allotmentClass != 'All', function($query) {
                    $query->whereHas('chartOfAccount', function ($query) {
                        $query->where('allotment_class_id', $this->allotmentClass);
                    });
                })->latest()->paginate();

        return view('livewire.appropriation-adjustment.index', compact('appropriationAdjustments',
         'responsibilityCenters', 'allotmentClasses', 'chartOfAccounts'));
    }
}
