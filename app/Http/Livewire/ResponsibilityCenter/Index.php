<?php

namespace App\Http\Livewire\ResponsibilityCenter;

use App\Models\ResponsibilityCenter;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $queryString = [
        'search' => ['except' => ''],
    ];

    public $search;
    
    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $responsibilityCenters = ResponsibilityCenter::searchResponsibilityCenters($this->search)
            ->latest()->paginate();

        return view('livewire.responsibility-center.index', compact('responsibilityCenters'));
    }
}
