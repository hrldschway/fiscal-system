<?php

namespace App\Http\Livewire\Checklist;

use App\Models\Board;
use App\Models\ChecklistTask;
use App\Models\Task;
use Livewire\Component;
use Livewire\WithPagination;

class ChecklistIndex extends Component
{
    use WithPagination;

    public $boardId;

    public $taskId;

    public $search;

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
        
        $checklistTasks = $task->checklistTasks();

        if ($this->search) {
            $checklistTasks->where(function ($query) {
                $query->whereHas('checklist', function ($query) {
                        $query->where('code', 'LIKE', '%' . $this->search . '%')
                        ->orWhere('description', 'LIKE', '%' . $this->search . '%');
                    })
                    ->orWhereHas('chartOfAccount', function ($query) {
                        $query->where('code', 'LIKE', '%' . $this->search . '%')
                            ->orWhere('name', 'LIKE', '%' . $this->search . '%');
                    });
            });
        }

        return $checklistTasks->paginate();
    }

    public function updatedSearch()
    {
        $this->reset(['page']);
    }

    public function delete($checklistTaskId)
    {
        $checklistsTask = ChecklistTask::find($checklistTaskId);
        $checklistsTask->delete();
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
        $checklistTasks = $this->getChecklists();
        
        return view('livewire.checklist.checklist-index', compact('board', 'task', 'checklistTasks'));
    }
}
