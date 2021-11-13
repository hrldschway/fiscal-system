<?php

namespace App\Http\Livewire\Augmentation;

use App\Models\Augmentation;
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
        $augmentations = Augmentation::searchAugmentations($this->search)->latest()->paginate();

        return view('livewire.augmentation.index', compact('augmentations'));
    }
}
