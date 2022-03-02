<?php

namespace App\Http\Livewire\Signatory;

use App\Enums\Department;
use App\Models\Board;
use App\Models\Signatory;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;
    
    public $search;
    public $selectedBoard = 'All';

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function getSignatory()
    {
        $signatories = Signatory::query();

        if ($this->search) {
            $signatories->where('name', 'LIKE', '%' . $this->search . '%')
                ->orWhere('position', 'LIKE', '%' . $this->search . '%');
        }

        // if ($this->selectedBoard != 'All') {
        //     $signatories->where('board_id', $this->selectedBoard);
        // }

        return $signatories->paginate();
    }

    public function render()
    {
        $signatories = $this->getSignatory();
        // $boards = Board::where('department', '!=', Department::MAYORS_OFFICE)->get();

        return view('livewire.signatory.index', compact('signatories'));
    }
}
