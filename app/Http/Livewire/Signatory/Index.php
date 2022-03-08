<?php

namespace App\Http\Livewire\Signatory;

use App\Enums\Department;
use App\Enums\Report;
use App\Models\Board;
use App\Models\Signatory;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;
    
    public $search;
    public $selectedReport = 'All';

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function getSignatory()
    {
        $signatories = Signatory::query();

        if ($this->search) {
            $signatories->where('name', 'LIKE', '%' . $this->search . '%')
                ->orWhere('position', 'LIKE', '%' . $this->search . '%');
        }

        if ($this->selectedReport != 'All') {
            $signatories->where('report', $this->selectedReport);
        }

        return $signatories->orderBy('report')->paginate();
    }

    public function render()
    {
        $signatories = $this->getSignatory();
        $reports = Report::getValues();

        return view('livewire.signatory.index', compact('signatories', 'reports'));
    }
}
