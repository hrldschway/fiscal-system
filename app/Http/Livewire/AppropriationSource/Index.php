<?php

namespace App\Http\Livewire\AppropriationSource;

use App\Models\AppropriationSource;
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
        $appropriationSources = AppropriationSource::searchAppropriationSources($this->search)->latest()->paginate();

        return view('livewire.appropriation-source.index', compact('appropriationSources'));
    }
}
