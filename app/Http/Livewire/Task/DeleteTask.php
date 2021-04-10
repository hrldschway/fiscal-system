<?php

namespace App\Http\Livewire\Task;

use App\Models\Task;
use Livewire\Component;

class DeleteTask extends Component
{
    public Task $task;

    public function mount($taskId)
    {
        $this->task = Task::find($taskId);
    }

    public function confirmDelete($taskId)
    {
        $this->dispatchBrowserEvent('swal:confirmDelete', ['taskId' => $taskId]);
    }

    public function removeTask($taskId)
    {
        $task = Task::find($taskId);
        $task->delete();
        $refresh;
    }


    public function render()
    {
        return view('livewire.task.delete-task');
    }
}
