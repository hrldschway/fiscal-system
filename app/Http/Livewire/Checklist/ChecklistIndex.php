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

    protected $paginationTheme = 'bootstrap';

    public $boardId;

    public $taskId;

    public $search;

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
        $checklists = Checklist::query();
        if($this->search) {
            $checklists->where('code', 'LIKE', '%' . $this->search . '%')
                ->orWhere('description', 'LIKE', '%' . $this->search . '%');
        }
        return $checklists->paginate();
    }

    protected function getUsedChecklists()
    {
        $task = $this->getTask();
        $this->usedChecklists = $task->checklists()->pluck('id');
    }

    public function useChecklist($checklistId)
    {
        $task = $this->getTask();
        if($this->usedChecklists->containsStrict($checklistId)) {
            $task->checklists()->detach($checklistId);
        } else {
            $task->checklist()->attach($checklistId);
        }
    }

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
        $this->getUsedChecklists();
        return view('livewire.checklist.checklist-index', compact('board', 'task', 'checklists'));
    }
}
