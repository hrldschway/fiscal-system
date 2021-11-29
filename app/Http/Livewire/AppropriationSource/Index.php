<?php

namespace App\Http\Livewire\AppropriationSource;

use App\Models\AppropriationSource;
use Illuminate\Support\Facades\Cookie;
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

    public function getAppropriationSources()
    {
        return AppropriationSource::searchAppropriationSources($this->search)
            ->latest()->paginate();
    }

    public function render()
    {
        $appropriationSources = $this->getAppropriationSources();
        return view('livewire.appropriation-source.index', compact('appropriationSources'));
    }
}
