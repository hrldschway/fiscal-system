<?php

namespace App\Http\Livewire\AppropriationSource;

use App\Models\AppropriationSource;
use Livewire\Component;

class Index extends Component
{
    protected $paginationTheme = 'tailwind';

    protected $queryString = [
        'search' => ['except' => ''],
    ];

    public $search;

    public function render()
    {
        $appropriationSources = AppropriationSource::searchAppropriationSources($this->search)->latest()->paginate();

        return view('livewire.appropriation-source.index', compact('appropriationSources'));
    }
}
