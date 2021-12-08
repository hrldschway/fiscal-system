<?php

namespace App\Http\Livewire\Revision;

use App\Models\ChartOfAccount;
use Livewire\Component;
use Livewire\WithPagination;

class Show extends Component
{
    use WithPagination;

    public $revisionId;

    public $search;

    public function mount($revisionId)
    {
        $this->revisionId;
    }

    public function render()
    {
        $chartOfAccounts = ChartOfAccount::where('revision_id', $this->revisionId)
            ->when($this->search, function ($query) {
                $query->searchChartOfAccounts($this->search);
            })->latest()
            ->paginate();

        return view('livewire.revision.show', compact('chartOfAccounts'));
    }
}
