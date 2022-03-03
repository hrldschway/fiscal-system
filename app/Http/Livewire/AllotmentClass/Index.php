<?php

namespace App\Http\Livewire\AllotmentClass;

use App\Models\AllotmentClass;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $queryString = [
        'search' => ['except' => ''],
        'page' => ['except' => 1],
    ];

    public $search;

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $allotmentClasses = AllotmentClass::searchAllotmentClasses($this->search)->latest()->paginate();

        return view('livewire.allotment-class.index', compact('allotmentClasses'));
    }
}
