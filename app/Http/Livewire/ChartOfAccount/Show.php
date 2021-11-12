<?php

namespace App\Http\Livewire\ChartOfAccount;

use App\Models\ChartOfAccount;
use Livewire\Component;
use Livewire\WithPagination;

class Show extends Component
{
    use WithPagination;

    public $chartOfAccountId;

    public $search;

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $chartOfAccount = ChartOfAccount::find($this->chartOfAccountId);

        $subChartOfAccounts = ChartOfAccount::whereNotNull('parent_id')
                ->where('parent_id', $chartOfAccount->id)
                ->when($this->search, function ($query) {
                    $query->searchChartOfAccounts($this->search);
                })->paginate();

        return view('livewire.chart-of-account.show', compact('chartOfAccount', 'subChartOfAccounts'));
    }
}
