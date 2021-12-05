<?php

namespace App\Http\Livewire\ChartOfAccount;

use App\Models\ChartOfAccount;
use App\Models\Revision;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $search;

    public $revision = 'All';

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $revisions = Revision::whereHas('chartOfAccounts')->get();

        $chartOfAccounts = ChartOfAccount::when($this->search, function ($query) {
                $query->searchChartOfAccounts($this->search);
            }) 
            ->when($this->revision != 'All', function($query) {
                $query->where('revision_id', $this->revision);
            })->orderBy('code')
            ->paginate();

        return view('livewire.chart-of-account.index', compact('chartOfAccounts', 'revisions'));
    }
}
