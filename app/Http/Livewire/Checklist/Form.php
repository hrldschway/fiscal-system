<?php

namespace App\Http\Livewire\Checklist;

use App\Models\Board;
use App\Models\ChartOfAccount;
use App\Models\ChecklistTask;
use App\Models\Task;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Form extends Component
{
    public Board $board;

    public Task $task;

    public $chartOfAccountId;

    public $selectedChecklist;

    public $chartOfAccount;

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

    public function updatedSelectedChecklist()
    {
        $this->resetValidation();
    }

    public function saveChecklistTask($validatedData)
    {
         $checklistTask = ChecklistTask::firstOrNew([
            'checklist_id' => $validatedData['selectedChecklist'],
            'chart_of_account_id' => $validatedData['chartOfAccountId'],
            'task_id' => $this->task->id,
        ]);
        $checklistTask->user_id = Auth::user()->id;
        $checklistTask->save();
    }

    public function addMore()
    {
        $validatedData = $this->validate();

        $this->saveChecklistTask($validatedData);

        session()->flash('status', 'The checklist was attached successfully.');

        $this->chartOfAccount = ChartOfAccount::find($validatedData['chartOfAccountId']);
        $this->chartOfAccountId = $this->chartOfAccount->id;

        return redirect()->route('checklists.create', ['chartOfAccountId' => $this->chartOfAccount, $this->board->id, $this->task->id]);
    }

    public function save()
    {
        $validatedData = $this->validate();

        $this->saveChecklistTask($validatedData);

        session()->flash('status', 'The checklist was attached successfully.');

        $this->reset(['chartOfAccount', 'chartOfAccountId']);

        return redirect()->route('tasks.checklist', [$this->board->id, $this->task->id]);
    }

    public function mount($boardId, $taskId)
    {
        $this->board = Board::firstOrNew(['id' => $boardId]);
        $this->task = Task::firstOrNew(['id' => $taskId]);

        if (request()->chartOfAccountId) {
            $this->chartOfAccount = ChartOfAccount::find(request()->chartOfAccountId);
            $this->chartOfAccountId = $this->chartOfAccount->id;
        }
    }

    public function render()
    {
        $chartOfAccount = $this->chartOfAccount ?? collect();

        return view('livewire.checklist.form', compact('chartOfAccount'));
    }
}
