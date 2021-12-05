<?php

namespace App\Http\Livewire\Checklist;

use App\Models\Checklist;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $search;

    public function getChecklists()
    {
        $checklists = Checklist::query();

        if ($this->search) {
            $checklists->filter(['search' => $this->search]);
        }

        return $checklists->paginate();
    }

    public function render()
    {
        $checklists = $this->getChecklists();
        
        return view('livewire.checklist.index', compact('checklists'));
    }
}
