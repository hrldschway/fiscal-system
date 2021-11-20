<?php

namespace App\Http\Livewire\Revision;

use App\Models\Revision;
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
        $revisions = Revision::searchRevisions($this->search)->latest()->paginate();

        return view('livewire.revision.index', compact('revisions'));
    }
}
