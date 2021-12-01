<?php

namespace App\Http\Livewire\Checklist;

use App\Models\Board;
use App\Models\Checklist;
use App\Models\Task;
use Livewire\Component;
use Livewire\WithPagination;

class ChecklistIndex extends Component
{
    use WithPagination;

    public $boardId;

    public $taskId;

    public $search;

    public $category = 'all';

    public $usedChecklists;

    protected function getBoard()
    {
        return Board::find($this->boardId);
    }

    protected function getTask()
    {
        return Task::find($this->taskId);
    }

    protected function getChecklists()
    {
        $task = $this->getTask();

        // $checklists = Checklist::query();
        $checklists = $task->checklists;

        // dd($checklists);

        if ($this->search) {
            $checklists->where('code', 'LIKE', '%' . $this->search . '%')
                ->orWhere('description', 'LIKE', '%' . $this->search . '%');
        }

        // switch ($this->category) {
        //     case 'using':
        //         $checklists->whereHas('tasks', function ($query) {
        //             $query->where('tasks.id', $this->taskId);
        //         });
        //         break;
        //     case 'unused':
        //         $checklists->whereDoesntHave('tasks', function ($query) {
        //             $query->where('tasks.id', $this->taskId);
        //         });
        //         break;
        // }

        return $checklists->paginate();
    }

    // protected function getUsedChecklists()
    // {
    //     $task = $this->getTask();
    //     $this->usedChecklists = $task->checklists()->pluck('checklists.id');
    // }

    public function updatedSearch()
    {
        $this->reset(['page']);
    }

    public function updatedCategory()
    {
        $this->reset(['page']);
    }

    // public function useChecklist($checklistId)
    // {
    //     $task = $this->getTask();
    //     if ($this->usedChecklists->containsStrict($checklistId)) {
    //         $task->checklists()->detach($checklistId);
    //     } else {
    //         $task->checklists()->attach($checklistId);
    //     }
    // }

    public function mount($boardId, $taskId)
    {
        $this->boardId = $boardId;
        $this->taskId = $taskId;
    }

    public function render()
    {
        $board = $this->getBoard();
        $task = $this->getTask();
        $checklists = $this->getChecklists();
        // dd($checklists);

        // $this->getUsedChecklists();
        return view('livewire.checklist.checklist-index', compact('board', 'task', 'checklists'));
    }
}
