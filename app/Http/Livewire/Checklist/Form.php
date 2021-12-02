<?php

namespace App\Http\Livewire\Checklist;

use App\Models\Board;
use App\Models\ChartOfAccount;
use App\Models\Checklist;
use App\Models\ChecklistTask;
use App\Models\Task;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Form extends Component
{
    public Board $board;

    public Task $task;

    public Checklist $checklist;

    public $chartOfAccountId;

    public $selectedChecklist;

    protected function rules()
    {
        return [
            'chartOfAccountId' => ['required', 'exists:chart_of_accounts,id'],
            'selectedChecklist' => ['required', 'exists:checklists,id'],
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

    public function updatedSelectedChecklist()
    {
        $this->resetValidation();
    }

    public function save()
    {
        $this->validate();

        $checklistTask = new ChecklistTask();
        $checklistTask->checklist_id = $this->validate()['selectedChecklist'];
        $checklistTask->task_id = $this->task->id;
        $checklistTask->chart_of_account_id = $this->validate()['chartOfAccountId'];
        $checklistTask->user_id = Auth::user()->id;
        $checklistTask->save();

        session()->flash('status', 'The checklist was attached successfully.');

        return redirect()->route('tasks.checklist', [$this->board->id, $this->task->id]);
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
