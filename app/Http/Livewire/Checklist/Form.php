<?php

namespace App\Http\Livewire\Checklist;

use App\Models\Board;
use App\Models\ChartOfAccount;
use App\Models\Checklist;
use App\Models\Task;
use Livewire\Component;

class Form extends Component
{
    public Board $board;

    public Task $task;

    public Checklist $checklist;

    public $chartOfAccountId;

    protected function rules()
    {
        return [
            'checklist.code' => ['required', 'digits:4', 'unique:checklists,code,' . object_get($this->checklist, 'id', null)],
            'checklist.description' => ['required']
        ];
    }

    public function updated($attribute)
    {
        $this->validateOnly($attribute);
    }

    public function getChartOfAccount()
    {
        return ChartOfAccount::firstOrNew(['id' => $this->chartOfAccountId]);
    }

    public function save()
    {
        $this->validate();

    }

    public function mount($boardId, $taskId, $checklistId = null)
    {
        $this->board = Board::firstOrNew(['id' => $boardId]);
        $this->task = Task::firstOrNew(['id' => $taskId]);
        $this->checklist = Checklist::firstOrNew(['id' => $checklistId]);
    }

    public function render()
    {
        $chartOfAccount = $this->getChartOfAccount();
        return view('livewire.checklist.form', compact('chartOfAccount'));
    }
}
