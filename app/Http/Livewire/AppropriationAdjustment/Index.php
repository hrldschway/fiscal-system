<?php

namespace App\Http\Livewire\AppropriationAdjustment;

use App\Models\AppropriationAdjustment;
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
        $appropriationAdjustments = AppropriationAdjustment::searchAppropriationAdjustments($this->search)->latest()->paginate();

        return view('livewire.appropriation-adjustment.index', compact('appropriationAdjustments'));
    }
}
