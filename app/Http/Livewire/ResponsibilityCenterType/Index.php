<?php

namespace App\Http\Livewire\ResponsibilityCenterType;

use App\Models\ResponsibilityCenterType;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $search;

    protected $queryString = [
        'search' => ['except' => ''],
        'page' => ['except' => 1],
    ];

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $responsibilityCenterTypes = ResponsibilityCenterType::when($this->search, function ($query) {
                $query->searchResponsibilityCenterTypes($this->search);
            })->paginate();

        return view('livewire.responsibility-center-type.index', compact('responsibilityCenterTypes'));
    }
}
