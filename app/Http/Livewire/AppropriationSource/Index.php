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
        'appropriationSource' => ['except' => 'All']
    ];

    public $search;

    public $appropriationSource = 'All';

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $titles = AppropriationSource::pluck('title');
        $titles->all();

        $appropriationSources = AppropriationSource::searchAppropriationSources($this->search)
                ->when($this->appropriationSource != 'All', function ($query) {
                    $query->where('title', $this->appropriationSource);
                })->latest()->paginate();

        return view('livewire.appropriation-source.index', compact('appropriationSources', 'titles'));
    }
}
