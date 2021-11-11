<?php

namespace App\Http\Livewire\ChartOfAccount;

use App\Models\ChartOfAccount;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $search;

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $chartOfAccounts = ChartOfAccount::whereNull('parent_id')
            ->when($this->search, function ($query) {
                $query->searchChartOfAccounts($this->search);
            })->orderBy('code')
            ->paginate();

        return view('livewire.chart-of-account.index', compact('chartOfAccounts'));
    }
}
