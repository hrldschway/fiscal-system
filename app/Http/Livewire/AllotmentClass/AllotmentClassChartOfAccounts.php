<?php

namespace App\Http\Livewire\AllotmentClass;

use App\Models\AllotmentClass;
use Livewire\Component;
use Livewire\WithPagination;

class AllotmentClassChartOfAccounts extends Component
{
    use WithPagination;

    protected $queryString = [
        'search' => ['except' => ''],
        'page' => ['except' => 1],
    ];

    public $allotmentClassId, $search;

    protected function getAllotmentClass()
    {
        return AllotmentClass::find($this->allotmentClassId);
    }

    protected function getChartOfAccounts()
    {
        $allotmentClass = $this->getAllotmentClass();
        return $allotmentClass->chartOfAccounts()
            ->where('name', 'LIKE', '%' . $this->search . '%')
            ->orderBy('name')->paginate();
    }

    public function mouont($allotmentClassId)
    {
        $this->allotmentClassId = $allotmentClassId;
    }

    public function render()
    {
        $allotmentClass = $this->getAllotmentClass();
        $chartOfAccounts = $this->getChartOfAccounts();
        return view('livewire.allotment-class.allotment-class-chart-of-accounts', compact(
            'allotmentClass',
            'chartOfAccounts'
        ));
    }
}
